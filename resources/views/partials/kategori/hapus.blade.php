@foreach ($kategori as $item)
<div id="hapusBarangModal{{ $item->id_kategori }}" class="hidden fixed inset-0 bg-black/40 z-20 items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg p-6">
        <div class="flex justify-between items-center mb-10">
            <h2 class="font-medium text-lg md:text-xl">Hapus Kategori</h2>
            <button type="button" data-close-modal="hapusBarangModal{{ $item->id_kategori }}" class="cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        @if ($item->status_aktif)
            <!-- Peringatan: kategori aktif -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-yellow-600 shrink-0 mt-0.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-yellow-800">Kategori ini tercatat dalam transaksi.</p>
                        <p class="text-sm text-yellow-700 mt-1">Kategori <b>{{ $item->nama_kategori }}</b> tidak dapat dihapus karena tercatat di produk.</p>
                    </div>
                </div>
            </div>
            <!-- Hanya tombol Batal -->
            <div class="flex justify-center pt-2">
                <button type="button" data-close-modal="hapusBarangModal{{ $item->id_kategori }}" class="px-4 py-2 border rounded-lg cursor-pointer">Tutup</button>
            </div>
        @else
            <!-- Konfirmasi hapus normal -->
            <p class="text-center text-lg font-normal">
                Apakah Anda yakin ingin menghapus kategori <b>{{ $item->nama_kategori }}</b>?
            </p>
            <form action="{{ route('kategori.destroy', $item->id_kategori) }}" method="POST" class="flex justify-center gap-3 pt-7">
                @csrf
                @method('DELETE')
                <button type="button" data-close-modal="hapusBarangModal{{ $item->id_kategori }}" class="px-4 py-2 border rounded-lg cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-800 hover:bg-red-600 text-white rounded-lg cursor-pointer">Hapus</button>
            </form>
        @endif
    </div>
</div>
@endforeach   