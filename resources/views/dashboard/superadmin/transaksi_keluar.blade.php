@extends('layouts.app-superadmin')

@section('content')
<style>
    .sidebar_barang_keluar { background-color: oklch(92.8% 0.006 264.531); }
</style>

<div class="p-6">
    <h3 class="text-xl md:text-2xl uppercase font-medium">Transaksi Keluar</h3>

    @if (session('success')) <div class="mt-4 p-3 rounded-lg bg-green-100 text-green-700 text-sm">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="mt-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">{{ session('error') }}</div> @endif

<<<<<<< HEAD
    <div class="flex gap-6 items-center overflow-x-auto mt-8">
        <button type="button" data-tab="formSection" class="tab-btn pb-2 border-b-2 border-black cursor-pointer">Input Transaksi</button>
        <button type="button" data-tab="listSection" class="tab-btn pb-2 border-b-2 border-transparent text-gray-500 font-medium cursor-pointer">Data Transaksi Keluar</button>
    </div>

    <!-- FORM INPUT -->
    <div id="formSection" class="tab-section mt-6 bg-white rounded-2xl shadow p-6">
        <form action="{{ route('transaksi_keluar.store') }}" method="POST" id="formTransaksiKeluar">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-2">
                    <label class="text-sm text-gray-600">Customer</label>
                    <select name="id_customer" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Customer --</option>
                        @foreach ($customer as $c)
                            <option value="{{ $c->id_customer }}">{{ $c->nama_customer }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-12 gap-3 items-end mt-8">
                    
                    <!-- Input Produk -->
                    <div class="col-span-2 md:col-span-4 flex flex-col gap-2">
                        <label for="inProdukKeluar" class="text-l text-gray-600">Produk</label>
                        <select id="inProdukKeluar" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Produk</option>
                            @foreach ($produk ?? [] as $p)
                                <option value="{{ $p->id_produk }}" data-harga="{{ $p->harga }}" data-stok="{{ $p->stok }}" data-satuan="{{ $p->satuan }}">
                                    {{ $p->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Input Qty -->
                    <div class="col-span-1 md:col-span-1 flex flex-col gap-2">
                        <label for="inQtyKeluar" class="text-l text-gray-600">Qty</label>
                        <input type="number" id="inQtyKeluar" placeholder="Qty" min="1" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Input Stok (Readonly) -->
                    <div class="col-span-1 md:col-span-2 flex flex-col gap-2">
                        <label for="inStokKeluar" class="text-l text-gray-600">Stok</label>
                        <input type="text" id="inStokKeluar" readonly placeholder="Stok" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm bg-gray-100 cursor-not-allowed focus:outline-none">
                    </div>

                    <!-- Input Harga (Readonly) -->
                    <div class="col-span-2 md:col-span-2 flex flex-col gap-2">
                        <label for="inHargaKeluar" class="text-l text-gray-600">Harga Jual</label>
                        <input type="number" id="inHargaKeluar" readonly placeholder="Harga" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm bg-gray-100 cursor-not-allowed focus:outline-none">
                    </div>

                    <!-- Tombol Tambahkan -->
                    <div class="col-span-2 md:col-span-3 flex flex-col gap-2">
                        <label class="text-l text-gray-600 invisible">Aksi</label>
                        <button type="button" id="btnTambahKeluar" class="w-full bg-gray-900 hover:bg-gray-700 text-white rounded-md py-2.5 text-sm font-medium cursor-pointer transition-colors">
                            Tambahkan
<!-- ======= -->
<!--         <div id="formSection" class="tab-section mt-6 bg-white rounded-2xl shadow p-4 md:p-6">
            <form action="{{ route('transaksi_keluar.store') }}" method="POST" id="formTransaksiKeluar">
                @csrf

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                    <div class="flex flex-col gap-2 min-w-0">
                        <label for="id_customer_keluar" class="text-sm text-gray-600">Customer</label>
                        <select id="id_customer_keluar" name="id_customer" required
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Pilih Customer --</option>
                            @foreach ($customer as $c)
                                <option value="{{ $c->id_customer }}">{{ $c->nama_customer }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                
                <div class="grid grid-cols-2 md:grid-cols-6 xl:grid-cols-12 gap-3 md:gap-4 items-end mt-8">
                    <div class="col-span-2 md:col-span-6 xl:col-span-4 flex flex-col gap-2 min-w-0">
                        <label for="inProdukKeluar" class="text-sm text-gray-600">Produk</label>
                        <select id="inProdukKeluar"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Produk</option>
                            @foreach ($produk ?? [] as $p)
                                <option value="{{ $p->id_produk }}" data-harga="{{ $p->harga }}" data-stok="{{ $p->stok }}"
                                    data-satuan="{{ $p->satuan }}">
                                    {{ $p->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-1 md:col-span-2 xl:col-span-2 flex flex-col gap-2 min-w-0">
                        <label for="inQtyKeluar" class="text-sm text-gray-600">Qty</label>
                        <input type="number" id="inQtyKeluar" placeholder="Qty" min="1"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="col-span-1 md:col-span-2 xl:col-span-2 flex flex-col gap-2 min-w-0">
                        <label for="inStokKeluar" class="text-sm text-gray-600">Stok</label>
                        <input type="text" id="inStokKeluar" readonly placeholder="Stok"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm bg-gray-100 cursor-not-allowed">
                    </div>

                    <div class="col-span-2 md:col-span-2 xl:col-span-2 flex flex-col gap-2 min-w-0">
                        <label for="inHargaKeluar" class="text-sm text-gray-600">Harga</label>
                        <input type="number" id="inHargaKeluar" readonly placeholder="Harga"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm bg-gray-100 cursor-not-allowed">
                    </div>

                    <div class="col-span-2 md:col-span-6 xl:col-span-2 min-w-0">
                        <button type="button" id="btnTambahKeluar"
                            class="w-full bg-gray-900 hover:bg-gray-700 text-white rounded-full py-2.5 text-sm font-medium cursor-pointer transition-colors whitespace-nowrap">
                            Tambahkan
                        </button>
                    </div>
                </div>
                <p id="pesanBarisKeluar" class="text-xs text-red-600 mt-2 hidden"></p>

                
                <div class="overflow-x-auto mt-8 -mx-4 px-4 md:mx-0 md:px-0">
                    <table class="w-full min-w-150 text-sm">
                        <thead>
                            <tr
                                class="text-xs uppercase tracking-wider text-gray-700 border-b border-gray-200 whitespace-nowrap">
                                <th class="py-3 px-2 text-left">No</th>
                                <th class="py-3 px-2 text-left">Produk</th>
                                <th class="py-3 px-2 text-left">Qty</th>
                                <th class="py-3 px-2 text-left">Harga</th>
                                <th class="py-3 px-2 text-left">Sub Total</th>
                                <th class="py-3 px-2 text-left">Opsi</th>
                            </tr>
                        </thead>
                        <tbody id="bodyItemKeluar">
                            <tr>
                                <td colspan="6" class="py-4 text-center text-gray-500">Tidak ada data produk</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="border-b border-gray-100">
                                <td colspan="4" class="py-4 px-2 text-right font-semibold">Grand Total</td>
                                <td colspan="2" class="py-4 px-2 font-semibold text-lg whitespace-nowrap"
                                    id="grandTotalKeluar">0</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div id="hiddenInputsKeluar"></div>

                <div class="flex justify-end mt-6">
                    <button type="submit"
                        class="w-full md:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-md cursor-pointer transition-colors">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
        <div id="listSection" class="tab-section hidden mt-6">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-250 md:min-w-full">
                        <thead>
                            <tr class="text-xs uppercase tracking-wider text-gray-800">
                                <th class="px-4 py-3 text-left font-semibold">No</th>
                                <th class="px-4 py-3 text-left font-semibold">Nomor Transaksi</th>
                                <th class="px-4 py-3 text-left font-semibold">Jumlah Barang</th>
                                <th class="px-4 py-3 text-left font-semibold">Total Harga</th>
                                <th class="px-4 py-3 text-left font-semibold">Customer</th>
                                <th class="px-4 py-3 text-left font-semibold">Tanggal Transaksi</th>
                                <th class="px-4 py-3 text-center font-semibold">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-900">
                            @forelse ($transaksiKeluar ?? [] as $item)
                                <tr class="border-t border-gray-100 hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-4">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-4">{{ $item->id_transaksi_keluar }}</td>
                                    <td class="px-4 py-4">{{ $item->detailTransaksiKeluar->sum('jumlah_barang') }}</td>
                                    <td class="px-4 py-4">
                                        Rp. {{ number_format($item->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4">{{ $item->customer->nama_customer ?? '-' }}</td>
                                    <td class="px-4 py-4">
                                        <dd> {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</dd>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <button type="button" data-tab="detailKeluar{{ $item->id_transaksi_keluar }}"
                                            class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded cursor-pointer">
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @foreach ($transaksiKeluar ?? [] as $item)
            <div id="detailKeluar{{ $item->id_transaksi_keluar }}" class="tab-section hidden mt-6">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">#{{ $item->id_transaksi_keluar }}</h2>
                        <button type="button" data-tab="listSection"
                            class="text-l text-gray-700 hover:text-black cursor-pointer flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                            </svg>
                            Kembali -->
<!-- >>>>>>> f433cea9d5702983121542dffd398b6140c9ea60 -->
                        </button>
                    </div>

                </div>
            <p id="pesanBarisKeluar" class="text-xs text-red-600 mt-2 hidden"></p>

            <div class="overflow-x-auto mt-8">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-xs uppercase tracking-wider text-gray-700 border-b border-gray-200">
                            <th class="py-3 px-2 text-left">No</th>
                            <th class="py-3 px-2 text-left">Produk</th>
                            <th class="py-3 px-2 text-left">Qty</th>
                            <th class="py-3 px-2 text-left">Harga</th>
                            <th class="py-3 px-2 text-left">Sub Total</th>
                            <th class="py-3 px-2 text-left">Opsi</th>
                        </tr>
                    </thead>
                    <tbody id="bodyItemKeluar">
                        <tr><td colspan="6" class="py-4 text-center text-gray-500">Tidak ada data produk</td></tr>
                    </tbody>
                    <tfoot>
                        <tr class="border-b border-gray-100">
                            <td colspan="4" class="py-4 px-2 text-right font-semibold">Total Harga</td>
                            <td colspan="2" class="py-4 px-2 font-semibold text-lg" id="grandTotalKeluar">0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div id="hiddenInputsKeluar"></div>
            <div class="flex justify-end mt-6">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-md cursor-pointer">Simpan Transaksi</button>
            </div>
        </form>
    </div>

    <!-- TABEL LIST TRANSAKSI -->
    <div id="listSection" class="tab-section hidden mt-6">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden p-6">
            <div class="overflow-x-auto">
                <table class="min-w-250 md:min-w-full">
                    <thead>
                        <tr class="text-xs uppercase tracking-wider text-gray-800">
                            <th class="px-4 py-3 text-left font-semibold">No</th>
                            <th class="px-4 py-3 text-left font-semibold">Nomor Transaksi</th>
                            <th class="px-4 py-3 text-left font-semibold">Jumlah Barang</th>
                            <th class="px-4 py-3 text-left font-semibold">Total Harga</th>
                            <th class="px-4 py-3 text-left font-semibold">Customer</th>
                            <th class="px-4 py-3 text-left font-semibold">Tanggal Transaksi</th>
                            <th class="px-4 py-3 text-center font-semibold">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-900">
                        @forelse ($transaksiKeluar ?? [] as $item)
                            <tr class="border-t border-gray-100 hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-4">{{ $loop->iteration }}</td>
                                <td class="px-4 py-4">{{ $item->id_transaksi_keluar }}</td>
                                <td class="px-4 py-4">{{ $item->detailTransaksiKeluar->sum('jumlah_barang') }}</td>
                                <td class="px-4 py-4">Rp. {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-4">{{ $item->customer->nama_customer ?? '-' }}</td>
                                <td class="px-4 py-4">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" data-id="{{ $item->id_transaksi_keluar }}" data-tab="detailSection" class="btn-detail px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded cursor-pointer">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada transaksi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- HALAMAN DETAIL (CUMA SATU, DIISI JS) -->
    <div id="detailSection" class="tab-section hidden mt-6">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 id="detailId" class="text-lg font-medium text-gray-900">#</h2>
                <button type="button" data-tab="listSection" class="text-l text-gray-700 hover:text-black cursor-pointer flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                    </svg> Kembali
                </button>
            </div>
            <div class="px-6 py-5">
                <dl class="grid grid-cols-[9rem_1fr] gap-y-1.5 text-sm text-gray-800">
                    <dt>Customer</dt> <dd id="detailCustomer">: -</dd>
                    <dt>Kontak</dt> <dd id="detailKontak">: -</dd>
                    <dt>Alamat</dt> <dd id="detailAlamat">: -</dd>
                    <dt>Jumlah Barang</dt> <dd id="detailJumlah">: -</dd>
                    <dt>Total Harga</dt> <dd id="detailTotal">: -</dd>
                    <dt>Petugas</dt> <dd id="detailPetugas">: -</dd>
                    <dt>Tanggal Transaksi</dt> <dd id="detailTanggal">: -</dd>
                </dl>

                <h3 class="text-sm text-gray-800 mt-8 mb-3">Detail Barang</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-200 md:min-w-full">
                        <thead>
                            <tr class="text-xs uppercase tracking-wider text-gray-800 border-b border-gray-200">
                                <th class="px-4 py-3 text-left font-semibold">No</th>
                                <th class="px-4 py-3 text-left font-semibold">Nama Barang</th>
                                <th class="px-4 py-3 text-left font-semibold">Jumlah</th>
                                <th class="px-4 py-3 text-left font-semibold">Harga Satuan</th>
                                <th class="px-4 py-3 text-left font-semibold">Total Harga</th>
                            </tr>
                        </thead>
                        <tbody id="detailTbody" class="text-sm text-gray-900">
                            <!-- Diisi JS -->
                        </tbody>
                    </table>
                </div>

                <!-- AREA NOTA -->
                <div id="areaNota" class="mt-8 hidden border-t border-gray-200 pt-6">
                    <div class="flex justify-end mb-4">
                        <button type="button" id="btnCetakNota" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors flex items-center gap-2">
                            Cetak Nota
                        </button>
                    </div>
                    <div id="notaContainer" class="bg-white border border-gray-300 p-8 rounded-lg shadow-sm mx-auto max-w-2xl text-sm">
                        <!-- Diisi JS -->
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@if (($transaksiKeluar ?? null) instanceof \Illuminate\Pagination\LengthAwarePaginator && $transaksiKeluar->total() > 0)
    <div class="mt-6 flex flex-col gap-3 md:flex-row md:items-center justify-center">
        <div class="mt-6">{{ $transaksiKeluar->onEachSide(1)->links('pagination.tombol') }}</div>
    </div>
@endif

@include('partials.logout.logout')
</div>

<script src="{{ asset('js/transaksiKeluar.js') }}"></script>
@endsection