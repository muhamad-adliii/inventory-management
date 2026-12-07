<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Transaksi #{{ $transaksi->id_transaksi_keluar }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { margin: 0; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-8 flex justify-center">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-2xl">
        
        <!-- Tombol Print (Gak bakal kecetak) -->
        <div class="no-print mb-6 flex justify-end gap-2">
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded">Cetak Nota</button>
            <button onclick="window.close()" class="bg-gray-400 text-white px-4 py-2 rounded">Tutup</button>
        </div>

        <!-- HEADER NOTA -->
        <div class="text-center mb-8 border-b pb-4">
            <h1 class="text-2xl font-bold">TOKO ANDA / WARUNG</h1>
            <p class="text-sm text-gray-600">Jl. Contoh Alamat No. 123, Jakarta</p>
            <p class="text-sm text-gray-600">Telp: 0812-3456-7890</p>
        </div>

        <!-- INFO TRANSAKSI -->
        <div class="flex justify-between mb-6 text-sm">
            <div>
                <p><strong>No. Transaksi:</strong> {{ $transaksi->id_transaksi_keluar }}</p>
                <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($transaksi->tanggal)->translatedFormat('d F Y H:i') }}</p>
            </div>
            <div class="text-right">
                <p><strong>Customer:</strong> {{ $transaksi->customer->nama_customer ?? '-' }}</p>
                <p><strong>Petugas:</strong> {{ $transaksi->akun->nama ?? '-' }}</p>
            </div>
        </div>

        <!-- TABEL BARANG -->
        <table class="w-full text-sm mb-6 border-collapse">
            <thead>
                <tr class="border-b-2 border-gray-800">
                    <th class="text-left py-2">No</th>
                    <th class="text-left py-2">Barang</th>
                    <th class="text-center py-2">Qty</th>
                    <th class="text-right py-2">Harga</th>
                    <th class="text-right py-2">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi->detailTransaksiKeluar as $index => $item)
                <tr class="border-b border-gray-200">
                    <td class="py-2">{{ $index + 1 }}</td>
                    <td class="py-2">{{ $item->produk->nama_produk ?? '-' }}</td>
                    <td class="text-center py-2">{{ $item->jumlah_barang }}</td>
                    <td class="text-right py-2">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td class="text-right py-2">Rp {{ number_format($item->sub_total, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- TOTAL -->
        <div class="flex justify-end border-t-2 border-gray-800 pt-4">
            <div class="text-right">
                <p class="text-lg font-bold">Total: Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="text-center mt-12 text-sm text-gray-500">
            <p>Terima kasih telah berbelanja!</p>
            <p class="text-xs mt-2">Barang yang sudah dibeli tidak dapat dikembalikan.</p>
        </div>
    </div>
</body>
</html>