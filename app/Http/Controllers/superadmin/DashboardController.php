<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar; // <-- Tambahkan ini
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
        {
            // 1. Total Stok Barang
            $totalStok = Produk::sum('stok');
            
            // 2. Total Jenis Produk (SKU)
            $totalProduk = Produk::count();

            // 3. Transaksi Hari Ini (Masuk + Keluar)
            $masukHariIni = TransaksiMasuk::whereDate('tanggal', today())->count();
            $keluarHariIni = TransaksiKeluar::whereDate('tanggal', today())->count();
            // $totalTransaksiHariIni = $masukHariIni + $keluarHariIni;

            // // 4. Stok Menipis (Kritis)
            // $totalStokKritis = Produk::whereColumn('stok', '<=', 'stok_minimum')->count();

            // --- KODE CHART & STOK KRITIS (BIARIN SAMA SEPERTI SEBELUMNYA) ---
            $dataMasuk = TransaksiMasuk::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as total')
                ->whereYear('tanggal', date('Y'))
                ->groupBy('bulan')
                ->pluck('total', 'bulan')->toArray();

            $dataKeluar = TransaksiKeluar::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as total')
                ->whereYear('tanggal', date('Y'))
                ->groupBy('bulan')
                ->pluck('total', 'bulan')->toArray();

            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
            $chartDataMasuk = [];
            $chartDataKeluar = [];
            
            for ($i = 1; $i <= 12; $i++) {
                $chartDataMasuk[] = $dataMasuk[$i] ?? 0;
                $chartDataKeluar[] = $dataKeluar[$i] ?? 0;
            }

            $stokKritis = Produk::whereColumn('stok', '<=', 'stok_minimum')
                ->orderBy('stok', 'asc')
                ->take(5)
                ->get();

            // Kirim semua data ke view
            return view('dashboard.superadmin.dashboard', compact(
                'totalStok', 
                'totalProduk',          // <-- BARU
                'masukHariIni', // <-- BARU
                'keluarHariIni',      // <-- BARU
                'labels', 
                'chartDataMasuk', 
                'chartDataKeluar',
                'stokKritis'
            ));
        }

}