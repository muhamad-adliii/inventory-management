<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        table {
            border-collapse: collapse;
            font-family: Calibri, Arial, sans-serif;
            font-size: 11pt;
        }

        .title {
            font-size: 15pt;
            font-weight: bold;
            color: #0f172a;
        }

        .subtitle {
            font-size: 10pt;
            color: #475569;
        }

        th {
            background-color: #1e293b;
            color: #ffffff;
            font-weight: bold;
            border: 1px solid #0f172a;
            padding: 8px 10px;
            text-align: center;
        }

        td {
            border: 1px solid #94a3b8;
            padding: 6px 10px;
            vertical-align: middle;
        }

        .zebra {
            background-color: #f8fafc;
        }

        .total-row td {
            background-color: #e2e8f0;
            font-weight: bold;
            border-top: 2px solid #0f172a;
            border-bottom: 2px solid #0f172a;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .str {
            mso-number-format: "\@";
        }

        .num {
            mso-number-format: "\#\,\#\#0";
        }

        .rp {
            mso-number-format: "\"Rp \"\#\,\#\#0";
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td colspan="{{ $colspan }}" class="title" style="border: none; padding-left: 0;">
                LAPORAN {{ strtoupper($meta['nama']) }}
            </td>
        </tr>
        <tr>
            <td colspan="{{ $colspan }}" class="subtitle" style="border: none; padding-left: 0;">
                Periode: {{ \Carbon\Carbon::parse($mulai)->locale('id')->translatedFormat('d F Y') }} s.d.
                {{ \Carbon\Carbon::parse($selesai)->locale('id')->translatedFormat('d F Y') }}
                @if ($q !== '')
                    | Filter: "{{ $q }}"
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="{{ $colspan }}" class="subtitle" style="border: none; padding-left: 0; padding-bottom: 10px;">
                Dicetak oleh: {{ auth()->user()->nama }} ({{ now()->format('d/m/Y H:i') }})
            </td>
        </tr>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Produk</th>
                <th>Qty</th>
                <th>Total</th>
                <th>{{ $meta['pihak'] }}</th>
                <th>Admin</th>
                @if ($jenis === 'retur')
                    <th>Alasan Retur</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr class="{{ $loop->even ? 'zebra' : '' }}">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="str text-center">{{ $row->kode }}</td>
                    <td class="str text-center">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y H:i') }}</td>
                    <td>{{ $row->produk }}</td>
                    <td class="num text-center">{{ (int) $row->qty }}</td>
                    <td class="rp text-right">{{ (float) $row->total }}</td>
                    <td>{{ $row->pihak }}</td>
                    <td>{{ $row->admin }}</td>
                    @if ($jenis === 'retur')
                        <td>{{ $row->keterangan ?? '-' }}</td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $colspan }}" class="text-center">Tidak ada data pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($rows->count() > 0)
            <tfoot>
                <tr class="total-row">
                    <td colspan="4" class="text-right">GRAND TOTAL</td>
                    <td class="num text-center">{{ (int) $detail->qty }}</td>
                    <td class="rp text-right">{{ (float) $detail->total }}</td>
                    <td colspan="{{ $jenis === 'retur' ? 3 : 2 }}"></td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>

</html>