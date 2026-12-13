@extends('layouts.app-admin')

@section('content')
    <style>
        .sidebar_customer {
            background-color: oklch(92.8% 0.006 264.531);
        }
    </style>
    <div class="p-6">
        <div class="flex flex-col md:flex-row justify-between md:items-center gap-5">
            <div class="flex flex-col gap-3">
                <h3 class="text-header text-xl md:text-2xl capitalize font-medium">customer</h3>
                <div class="flex capitalize font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 mr-1 text-gray-500">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                    </svg>
                    <span class="text-gray-500">total: <span class="text-black">{{ $customer->total() }}</span></span>
                </div>
            </div>
            <div>
                <button data-modal-target="tambahCustomerModal"
                    class="py-2 bg-[#5d5de7] w-full font-medium cursor-pointer hover:bg-[#4040e8] flex gap-2 text-[#ffffff] capitalize rounded-lg md:w-auto justify-center px-6 text-md">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Customer
                </button>
            </div>
        </div>
        <div class="mt-10">
            <div class="mx-auto">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <!-- header -->
                    <div class="flex justify-between items-center px-6 py-4">
                        <div>
                            <h2 class="text-base font-semibold text-gray-800">Data Customer</h2>
                        </div>
                        <div class="flex">
                            <div class="relative">
                                <!-- <input type="text" id="searchCustomer" placeholder="Search..."
                                    class="border border-gray-300 rounded-md pl-10 pr-4 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 w-full md:w-64"> -->
                                <form method="GET" action="" class="relative">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        placeholder="Search..."
                                        class="border border-gray-300 rounded-md pl-10 pr-4 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 w-full md:w-64">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-gray-400">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                        </svg>
                                    </div>
                                </form>   
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-gray-400">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- table 1-->
                    <div class="overflow-x-auto">
                        <table class="min-w-250 md:min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        NO
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Id Customer
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama Customer
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Alamat
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        No. Telp
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        status
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($customer as $cust)
                                    <tr class="baris-customer hover:bg-gray-50 transition-colors"
                                        data-nama="{{ strtolower($cust->nama_customer) }}"
                                        data-alamat="{{ strtolower($cust->alamat ?? '') }}"
                                        data-telp="{{ strtolower($cust->no_telp ?? '') }}"
                                        data-id="{{ strtolower($cust->id_customer) }}">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span class="font-semibold">{{ $loop->iteration }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span
                                                class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700">
                                                {{ $cust->id_customer }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $cust->nama_customer }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $cust->alamat }},
                                            Jakarta Pusat</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $cust->no_telp }}
                                        </td>
                                        @php $aktif = $cust->transaksi_keluar_count > 0; @endphp
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span
                                                class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium
                                                                                    {{ $aktif ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                                {{ $aktif ? 'Aktif' : 'Tidak Aktif' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <div class="flex items-center gap-2">
                                                <button data-modal-target="editCustomerModal{{ $cust->id_customer }}"
                                                    class="cursor-pointer">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                    </svg>
                                                </button>
                                                
                                                    <button data-modal-target="hapusCustomerModal{{ $cust->id_customer }}"
                                                        class="cursor-pointer">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                        </svg>
                                                    </button>
                                                
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @if (($customer ?? null) instanceof \Illuminate\Pagination\LengthAwarePaginator && $customer->total() > 0)
                <div class="mt-6 flex flex-col gap-3 md:flex-row md:items-center justify-center">
                    @if (($customer ?? null) instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        <div class="mt-6">{{ $customer->onEachSide(1)->links('pagination.tombol') }}</div>
                    @endif
                </div>
            @endif
        </div>
        @include('partials.customer.tambah')
        @include('partials.customer.edit')
        @include('partials.customer.hapus')
        @include('partials.logout.logout')
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputSearch = document.getElementById('searchCustomer');
            const rows = document.querySelectorAll('.baris-customer');

            inputSearch.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();

                rows.forEach(row => {
                    const nama = row.getAttribute('data-nama');
                    const alamat = row.getAttribute('data-alamat');
                    const telp = row.getAttribute('data-telp');
                    const id = row.getAttribute('data-id');

                    if (nama.includes(keyword) || alamat.includes(keyword) || telp.includes(keyword) || id.includes(keyword)) {
                        row.style.display = ''; // Tampilkan
                    } else {
                        row.style.display = 'none'; // Sembunyikan
                    }
                });
            });
        });
    </script>
@endsection