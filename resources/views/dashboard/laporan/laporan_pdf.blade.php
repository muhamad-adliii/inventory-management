<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan {{ $meta['nama'] }} ({{ $mulai }} s.d. {{ $selesai }})</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 14mm 15mm;
        }

        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        }

        body {
            color: #1e293b;
            margin: 0;
            padding: 20px;
            background: #f8fafc;
        }

        .sheet {
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px 32px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        }

        .toolbar {
            max-width: 1100px;
            margin: 0 auto 14px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-print {
            background: #1e293b;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-print:hover {
            background: #0f172a;
        }

        .kop {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-bottom: 3px solid #1e293b;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .kop h1 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #0f172a;
        }

        .kop p {
            margin: 4px 0 0 0;
            font-size: 12px;
            color: #475569;
        }

        .kop-right {
            text-align: right;
            font-size: 12px;
            color: #475569;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .summary-box {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 14px;
            background: #f8fafc;
        }

        .summary-box .label {
            font-size: 11px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 600;
        }

        .summary-box .val {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            background-color: #1e293b;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.4px;
            padding: 10px 8px;
            border: 1px solid #1e293b;
            text-align: left;
        }

        td {
            padding: 8px;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        tfoot td {
            background-color: #e2e8f0;
            font-weight: 700;
            border-top: 2px solid #1e293b;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .nowrap {
            white-space: nowrap;
        }

        .ttd {
            margin-top: 34px;
            display: flex;
            justify-content: flex-end;
        }

        .ttd-box {
            width: 220px;
            text-align: center;
            font-size: 12px;
        }

        .ttd-space {
            height: 64px;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .sheet {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }

            .toolbar {
                display: none !important;
            }

            th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            tbody tr:nth-child(even),
            tfoot td,
            .summary-box {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    @php
        $rp = fn($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
        $angka = fn($v) => number_format((float) $v, 0, ',', '.');
    @endphp

    <div class="toolbar">
        <span style="font-size: 13px; color: #475569;">Pratinjau Dokumen PDF — Pilih <strong>Save as PDF</strong> pada
            tujuan printer.</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="kop">
            <div>
                <h1>Laporan {{ $meta['nama'] }}</h1>
                <p>
                    Periode:
                    <strong>{{ \Carbon\Carbon::parse($mulai)->locale('id')->translatedFormat('d F Y') }}</strong>
                    s.d.
                    <strong>{{ \Carbon\Carbon::parse($selesai)->locale('id')->translatedFormat('d F Y') }}</strong>
                    @if ($q !== '')
                        &bull; Filter pencarian: "<strong>{{ $q }}</strong>"
                    @endif
                </p>
            </div>
            <div class="kop-right">
                <div>Dicetak oleh: <strong>{{ auth()->user()->nama }}</strong></div>
                <div>Tanggal cetak: {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB</div>
            </div>
        </div>

        <div class="summary">
            <div class="summary-box">
                <div class="label">{{ $meta['total'] }}</div>
                <div class="val">{{ $rp($detail->total) }}</div>
            </div>
            <div class="summary-box">
                <div class="label">{{ $meta['trx'] }}</div>
                <div class="val">{{ $angka($ringkas->transaksi) }} Transaksi</div>
            </div>
            <div class="summary-box">
                <div class="label">{{ $meta['qty'] }}</div>
                <div class="val">{{ $angka($detail->qty) }} Item</div>
            </div>
            <div class="summary-box">
                <div class="label">Variasi Produk</div>
                <div class="val">{{ $angka($detail->item) }} Produk</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 36px;">No</th>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Nama Produk</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Total</th>
                    <th>{{ $meta['pihak'] }}</th>
                    <th>Admin</th>
                    @if ($jenis === 'retur')
                        <th>Alasan Retur</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($allRows as $row)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="nowrap">{{ $row->kode }}</td>
                        <td class="nowrap">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y H:i') }}</td>
                        <td>{{ $row->produk }}</td>
                        <td class="text-center">{{ $angka($row->qty) }}</td>
                        <td class="text-right nowrap">{{ $rp($row->total) }}</td>
                        <td>{{ $row->pihak }}</td>
                        <td>{{ $row->admin }}</td>
                        @if ($jenis === 'retur')
                            <td>{{ $row->keterangan ?? '-' }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $jenis === 'retur' ? 9 : 8 }}" class="text-center" style="padding: 24px;">
                            Tidak ada data pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if ($allRows->count() > 0)
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right">GRAND TOTAL</td>
                        <td class="text-center">{{ $angka($detail->qty) }}</td>
                        <td class="text-right nowrap">{{ $rp($detail->total) }}</td>
                        <td colspan="{{ $jenis === 'retur' ? 3 : 2 }}"></td>
                    </tr>
                </tfoot>
            @endif
        </table>

        <div class="ttd">
            <div class="ttd-box">
                <div>Mengetahui,</div>
                <div>Kepala Gudang / Admin</div>
                <div class="ttd-space"></div>
                <div style="font-weight: 700; text-decoration: underline;">{{ auth()->user()->nama }}</div>
                <div>ID: {{ auth()->user()->id_akun }}</div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>

</html>