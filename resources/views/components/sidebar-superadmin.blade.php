{{-- SIDEBAR: components/sidebar-superadmin.blade.php --}}
@php
    // Daftar menu dibuat sekali di sini, jadi tambah/hapus menu cukup 1 baris.
    $menu = [
        [
            'label' => null,
            'items' => [
                [
                    'text' => 'Dashboard',
                    'url' => url('/'),
                    'class' => 'sidebar_dashboard',
                    'match' => '/',
                    'icon' => 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z'
                ],
            ],
        ],
        [
            'label' => 'Master data',
            'items' => [
                [
                    'text' => 'Manajemen akun',
                    'url' => url('akun'),
                    'class' => 'sidebar_akun',
                    'match' => 'akun*',
                    'icon' => 'M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z'
                ],
                [
                    'text' => 'Produk',
                    'url' => url('produk'),
                    'class' => 'sidebar_produk',
                    'match' => 'produk*',
                    'icon' => 'm21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'
                ],
                [
                    'text' => 'Kategori barang',
                    'url' => url('kategori'),
                    'class' => 'sidebar_kategori',
                    'match' => 'kategori*',
                    'icon' => 'M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 0 1-1.125-1.125v-3.75ZM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-8.25ZM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-2.25Z'
                ],
                [
                    'text' => 'Supplier',
                    'url' => url('supplier'),
                    'class' => 'sidebar_supplier',
                    'match' => 'supplier*',
                    'icon' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'
                ],
                [
                    'text' => 'Customer',
                    'url' => url('customer'),
                    'class' => 'sidebar_customer',
                    'match' => 'customer*',
                    'icon' => 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z'
                ],
            ],
        ],
        [
            'label' => 'Transaksi',
            'items' => [
                [
                    'text' => 'Transaksi masuk',
                    'url' => url('barang_masuk'),
                    'class' => 'sidebar_barang_masuk',
                    'match' => 'barang_masuk*',
                    'icon' => 'm7.875 14.25 1.214 1.942a2.25 2.25 0 0 0 1.908 1.058h2.006c.776 0 1.497-.4 1.908-1.058l1.214-1.942M2.41 9h4.636a2.25 2.25 0 0 1 1.872 1.002l.164.246a2.25 2.25 0 0 0 1.872 1.002h2.092a2.25 2.25 0 0 0 1.872-1.002l.164-.246A2.25 2.25 0 0 1 16.954 9h4.636M2.41 9a2.25 2.25 0 0 0-.16.832V12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 12V9.832c0-.287-.055-.57-.16-.832M2.41 9a2.25 2.25 0 0 1 .382-.632l3.285-3.832a2.25 2.25 0 0 1 1.708-.786h8.43c.657 0 1.281.287 1.709.786l3.284 3.832c.163.19.291.404.382.632M4.5 20.25h15A2.25 2.25 0 0 0 21.75 18v-2.625c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125V18a2.25 2.25 0 0 0 2.25 2.25Z'
                ],
                [
                    'text' => 'Transaksi keluar',
                    'url' => url('transaksi_keluar'),
                    'class' => 'sidebar_barang_keluar',
                    'match' => 'transaksi_keluar*',
                    'icon' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z'
                ],
                [
                    'text' => 'Retur barang',
                    'url' => url('retur'),
                    'class' => 'sidebar_retur',
                    'match' => 'retur*',
                    'icon' => 'M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3'
                ],
            ],
        ],
        [
            'label' => 'Lainnya',
            'items' => [
                [
                    'text' => 'Laporan',
                    'url' => url('laporan'),
                    'class' => 'sidebar_laporan',
                    'match' => 'laporan*',
                    'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z'
                ],
                [
                    'text' => 'Log aktivitas',
                    'url' => url('aktivitas'),
                    'class' => 'sidebar_log',
                    'match' => 'aktivitas*',
                    'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'
                ],
            ],
        ],
    ];
@endphp

<div class="flex min-h-full flex-col">

    {{-- Brand --}}
    <div class="flex h-20 items-center gap-3 border-b border-gray-400 px-5">
        <img src="{{ asset('image/logo.png') }}" alt="Logo Stockly" class="h-14 w-20 object-contain">
        <div class="leading-tight">
            <p class="text-xl font-semibold text-slate-900">Stockly</p>
            <p class="text-xs text-slate-500">Inventory Management</p>
        </div>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 space-y-6 px-3 py-5" aria-label="Menu utama">
        @foreach ($menu as $group)
            <div>
                @if ($group['label'])
                    <p class="mb-2 px-3 text-xs font-medium text-slate-400">{{ $group['label'] }}</p>
                @endif

                <ul class="space-y-1">
                    @foreach ($group['items'] as $item)
                            @php $active = request()->is($item['match']); @endphp
                            <li>
                                <a href="{{ $item['url'] }}" @if ($active) aria-current="page" @endif class="{{ $item['class'] }} relative flex items-center gap-3 rounded-lg px-3 py-2 text-[15px] font-medium transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600
                                                                                {{ $active
                        ? 'bg-teal-50 text-[#345a94] before:absolute before:inset-y-2 before:left-0 before:w-1 before:rounded-r-full before:bg-[#345a94]'
                        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="size-5 shrink-0" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                                    </svg>
                                    <span>{{ $item['text'] }}</span>
                                </a>
                            </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <div class="border-t border-slate-200 p-3">
        <form id="formLogout" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="button" id="btnLogoutSidebar" data-modal-target="logoutModal"
                class="sidebar_logout flex w-full cursor-pointer items-center gap-3 rounded-lg px-3 py-2 text-[15px] font-medium text-red-600 transition-colors duration-200 hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-5 shrink-0" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>