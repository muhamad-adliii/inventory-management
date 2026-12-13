@extends('layouts.app-admin')

@section('content')
    <style>
        .sidebar_barang_masuk {
            background-color: oklch(92.8% 0.006 264.531);
        }
    </style>
    <div class="p-6">
        <h3 class="text-xl md:text-2xl uppercase font-medium">Transaksi Masuk</h3>
        <div class="flex capitalize font-medium mt-2">
            <span class="text-gray-500">total: <span class="text-black">{{ $barangMasuk->count() }}</span></span>
        </div>

        @if (session('success'))
            <div class="mt-4 p-3 rounded-lg bg-green-100 text-green-700 text-sm">{{ session('success') }}</div>
            <script>sessionStorage.removeItem('keranjangTM');</script>
        @endif
        @if (session('error'))
            <div class="mt-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mt-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">{{ $errors->first() }}</div>
        @endif

        <!-- tabs -->
        <div class="flex gap-6 items-center overflow-x-auto mt-8">
            <button type="button" data-tab="formSection" class="tab-btn pb-2 border-b-2 border-black cursor-pointer">Input
                Transaksi</button>
            <button type="button" data-tab="listSection"
                class="tab-btn pb-2 border-b-2 border-transparent text-gray-500 font-medium cursor-pointer">Data Transaksi
                Masuk</button>
        </div>

        <!-- DATA -->
        <div id="listSection" class="tab-section hidden mt-8">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden p-6">
                <!-- FILTER -->
                <form id="formFilter" class="flex flex-wrap justify-between items-end gap-6">
                    <div class="flex flex-wrap gap-4 flex-1">
                        <!-- Filter Supplier -->
                        <div class="flex flex-col gap-2">
                            <label for="supplier" class="text-sm text-gray-500">Cari Berdasarkan (Id/No
                                Inv/Supplier)</label>
                            <input type="text" id="searchTM" name="supplier" placeholder="Search..."
                                placeholder="Nama Pengirim"
                                class="border border-gray-300 rounded-md px-3 py-2 text-sm w-full md:w-64 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Filter Tanggal Awal -->
                        <div class="flex flex-col gap-2">
                            <label for="tanggal_awal" class="text-sm text-gray-500">Tanggal Awal</label>
                            <input type="date" id="tanggal_awal" name="tanggal_awal" value="{{ request('tanggal_awal') }}"
                                class="border border-gray-300 rounded-md px-3 py-2 text-sm w-full md:w-48 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Filter Tanggal Akhir -->
                        <div class="flex flex-col gap-2">
                            <label for="tanggal_akhir" class="text-sm text-gray-500">Tanggal Akhir</label>
                            <input type="date" id="tanggal_akhir" name="tanggal_akhir"
                                value="{{ request('tanggal_akhir') }}"
                                class="border border-gray-300 rounded-md px-3 py-2 text-sm w-full md:w-48 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <!-- <div class="flex items-center gap-4 pb-1 pr-4">
                        <button type="submit"
                            class="cursor-pointer p-2 bg-blue-50 text-blue-600 rounded-full hover:bg-blue-100 transition"
                            aria-label="Cari">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </button>
                        <a href="{{ route('superadmin.barang_masuk') }}"
                            class="px-5 py-1.5 border border-red-300 text-red-700 text-xs rounded-full cursor-pointer hover:bg-red-50">
                            Reset
                        </a>
                    </div> -->
                </form>

                <!-- TABEL -->
                <div class="overflow-x-auto mt-8">
                    <table class="min-w-250 md:min-w-full">
                        <thead>
                            <tr class="text-xs uppercase tracking-wider text-gray-800">
                                <th class="px-4 py-3 text-left font-semibold">No</th>
                                <th class="px-4 py-3 text-left font-semibold">Nomor Transaksi</th>
                                <th class="px-4 py-3 text-left font-semibold">Jumlah Barang</th>
                                <th class="px-4 py-3 text-left font-semibold">Total Harga</th>
                                <th class="px-4 py-3 text-left font-semibold">Pengirim</th>
                                <th class="px-4 py-3 text-left font-semibold">Tanggal Transaksi</th>
                                <th class="px-4 py-3 text-left font-semibold">NO. Invoice</th>
                                <th class="px-4 py-3 text-center font-semibold">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-900">
                            @forelse ($barangMasuk as $item)
                                <tr class="barisTM border-t border-gray-100 hover:bg-gray-50 transition-colors"
                                    data-id="{{ strtolower($item->id_transaksi_masuk) }}"
                                    data-inv="{{ strtolower($item->no_invoice ?? '') }}"
                                    data-sup="{{ strtolower($item->supplier->nama_supplier ?? '') }}"
                                    data-tgl="{{ \Carbon\Carbon::parse($item->tanggal)->timezone('Asia/Jakarta')->format('Y-m-d') }}">
                                    <td class="px-4 py-4">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-4">{{ $item->id_transaksi_masuk }}</td>
                                    <td class="px-4 py-4">
                                        {{-- Hitung total item dari relasi detail --}}
                                        {{ $item->detailTransaksiMasuk->sum('jumlah_barang') ?? 0 }}
                                        {{ $item->detailTransaksiMasuk->first()?->produk?->satuan ?? 'pcs' }}
                                    </td>
                                    <td class="px-4 py-4">
                                        Rp. {{ number_format($item->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4">{{ $item->supplier->nama_supplier ?? '-' }}</td>
                                    <td class="px-4 py-4">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->timezone('Asia/Jakarta')->format('d-m-Y H:i') }}
                                    </td>
                                    <td class="px-4 py-4">{{ $item->no_invoice }}</td>
                                    <td class="px-4 py-4 text-center">
                                        <button type="button" data-id="{{ $item->id_transaksi_masuk }}" data-tab="detailSection"
                                            class="btn-detail px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded cursor-pointer">
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Belum ada transaksi masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="detailSection" class="tab-section hidden mt-8">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <!-- header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                    <h2 id="detailId" class="text-lg font-medium text-gray-900">#</h2>
                    <button type="button" data-tab="listSection"
                        class="text-l text-gray-700 hover:text-black cursor-pointer flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                        </svg>
                        Kembali
                    </button>
                </div>

                <div class="px-6 py-5">
                    <dl class="grid grid-cols-[9rem_1fr] gap-y-1.5 text-sm text-gray-800">
                        <dt>Pengirim</dt>
                        <dd id="detailSupplier">: -</dd>
                        <dt>Jumlah Barang</dt>
                        <dd id="detailJumlah">: -</dd>
                        <dt>Total Harga</dt>
                        <dd id="detailTotal">: -</dd>
                        <dt>No. Invoice</dt>
                        <dd id="detailInvoice">: -</dd>
                        <dt>Petugas</dt>
                        <dd id="detailPetugas">: -</dd>
                        <dt>Tanggal Transaksi</dt>
                        <dd id="detailTanggal">: -</dd>
                        <!-- <dt>Bukti Invoice</dt>
                                                                        <dd id="detailFoto">: -</dd> -->
                    </dl>

                    <!-- detail barang -->
                    <h3 class="text-sm text-gray-800 mt-8 mb-3">Detail Barang</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-200 md:min-w-full">
                            <thead>
                                <tr class="text-xs uppercase tracking-wider text-gray-800 border-b border-gray-200">
                                    <th class="px-4 py-3 text-left font-semibold">No</th>
                                    <th class="px-4 py-3 text-left font-semibold">Nama Barang</th>
                                    <th class="px-4 py-3 text-left font-semibold">Jumlah</th>
                                    <th class="px-4 py-3 text-left font-semibold">Harga Beli Satuan</th>
                                    <th class="px-4 py-3 text-left font-semibold">Total Harga</th>
                                </tr>
                            </thead>
                            <tbody id="detailTbody" class="text-sm text-gray-900">
                                <!-- Akan diisi oleh JS -->
                            </tbody>
                        </table>
                        <div class="mt-6 border-t border-gray-200 pt-6">
                            <h3 class="text-sm text-gray-800 mb-3">Bukti Invoice / Nota</h3>
                            <div id="containerFoto" class="hidden">
                                <img id="imgDetailFoto" src="" alt="Bukti Nota"
                                    class="w-full max-w-2xl rounded-lg border border-gray-300 shadow-sm object-contain">
                            </div>
                            <p id="textNoFoto" class="text-sm text-gray-500 italic">Tidak ada foto nota.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="formSection" class="tab-section mt-8">
            <form action="{{ route('barang_masuk.store') }}" method="POST" enctype="multipart/form-data" id="formTransaksi"
                class="bg-white rounded-2xl shadow p-4 md:p-6">
                @csrf

                <!-- HEADER TRANSAKSI -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6">
                    <div class="flex flex-col gap-2 min-w-0">
                        <!-- <label for="id_supplier_masuk" class="text-l text-gray-600">Supplier</label> -->
                        <!-- <select id="id_supplier_masuk" name="id_supplier" required
                                                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                        <option value="">-- Pilih Supplier --</option>
                                                        @foreach ($supplier as $s)
                                                            <option value="{{ $s->id_supplier }}">{{ $s->nama_supplier }}</option>
                                                        @endforeach
                                                    </select> -->
                        <label for="id_supplier_masuk" class="text-l text-gray-600">Supplier</label>
                        <select id="id_supplier" name="id_supplier" required
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Pilih Supplier --</option>
                            @foreach ($supplier ?? [] as $s)
                                <option value="{{ $s->id_supplier }}">{{ $s->nama_supplier }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2 min-w-0">
                        <label for="no_invoice" class="text-l text-gray-600">No. Invoice</label>
                        <input type="text" id="no_invoice" name="no_invoice" value="{{ old('no_invoice') }}" maxlength="50"
                            placeholder="Contoh: INV/2023/10/001"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex flex-col gap-2 min-w-0 md:col-span-2 xl:col-span-1">
                        <label for="foto_invoice" class="text-l text-gray-600">Upload Foto Invoice/Nota</label>
                        <input type="file" id="foto_invoice" name="foto_invoice" accept="image/*" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-gray-800 file:px-3 file:py-1 file:text-white">
                    </div>
                </div>

                <!-- BARIS INPUT PRODUK -->
                <!-- mobile: 2 kolom | tablet: 6 kolom | desktop lebar (xl): 12 kolom -->
                <div class="grid grid-cols-2 md:grid-cols-6 xl:grid-cols-12 gap-3 md:gap-4 items-end mt-8">
                    <div class="col-span-2 md:col-span-6 xl:col-span-5 flex flex-col gap-2 min-w-0">
                        <!-- <label for="inProduk" class="text-l text-gray-600">Produk</label>
                                                    <select id="inProduk"
                                                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                        <option value="">Pilih Produk</option>
                                                        @foreach ($produk ?? [] as $p)
                                                            <option value="{{ $p->id_produk }}">{{ $p->nama_produk }}</option>
                                                        @endforeach
                                                    </select> -->
                        <label for="inProduk" class="text-l text-gray-600">Produk</label>
                        <select id="inProduk"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Produk</option>
                            @foreach ($produk as $p)
                                <option value="{{ $p->id_produk }}" data-supplier="{{ $p->id_supplier }}">
                                    {{ $p->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-1 md:col-span-2 xl:col-span-2 flex flex-col gap-2 min-w-0">
                        <label for="inQty" class="text-l text-gray-600">Qty</label>
                        <input type="number" id="inQty" placeholder="Qty" min="1"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="col-span-1 md:col-span-2 xl:col-span-3 flex flex-col gap-2 min-w-0">
                        <label for="inHarga" class="text-l text-gray-600">Harga Beli Satuan</label>
                        <input type="number" id="inHarga" placeholder="Harga Beli" min="0"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="col-span-2 md:col-span-2 xl:col-span-2 flex flex-col gap-2 min-w-0">
                        <label class="text-l text-gray-600 invisible hidden md:block">Aksi</label>
                        <button type="button" id="btnTambah"
                            class="w-full bg-gray-900 hover:bg-gray-700 text-white rounded-full py-2.5 text-sm font-medium cursor-pointer transition-colors whitespace-nowrap">
                            Tambahkan
                        </button>
                    </div>
                </div>
                <p id="pesanBaris" class="text-xs text-red-600 mt-2 hidden"></p>

                <!-- TABEL ITEM -->
                <div class="overflow-x-auto mt-8 -mx-4 px-4 md:mx-0 md:px-0">
                    <table class="w-full min-w-150 text-sm">
                        <thead>
                            <tr
                                class="text-xs uppercase tracking-wider text-gray-700 border-b border-gray-200 whitespace-nowrap">
                                <th class="py-3 px-2 text-left">No</th>
                                <th class="py-3 px-2 text-left">Produk</th>
                                <th class="py-3 px-2 text-left">Qty</th>
                                <th class="py-3 px-2 text-left">Harga Beli Satuan</th>
                                <th class="py-3 px-2 text-left">Sub Total</th>
                                <th class="py-3 px-2 text-left">Opsi</th>
                            </tr>
                        </thead>
                        <tbody id="bodyItem">
                            <tr id="trKosong">
                                <td colspan="6" class="py-4 text-center text-gray-500 border-b border-gray-100">Tidak ada
                                    data produk</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="border-b border-gray-100">
                                <td colspan="4" class="py-4 px-2 text-right font-semibold">Total Harga</td>
                                <td colspan="2" class="py-4 px-2 font-semibold text-lg whitespace-nowrap" id="grandTotal">
                                    Rp. 0</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div id="hiddenInputs"></div>

                <div class="flex justify-end mt-6">
                    <button type="submit"
                        class="w-full md:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-md cursor-pointer transition-colors">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
        @if (($barangMasuk ?? null) instanceof \Illuminate\Pagination\LengthAwarePaginator && $barangMasuk->total() > 0)
            <div class="mt-6 flex flex-col gap-3 md:flex-row md:items-center justify-center">
                @if (($barangMasuk ?? null) instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="mt-6">{{ $barangMasuk->onEachSide(1)->links('pagination.tombol') }}</div>
                @endif
            </div>
        @endif

        <!-- POP UP: konfirmasi ganti supplier -->
        <div id="modalGantiSupplier" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4"
            role="dialog" aria-modal="true" aria-labelledby="judulGantiSupplier">
            <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
                <h3 id="judulGantiSupplier" class="text-lg font-medium text-gray-900">Ganti supplier?</h3>
                <p class="mt-2 text-sm text-gray-600">
                    Mengganti supplier akan mengosongkan daftar barang. Lanjutkan?
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" id="btnBatalGanti"
                        class="px-4 py-2 text-sm rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="button" id="btnLanjutGanti"
                        class="px-4 py-2 text-sm rounded-md bg-blue-600 text-white hover:bg-blue-700 cursor-pointer">
                        Lanjutkan
                    </button>
                </div>
            </div>
        </div>

        @include('partials.barang_masuk.edit')
        @include('partials.barang_masuk.hapus')
        @include('partials.logout.logout')
    </div>

    <script src="{{ asset('js/transaksiMasuk.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('formFilter');
            const inputSearch = document.getElementById('searchTM');
            const tglAwal = document.getElementById('tanggal_awal');
            const tglAkhir = document.getElementById('tanggal_akhir');
            const rows = document.querySelectorAll('.barisTM');

            function filter() {
                const keyword = inputSearch.value.toLowerCase().trim();
                const awal = tglAwal.value;
                const akhir = tglAkhir.value;

                rows.forEach(row => {
                    const cocokTeks = !keyword
                        || row.dataset.id.includes(keyword)
                        || row.dataset.inv.includes(keyword)
                        || row.dataset.sup.includes(keyword);

                    const tgl = row.dataset.tgl; // format Y-m-d, aman dibandingkan sebagai teks
                    const cocokTgl = (!awal || tgl >= awal) && (!akhir || tgl <= akhir);

                    row.style.display = (cocokTeks && cocokTgl) ? '' : 'none';
                });
            }

            inputSearch.addEventListener('input', filter);
            tglAwal.addEventListener('change', filter);
            tglAkhir.addEventListener('change', filter);

            // tombol cari: jangan reload halaman
            form.addEventListener('submit', e => { e.preventDefault(); filter(); });
        });
    </script>
@endsection