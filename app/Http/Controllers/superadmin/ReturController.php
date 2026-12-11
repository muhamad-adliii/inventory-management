<?php
namespace App\Http\Controllers\Superadmin;

use App\Helpers\IdGenerator;
use App\Http\Controllers\Controller;
use App\Models\Retur;
use App\Services\AuditLogger;
use App\Models\DetailRetur;
use App\Models\TransaksiMasuk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReturController extends Controller
{
    public function index()
    {
        // Ambil semua transaksi masuk untuk dropdown
        $transaksiMasuk = TransaksiMasuk::with('supplier')
            ->orderBy('id_transaksi_masuk', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Ambil history retur
        $retur = Retur::with(['akun', 'detailRetur.produk', 'detailRetur.transaksiMasuk.supplier'])->orderBy('id_retur', 'asc')->get();

        $view = auth()->user()->role === 'admin'
            ? 'dashboard.admin.retur'
            : 'dashboard.superadmin.retur';

        return view($view, compact('transaksiMasuk', 'retur'));
    }

    // Fungsi AJAX untuk ambil detail barang dari transaksi masuk yang dipilih
    public function getTransaksiDetail($id)
    {
        $transaksi = TransaksiMasuk::with(['supplier', 'akun', 'detailTransaksiMasuk.produk'])
            ->findOrFail($id);

        return response()->json($transaksi);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_transaksi_masuk' => 'required|exists:transaksi_masuk,id_transaksi_masuk',
            'alasan' => 'required|string|max:255',
            'dokumentasi' => 'nullable|image|max:2048',
            'id_produk' => 'required|array|min:1',
            'id_produk.*' => 'required|exists:produk,id_produk',
            'jumlah_retur' => 'required|array|min:1',
            'jumlah_retur.*' => 'required|integer|min:1',
        ]);

        try {
            $isSuperadmin = auth()->user()->role === 'superadmin';

            DB::transaction(function () use ($request, $validated, $isSuperadmin) {
                // 1. Upload Gambar
                $path = null;
                if ($request->hasFile('dokumentasi')) {
                    $path = $request->file('dokumentasi')->store('retur', 'public');
                }

                // 2. Simpan Header (Superadmin langsung approved, Admin pending)
                $idRetur = IdGenerator::buat('retur', 'id_retur', 'RTR');
                Retur::create([
                    'id_retur' => $idRetur,
                    'tanggal' => now(),
                    'alasan' => $validated['alasan'],
                    'dokumentasi_path' => $path,
                    'status_retur' => $isSuperadmin ? 'approved' : 'pending',
                    'id_akun' => auth()->user()->id_akun,
                ]);

                // 3. Simpan Detail & Potong Stok jika Superadmin
                foreach ($validated['id_produk'] as $index => $idProduk) {
                    $qtyRetur = (int) $validated['jumlah_retur'][$index];

                    if ($qtyRetur > 0) {
                        $produk = Produk::whereKey($idProduk)->lockForUpdate()->firstOrFail();

                        if ($qtyRetur > $produk->stok) {
                            throw new \Exception("Jumlah retur {$produk->nama_produk} melebihi stok ({$produk->stok})");
                        }

                        DetailRetur::create([
                            'id_detail_retur' => IdGenerator::buat('detail_retur', 'id_detail_retur', 'DTR'),
                            'id_retur' => $idRetur,
                            'id_produk' => $idProduk,
                            'id_transaksi_masuk' => $validated['id_transaksi_masuk'],
                            'jumlah_retur' => $qtyRetur,
                        ]);

                        // Langsung kurangi stok jika diajukan oleh superadmin
                        if ($isSuperadmin) {
                            $produk->decrement('stok', $qtyRetur);
                        }
                    }
                }

                $keteranganLog = $isSuperadmin
                    ? "Retur {$idRetur} diajukan & otomatis disetujui oleh superadmin untuk transaksi masuk {$validated['id_transaksi_masuk']}"
                    : "Retur {$idRetur} diajukan oleh " . auth()->user()->role . " untuk transaksi masuk {$validated['id_transaksi_masuk']}";

                AuditLogger::catat(
                    'retur',
                    'retur',
                    $idRetur,
                    null,
                    $keteranganLog
                );
            });

            $pesan = $isSuperadmin
                ? 'Retur berhasil diajukan, otomatis disetujui, dan stok telah dikurangi.'
                : 'Retur berhasil diajukan dan menunggu persetujuan Superadmin.';

            return redirect()->back()->with('success', $pesan);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses retur: ' . $e->getMessage())->withInput();
        }
    }

    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $retur = Retur::with('detailRetur.produk')->lockForUpdate()->findOrFail($id);

                if ($retur->status_retur !== 'pending') {
                    throw new \Exception('Retur ini sudah diproses sebelumnya.');
                }

                // Mencegah user menyetujui/menolak pengajuannya sendiri
                if ($retur->id_akun === auth()->user()->id_akun) {
                    throw new \Exception('Anda tidak dapat menyetujui atau menolak pengajuan retur Anda sendiri.');
                }

                if ($request->status === 'approved') {
                    foreach ($retur->detailRetur as $detail) {
                        $produk = Produk::whereKey($detail->id_produk)->lockForUpdate()->firstOrFail();

                        if ($produk->stok < $detail->jumlah_retur) {
                            throw new \Exception(
                                "Stok {$produk->nama_produk} tidak cukup ({$produk->stok}) untuk retur {$detail->jumlah_retur}."
                            );
                        }

                        $produk->decrement('stok', $detail->jumlah_retur);
                    }
                }

                $retur->update(['status_retur' => $request->status]);

                AuditLogger::catat(
                    'retur',
                    'retur',
                    $retur->id_retur,
                    null,
                    "Retur {$retur->id_retur} " . ($request->status === 'approved' ? 'disetujui' : 'ditolak')
                );
            });

            return redirect()->back()->with(
                'success',
                $request->status === 'approved' ? 'Retur disetujui & stok dikurangi.' : 'Retur ditolak.'
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}