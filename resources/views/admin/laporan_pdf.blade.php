<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Bank Sampah</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; margin: 15px; }
        .header { text-align: center; border-bottom: 2px solid #065f34; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { margin: 0; color: #065f34; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 4px 0 0; color: #555; }
        .info-box { margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background-color: #e8f5e9; color: #065f34; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background-color: #f5f5f5; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Sistem Bank Sampah</h2>
        <p>Laporan Rekapitulasi Transaksi Setoran Sampah</p>
    </div>

    <div class="info-box">
        <strong>Periode:</strong> {{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') }}<br>
        <strong>Dicetak Pada:</strong> {{ now()->translatedFormat('d F Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 25%;">Nasabah</th>
                <th style="width: 20%;">Jenis Sampah</th>
                <th style="width: 15%;" class="text-right">Berat</th>
                <th style="width: 20%;" class="text-right">Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $item->user->name ?? '-' }}</td>
                <td>{{ $item->jenisSampah->nama ?? '-' }}</td>
                <td class="text-right">{{ number_format($item->berat_kg, 2, ',', '.') }} kg</td>
                <td class="text-right">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada transaksi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL:</td>
                <td class="text-right">{{ number_format($totalBerat, 2, ',', '.') }} kg</td>
                <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
