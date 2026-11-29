<?php

namespace App\Http\Controllers\Superadmin;

use App\Helpers\IdGenerator;
use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\Produk;
use App\Models\TransaksiMasuk;
use App\Models\DetailTransaksiMasuk;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = TransaksiMasuk::with(['supplier', 'akun', 'detailTransaksiMasuk.produk']);

        // if ($request->filled('supplier')) {
        //     $query->whereHas('supplier', function ($q) use ($request) {
        //         $q->where('nama_supplier', 'like', '%' . $request->supplier . '%');
        //     });
        // }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal', [$request->tanggal_awal . ' 00:00:00', $request->tanggal_akhir . ' 23:59:59']);
        } elseif ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        } elseif ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $barangMasuk = $query->orderBy('id_transaksi_masuk', 'asc')
            ->paginate(10)
            ->withQueryString();

        $supplier = Supplier::orderBy('nama_supplier')->get();
        $produk = Produk::orderBy('nama_produk')->get();

        $view = auth()->user()->role === 'admin'
            ? 'dashboard.admin.barang_masuk'
            : 'dashboard.superadmin.barang_masuk';

        return view($view, compact('barangMasuk', 'supplier', 'produk'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_supplier' => 'required|exists:supplier,id_supplier',
            'no_invoice' => 'required|string|max:50', // <-- UBAH JADI REQUIRED
            'foto_invoice' => 'required|image|max:2048',
            'items' => 'required|array|min:1',
            'items.*.id_produk' => 'required|exists:produk,id_produk',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request, $validated) { // <-- TAMBAHKAN $request
                $idTransaksi = IdGenerator::buat('transaksi_masuk', 'id_transaksi_masuk', 'BM');

                $totalKeseluruhan = 0;
                foreach ($validated['items'] as $item) {
                    $totalKeseluruhan += $item['qty'] * $item['harga'];
                }

                // --- SIMPAN FOTO INVOICE DI SINI ---
                $pathFoto = $request->file('foto_invoice')->store('invoice_masuk', 'public');

                // Simpan Header
                TransaksiMasuk::create([
                    'id_transaksi_masuk' => $idTransaksi,
                    'tanggal' => now(),
                    'no_invoice' => $validated['no_invoice'],
                    'foto_invoice_path' => $pathFoto, // <-- TAMBAHKAN INI
                    'total_harga' => $totalKeseluruhan,
                    'id_supplier' => $validated['id_supplier'],
                    'id_akun' => auth()->user()->id_akun,
                ]);

                foreach ($validated['items'] as $item) {
                    DetailTransaksiMasuk::create([
                        'id_detail_masuk' => IdGenerator::buat('detail_transaksi_masuk', 'id_detail_masuk', 'DTM'),
                        'id_transaksi_masuk' => $idTransaksi,
                        'id_produk' => $item['id_produk'],
                        'jumlah_barang' => $item['qty'],
                        'harga_beli' => $item['harga'],
                        'sub_total' => $item['qty'] * $item['harga'],
                    ]);

                    Produk::where('id_produk', $item['id_produk'])->increment('stok', $item['qty']);
                }

                AuditLogger::catat(
                    'transaksi_masuk',
                    'transaksi_masuk',
                    $idTransaksi,
                    $idTransaksi,
                    "Mencatat transaksi masuk {$idTransaksi} (" . count($validated['items']) . " item, total Rp " . number_format($totalKeseluruhan, 0, ',', '.') . ")"
                );
            });

            return redirect()->back()->with('success', 'Transaksi barang masuk berhasil disimpan & stok diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage())->withInput();
        }
    }

    public function update(Request $request, string $id)
    {
        $transaksi = TransaksiMasuk::findOrFail($id);

        $validated = $request->validate([
            'id_supplier' => 'required|exists:supplier,id_supplier',
            'no_invoice' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($transaksi, $validated) {
            $transaksi->update($validated);

            AuditLogger::catat(
                'edit_transaksi_masuk',
                'transaksi_masuk',
                $transaksi->id_transaksi_masuk,
                $transaksi->id_transaksi_masuk,
                "Memperbarui header nota transaksi masuk {$transaksi->id_transaksi_masuk}"
            );
        });

        return redirect()->back()->with('success', 'Nota barang masuk berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $transaksi = TransaksiMasuk::with('detailTransaksiMasuk')->findOrFail($id);

                $ringkasanBarang = [];

                foreach ($transaksi->detailTransaksiMasuk as $detail) {
                    $produk = Produk::where('id_produk', $detail->id_produk)->lockForUpdate()->first();

                    // stok kolom unsigned: cegah minus
                    if ($produk->stok < $detail->jumlah_barang) {
                        throw new \Exception("Stok {$produk->nama_produk} tidak cukup untuk dikoreksi (stok {$produk->stok}, perlu dikurangi {$detail->jumlah_barang}).");
                    }

                    $produk->decrement('stok', $detail->jumlah_barang);
                    $ringkasanBarang[] = "{$produk->nama_produk} ({$detail->jumlah_barang})";
                }

                $transaksi->delete();

                AuditLogger::catat(
                    'hapus_transaksi_masuk',
                    'transaksi_masuk',
                    $id,
                    $id,
                    "Menghapus transaksi masuk {$id}: " . implode(', ', $ringkasanBarang) // FIX: sebelumnya hanya produk terakhir
                );
            });

            return redirect()->back()->with('success', 'Transaksi berhasil dihapus & stok telah dikoreksi');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Transaksi tidak dapat dihapus karena sudah dipakai oleh data retur');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    public function getDetail(string $id)
    {
        $transaksi = TransaksiMasuk::with(['supplier', 'akun', 'detailTransaksiMasuk.produk'])->findOrFail($id);

        $data = $transaksi->toArray();
        $data['tanggal_format'] = \Carbon\Carbon::parse($transaksi->tanggal)
            ->timezone('Asia/Jakarta')
            ->format('d-m-Y H:i');

        return response()->json($data);
    }
}