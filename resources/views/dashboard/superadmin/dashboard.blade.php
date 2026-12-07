@extends('layouts.app-superadmin')

@section('content')
    <style>
        .sidebar_dashboard {
            background-color: oklch(92.8% 0.006 264.531);
        }
    </style>
    <div class="p-4 md:p-6 bg-[#ffffff] rounded-xl">
        <div class="text-header text-xl md:text-2xl uppercase font-medium">
            <h3>Super Admin dashboard</h3>
        </div>

        <!-- CARD GRID -->
        <div class="card-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mt-5">

            <!-- Card 1: Total Stok Barang -->
            <div class="card flex items-center p-4 md:p-5 bg-[#e4f5ff] justify-between rounded-lg shadow-sm">
                <div class="capitalize space-y-2 md:space-y-4">
                    <h3 class="text-gray-600 font-medium text-sm md:text-base">Total Stok Barang</h3>
                    <p class="font-bold text-2xl md:text-3xl">{{ number_format($totalStok, 0, ',', '.') }}
                </div>
                <div>
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        class="size-8 md:size-10 text-[#64ccff]">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m7.875 14.25 1.214 1.942a2.25 2.25 0 0 0 1.908 1.058h2.006c.776 0 1.497-.4 1.908-1.058l1.214-1.942M2.41 9h4.636a2.25 2.25 0 0 1 1.872 1.002l.164.246a2.25 2.25 0 0 0 1.872 1.002h2.092a2.25 2.25 0 0 0 1.872-1.002l.164-.246A2.25 2.25 0 0 1 16.954 9h4.636M2.41 9a2.25 2.25 0 0 0-.16.832V12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 12V9.832c0-.287-.055-.57-.16-.832M2.41 9a2.25 2.25 0 0 1 .382-.632l3.285-3.832a2.25 2.25 0 0 1 1.708-.786h8.43c.657 0 1.281.287 1.709.786l3.284 3.832c.163.19.291.404.382.632M4.5 20.25h15A2.25 2.25 0 0 0 21.75 18v-2.625c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125V18a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
            </div>

            <!-- Card 2: Jenis Produk (SKU) -->
            <div class="card flex items-center p-4 md:p-5 bg-[#f1e7ff] justify-between rounded-lg shadow-sm">
                <div class="capitalize space-y-2 md:space-y-4">
                    <h3 class="text-gray-600 font-medium text-sm md:text-base">Jenis Produk</h3>
                    <p class="font-bold text-2xl md:text-3xl">{{ number_format($totalProduk, 0, ',', '.') }}
                </div>
                <div>
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        class="size-8 md:size-10 text-[#af7bf4]">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </div>
            </div>

            <!-- Card 3: Barang Masuk Hari Ini -->
            <div class="card flex items-center p-4 md:p-5 bg-[#e0f2fe] justify-between rounded-lg shadow-sm">
                <div class="capitalize space-y-2 md:space-y-4">
                    <h3 class="text-gray-600 font-medium text-sm md:text-base">Barang Masuk Hari Ini</h3>
                    <p class="font-bold text-2xl md:text-3xl text-blue-700">{{ number_format($masukHariIni, 0, ',', '.') }}
                </div>
                <div>
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        class="size-8 md:size-10 text-blue-500">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 3.75H6.912a2.25 2.25 0 00-2.15 1.588L2.35 13.177a2.25 2.25 0 00-.1.661V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 00-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859M12 3v8.25m0 0l-3-3m3 3l3-3" />
                    </svg>
                </div>
            </div>

            <!-- Card 4: Barang Keluar Hari Ini -->
            <div
                class="card flex items-center p-4 md:p-5 bg-[#fef2f2] justify-between rounded-lg shadow-sm border border-red-100">
                <div class="capitalize space-y-2 md:space-y-4">
                    <h3 class="text-gray-600 font-medium text-sm md:text-base text-red-800">Barang Keluar Hari Ini</h3>
                    <p class="font-bold text-2xl md:text-3xl text-red-600">{{ number_format($keluarHariIni, 0, ',', '.') }}
                </div>
                <div>
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        class="size-8 md:size-10 text-red-500">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                </div>
            </div>

        </div>
    </div>

    <div class="mt-4 mb-16">
        <div class="bg-white rounded-xl shadow p-4 md:p-6">
            <h2 class="font-medium mb-4 capitalize text-lg md:text-xl">Grafik Transaksi Masuk & Keluar (Tahun
                {{ date('Y') }})
            </h2>
            <div class="chart-container" style="height: 300px; width: 100%; position: relative;">
                <canvas id="myChart" style="width: 100%; height: 100%;"></canvas>
            </div>
        </div>
    </div>
    <!-- TABEL STOK MINIMUM -->
    <div class="mt-6">
        <div class="bg-white rounded-xl shadow p-4 md:p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-medium capitalize text-lg md:text-xl">⚠️ Peringatan Stok Menipis</h2>
                <a href="{{ route('superadmin.produk') }}" class="text-sm flex items-center gap-3">Lihat Semua
                    Produk <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                    </svg></a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-xs uppercase tracking-wider text-gray-700 border-b border-gray-200">
                            <th class="py-3 px-2 text-left">No</th>
                            <th class="py-3 px-2 text-left">Nama Produk</th>
                            <th class="py-3 px-2 text-left">Sisa Stok</th>
                            <th class="py-3 px-2 text-left">Batas Minimum</th>
                            <th class="py-3 px-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stokKritis as $item)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-2">{{ $loop->iteration }}</td>
                                <td class="py-3 px-2 font-medium text-gray-800">{{ $item->nama_produk }}</td>
                                <td class="py-3 px-2 font-bold text-red-600">{{ $item->stok }} {{ $item->satuan }}</td>
                                <td class="py-3 px-2 text-gray-500">{{ $item->stok_minimum }} {{ $item->satuan }}</td>
                                <td class="py-3 px-2">
                                    <span class="px-2 py-1 text-xs font-bold rounded-full bg-red-100 text-red-700">
                                        Segera Restock
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-green-600 font-medium">
                                    ✅ Semua stok produk aman terkendali.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pastikan file JS lo di-include di sini -->
    <!-- ... bagian HTML card dan canvas lo yang tadi ... -->

    <script src="{{ asset('js/chart-lo.js') }}"></script>
    @include('partials.logout.logout')

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // 1. Inisialisasi Chart
            initChart();

            // 2. Ambil data dari Controller
            const labels = {!! json_encode($labels) !!};
            const dataMasuk = {!! json_encode($chartDataMasuk) !!};
            const dataKeluar = {!! json_encode($chartDataKeluar) !!};

            // 3. Update Chart dengan 2 Dataset (Masuk & Keluar)
            setTimeout(() => {
                if (chartInstance) {
                    // Suntikkan Labels
                    chartInstance.data.labels = labels;

                    // Dataset 1: Transaksi Masuk (Warna Hijau)
                    chartInstance.data.datasets[0].label = 'Transaksi Masuk';
                    chartInstance.data.datasets[0].data = dataMasuk;
                    chartInstance.data.datasets[0].backgroundColor = 'rgba(75, 192, 192, 0.5)';
                    chartInstance.data.datasets[0].borderColor = 'rgb(75, 192, 192)';

                    // Dataset 2: Transaksi Keluar (Warna Merah/Orange)
                    // Kita push dataset baru kalau belum ada
                    if (chartInstance.data.datasets.length < 2) {
                        chartInstance.data.datasets.push({
                            label: 'Transaksi Keluar',
                            data: dataKeluar,
                            backgroundColor: 'rgba(255, 99, 132, 0.5)',
                            borderColor: 'rgb(255, 99, 132)',
                            borderWidth: 1,
                            borderRadius: 6,
                            barPercentage: .7,
                            categoryPercentage: .8
                        });
                    } else {
                        // Kalau udah ada (misal habis refresh), tinggal update datanya
                        chartInstance.data.datasets[1].data = dataKeluar;
                    }

                    // Render ulang chart
                    chartInstance.update();
                }
            }, 100);
        });
    </script>
@endsection