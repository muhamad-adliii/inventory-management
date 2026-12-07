<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    private const JENIS = [
        'Transaksi Keluar' => [
            'nama' => 'Transaksi Keluar',
            'pihak' => 'Customer',
            'total' => 'Total Penjualan',
            'trx' => 'Total Transaksi',
            'qty' => 'Barang Terjual',
            'hari' => 'Pendapatan Hari Ini',
        ],
        'Transaksi Masuk' => [
            'nama' => 'Transaksi Masuk',
            'pihak' => 'Supplier',
            'total' => 'Total Pembelian',
            'trx' => 'Total Transaksi',
            'qty' => 'Barang Masuk',
            'hari' => 'Pembelian Hari Ini',
        ],
        'retur' => [
            'nama' => 'Retur',
            'pihak' => 'Supplier',
            'total' => 'Total Nilai Retur',
            'trx' => 'Total Retur',
            'qty' => 'Barang Diretur',
            'hari' => 'Nilai Retur Hari Ini',
        ],
    ];

    public function index(Request $request)
    {
        $data = $request->validate([
            'jenis' => 'nullable|in:Transaksi Keluar,Transaksi Masuk,retur',
            'mulai' => 'nullable|date',
            'selesai' => 'nullable|date|after_or_equal:mulai',
            'q' => 'nullable|string|max:100',
            'export' => 'nullable|in:excel,pdf,1',
        ]);

        $jenis = $data['jenis'] ?? 'Transaksi Keluar';
        $mulai = $data['mulai'] ?? now()->startOfMonth()->toDateString();
        $selesai = $data['selesai'] ?? now()->toDateString();
        $q = trim($data['q'] ?? '');
        $meta = self::JENIS[$jenis];

        $base = fn() => DB::query()
            ->fromSub($this->sumber($jenis), 't')
            ->whereBetween('tanggal', ["$mulai 00:00:00", "$selesai 23:59:59"]);

        $filtered = fn() => $base()->when($q !== '', function ($query) use ($q) {
            $query->where(function ($w) use ($q) {
                $like = "%{$q}%";
                $w->where('kode', 'like', $like)
                    ->orWhere('produk', 'like', $like)
                    ->orWhere('pihak', 'like', $like)
                    ->orWhere('admin', 'like', $like);
            });
        });

        $ringkas = $base()->selectRaw(
            'COUNT(DISTINCT kode) AS transaksi, COALESCE(SUM(qty), 0) AS qty, COALESCE(SUM(total), 0) AS total'
        )->first();

        $detail = $filtered()->selectRaw(
            'COUNT(DISTINCT id_produk) AS item, COALESCE(SUM(qty), 0) AS qty, COALESCE(SUM(total), 0) AS total'
        )->first();

        $exportMode = $request->query('export');

        if ($exportMode === 'excel' || $exportMode === '1') {
            return $this->exportExcel($filtered(), $detail, $jenis, $meta, $mulai, $selesai, $q);
        }

        if ($exportMode === 'pdf') {
            $allRows = $filtered()
                ->orderByDesc('tanggal')
                ->orderByDesc('kode')
                ->orderBy('produk')
                ->get();

            return view('dashboard.laporan.laporan_pdf', compact(
                'allRows',
                'ringkas',
                'detail',
                'meta',
                'jenis',
                'mulai',
                'selesai',
                'q'
            ));
        }

        $hariIni = DB::query()
            ->fromSub($this->sumber($jenis), 't')
            ->whereDate('tanggal', today())
            ->sum('total');

        $rows = $filtered()
            ->orderByDesc('tanggal')
            ->orderByDesc('kode')
            ->orderBy('produk')
            ->paginate(10)
            ->withQueryString();

        $view = auth()->user()->role === 'admin'
            ? 'dashboard.admin.laporan'
            : 'dashboard.superadmin.laporan';

        return view($view, compact(
            'rows',
            'ringkas',
            'detail',
            'hariIni',
            'meta',
            'jenis',
            'mulai',
            'selesai',
            'q'
        ));
    }

    private function sumber(string $jenis)
    {
        return match ($jenis) {
            'Transaksi Masuk' => DB::table('detail_transaksi_masuk as d')
                ->join('transaksi_masuk as tm', 'tm.id_transaksi_masuk', '=', 'd.id_transaksi_masuk')
                ->join('produk as p', 'p.id_produk', '=', 'd.id_produk')
                ->join('supplier as s', 's.id_supplier', '=', 'tm.id_supplier')
                ->join('akun as a', 'a.id_akun', '=', 'tm.id_akun')
                ->selectRaw('tm.id_transaksi_masuk AS kode, tm.tanggal, d.id_produk,
                    p.nama_produk AS produk, d.jumlah_barang AS qty, d.sub_total AS total,
                    s.nama_supplier AS pihak, a.nama AS admin, NULL AS keterangan'),

            'retur' => DB::table('detail_retur as dr')
                ->join('retur as r', 'r.id_retur', '=', 'dr.id_retur')
                ->join('produk as p', 'p.id_produk', '=', 'dr.id_produk')
                ->join('transaksi_masuk as tm', 'tm.id_transaksi_masuk', '=', 'dr.id_transaksi_masuk')
                ->join('supplier as s', 's.id_supplier', '=', 'tm.id_supplier')
                ->join('akun as a', 'a.id_akun', '=', 'r.id_akun')
                ->where('r.status_retur', 'approved')
                ->selectRaw('r.id_retur AS kode, r.tanggal, dr.id_produk,
                    p.nama_produk AS produk, dr.jumlah_retur AS qty,
                    dr.jumlah_retur * (
                        SELECT dm.harga_beli FROM detail_transaksi_masuk dm
                        WHERE dm.id_transaksi_masuk = dr.id_transaksi_masuk
                          AND dm.id_produk = dr.id_produk
                        LIMIT 1
                    ) AS total,
                    s.nama_supplier AS pihak, a.nama AS admin, r.alasan AS keterangan'),

            default => DB::table('detail_transaksi_keluar as d')
                ->join('transaksi_keluar as tk', 'tk.id_transaksi_keluar', '=', 'd.id_transaksi_keluar')
                ->join('produk as p', 'p.id_produk', '=', 'd.id_produk')
                ->join('customer as c', 'c.id_customer', '=', 'tk.id_customer')
                ->join('akun as a', 'a.id_akun', '=', 'tk.id_akun')
                ->selectRaw('tk.id_transaksi_keluar AS kode, tk.tanggal, d.id_produk,
                    p.nama_produk AS produk, d.jumlah_barang AS qty, d.sub_total AS total,
                    c.nama_customer AS pihak, a.nama AS admin, NULL AS keterangan'),
        };
    }

    private function exportExcel($query, $detail, string $jenis, array $meta, string $mulai, string $selesai, string $q)
    {
        $slugJenis = Str::slug($meta['nama']);
        $namaFile = "laporan-{$slugJenis}-{$mulai}-sd-{$selesai}.xls";
        $colspan = $jenis === 'retur' ? 9 : 8;

        $rows = $query->orderByDesc('tanggal')->orderByDesc('kode')->orderBy('produk')->get();

        $html = view('dashboard.laporan.laporan_excel', compact(
            'rows',
            'detail',
            'jenis',
            'meta',
            'mulai',
            'selesai',
            'q',
            'colspan'
        ))->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$namaFile}\"",
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}