@extends('layouts.app')

@section('title', 'Saldo Tabungan Nasabah - Bank Sampah')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Saldo & Tabungan Saya</h1>
        <p style="color: #6b7280; font-size: 14px; margin-top: 4px;">Selamat datang, <strong>{{ $user->name }}</strong>! Berikut informasi saldo dan riwayat setoran sampah Anda.</p>
    </div>
    <a href="{{ route('nasabah.penarikan.index') }}" class="btn btn-primary">💸 Tarik Saldo Tunai</a>
</div>

{{-- Card Saldo Nasabah --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 28px;">
    {{-- Saldo Aktif --}}
    <div class="card" style="margin-bottom: 0; background: linear-gradient(135deg, #065f34, #0d7a41); color: white; border: none;">
        <div style="font-size: 13px; font-weight: 600; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.5px;">Total Saldo Tabungan</div>
        <div style="font-size: 34px; font-weight: 800; margin-top: 8px;">Rp {{ number_format($user->saldo ?? $totalSaldo, 0, ',', '.') }}</div>
        <div style="font-size: 12px; opacity: 0.8; margin-top: 6px;">Dapat dicairkan atau ditabung untuk masa depan</div>
    </div>

    {{-- Total Sampah Disetor --}}
    <div class="card" style="margin-bottom: 0; border-left: 4px solid #16a34a;">
        <div style="font-size: 13px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Total Sampah Disetor</div>
        <div style="font-size: 30px; font-weight: 700; color: #16a34a; margin-top: 8px;">{{ number_format($totalBerat, 2, ',', '.') }} <span style="font-size: 18px; color: #6b7280;">kg</span></div>
        <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">Kontribusi Anda dalam menjaga lingkungan</div>
    </div>

    {{-- Frekuensi Setor --}}
    <div class="card" style="margin-bottom: 0; border-left: 4px solid #2563eb;">
        <div style="font-size: 13px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Frekuensi Setoran</div>
        <div style="font-size: 30px; font-weight: 700; color: #2563eb; margin-top: 8px;">{{ $riwayatTransaksi->count() }} <span style="font-size: 18px; color: #6b7280;">Kali</span></div>
        <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">Total transaksi tercatat</div>
    </div>
</div>

{{-- Riwayat Setoran Milik Sendiri --}}
<div class="card">
    <h3 class="card-title">Riwayat Setoran Sampah Saya</h3>
    <table class="custom-table">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Tanggal Setor</th>
                <th>Jenis Sampah</th>
                <th>Harga Satuan</th>
                <th>Berat (kg)</th>
                <th>Saldo Bertambah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayatTransaksi as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                <td><strong>{{ $item->jenisSampah->nama ?? '-' }}</strong></td>
                <td>Rp {{ number_format($item->jenisSampah->harga_per_kg ?? 0, 0, ',', '.') }} / kg</td>
                <td>{{ number_format($item->berat_kg, 2, ',', '.') }} kg</td>
                <td><strong style="color: #065f34;">+ Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #6b7280; padding: 32px;">
                    Belum ada riwayat setoran sampah. Ayo mulai kumpulkan dan setorkan sampah terpilah Anda ke Bank Sampah!
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
