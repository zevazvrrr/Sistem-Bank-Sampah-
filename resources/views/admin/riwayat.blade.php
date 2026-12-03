@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Riwayat Transaksi Sampah</h1>
    <a href="{{ route('admin.input-sampah.index') }}" class="btn btn-primary">➕ Input Transaksi Baru</a>
</div>

{{-- Filter Rentang Tanggal --}}
<div class="card" style="padding: 18px 24px;">
    <form action="{{ route('admin.riwayat.index') }}" method="GET" style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 180px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
        </div>
        <div style="flex: 1; min-width: 180px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Filter Data</button>
            @if(request('tanggal_mulai') || request('tanggal_akhir'))
                <a href="{{ route('admin.riwayat.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Transaksi --}}
<div class="card">
    <table class="custom-table">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Tanggal</th>
                <th>Nama Nasabah</th>
                <th>Jenis Sampah</th>
                <th>Berat (kg)</th>
                <th>Total Harga (Saldo)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $item)
            <tr>
                <td>{{ $transaksi->firstItem() ? $transaksi->firstItem() + $index : $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</td>
                <td><strong>{{ $item->user->name ?? '-' }}</strong></td>
                <td>{{ $item->jenisSampah->nama ?? '-' }}</td>
                <td>{{ number_format($item->berat_kg, 2, ',', '.') }} kg</td>
                <td><strong style="color: #065f34;">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #6b7280; padding: 24px;">Belum ada riwayat transaksi sampah yang tercatat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $transaksi->links() }}
    </div>
</div>
@endsection
