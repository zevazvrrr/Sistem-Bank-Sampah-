@extends('layouts.app')

@section('title', 'Cetak Laporan Transaksi - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Cetak Laporan Transaksi</h1>
    <div style="display: flex; gap: 10px;">
        <button onclick="window.print()" class="btn btn-secondary">🖨️ Cetak Langsung</button>
        <a href="{{ route('admin.laporan.pdf', ['tanggal_mulai' => $tanggalMulai, 'tanggal_akhir' => $tanggalAkhir]) }}" class="btn btn-primary">
            📥 Unduh PDF
        </a>
    </div>
</div>

<!-- Filter Rentang Tanggal -->
<div class="card" style="padding: 18px 24px;">
    <form action="{{ route('admin.laporan.index') }}" method="GET" style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 180px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Dari Tanggal</label>
            <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tanggalMulai }}" required>
        </div>
        <div style="flex: 1; min-width: 180px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Sampai Tanggal</label>
            <input type="date" name="tanggal_akhir" class="form-control" value="{{ $tanggalAkhir }}" required>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
        </div>
    </form>
</div>

<!-- Ringkasan Periode -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Total Transaksi</div>
        <div style="font-size: 24px; font-weight: 700; color: #1f2937; margin-top: 4px;">{{ $transaksi->count() }} Kali</div>
    </div>
    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Total Berat Terkumpul</div>
        <div style="font-size: 24px; font-weight: 700; color: #16a34a; margin-top: 4px;">{{ number_format($totalBerat, 2, ',', '.') }} kg</div>
    </div>
    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Total Nilai Saldo</div>
        <div style="font-size: 24px; font-weight: 700; color: #d97706; margin-top: 4px;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
    </div>
</div>

<!-- Tabel Laporan -->
<div class="card">
    <div style="margin-bottom: 14px; font-size: 14px; color: #4b5563;">
        Periode: <strong>{{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') }}</strong>
    </div>

    <table class="custom-table">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Tanggal</th>
                <th>Nama Nasabah</th>
                <th>Jenis Sampah</th>
                <th>Harga Satuan</th>
                <th>Berat (kg)</th>
                <th>Total Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</td>
                <td><strong>{{ $item->user->name ?? '-' }}</strong></td>
                <td>{{ $item->jenisSampah->nama ?? '-' }}</td>
                <td>Rp {{ number_format($item->jenisSampah->harga_per_kg ?? 0, 0, ',', '.') }}</td>
                <td>{{ number_format($item->berat_kg, 2, ',', '.') }} kg</td>
                <td><strong style="color: #065f34;">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; color: #6b7280; padding: 24px;">Tidak ada transaksi pada rentang tanggal yang dipilih.</td>
            </tr>
            @endforelse
        </tbody>
        @if($transaksi->count() > 0)
        <tfoot>
            <tr style="background: #f8fafc; font-weight: bold;">
                <td colspan="5" style="text-align: right; padding: 12px 16px;">TOTAL:</td>
                <td style="padding: 12px 16px;">{{ number_format($totalBerat, 2, ',', '.') }} kg</td>
                <td style="padding: 12px 16px; color: #065f34;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>

<style nonce="{{ Vite::cspNonce() }}">
@media print {
    aside.sidebar, .btn, .card:first-of-type, form {
        display: none !important;
    }
    main.main-content {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }
}
</style>
@endsection
