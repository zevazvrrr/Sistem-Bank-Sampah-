@extends('layouts.app')

@section('title', 'Dashboard Admin - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard Pengelola</h1>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 28px;">
    <!-- Card Total Nasabah -->
    <div class="card" style="margin-bottom: 0; border-left: 4px solid #2563eb;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 13px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Total Nasabah</div>
                <div style="font-size: 30px; font-weight: 700; color: #1f2937; margin-top: 6px;">{{ number_format($totalNasabah) }}</div>
                <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">Akun nasabah terdaftar</div>
            </div>
            <div style="font-size: 36px; background: #eff6ff; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 12px;">👥</div>
        </div>
    </div>

    <!-- Card Total Sampah Terkumpul -->
    <div class="card" style="margin-bottom: 0; border-left: 4px solid #16a34a;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 13px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Total Sampah</div>
                <div style="font-size: 30px; font-weight: 700; color: #16a34a; margin-top: 6px;">{{ number_format($totalSampah, 2, ',', '.') }} <span style="font-size: 18px; font-weight: 500; color: #4b5563;">kg</span></div>
                <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">Terkumpul dari semua setoran</div>
            </div>
            <div style="font-size: 36px; background: #f0fdf4; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 12px;">♻️</div>
        </div>
    </div>

    <!-- Card Total Saldo -->
    <div class="card" style="margin-bottom: 0; border-left: 4px solid #d97706;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 13px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Total Nilai Saldo</div>
                <div style="font-size: 30px; font-weight: 700; color: #d97706; margin-top: 6px;">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</div>
                <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">Akumulasi transaksi nasabah</div>
            </div>
            <div style="font-size: 36px; background: #fef3c7; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 12px;">💰</div>
        </div>
    </div>
</div>

<div class="card">
    <h3 class="card-title">Aksi Cepat Pengelola</h3>
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <a href="{{ route('admin.input-sampah.index') }}" class="btn btn-primary">➕ Input Setoran Sampah</a>
        <a href="{{ route('admin.nasabah.create') }}" class="btn btn-secondary">👥 Tambah Nasabah</a>
        <a href="{{ route('admin.jenis-sampah.index') }}" class="btn btn-secondary">♻️ Kelola Harga Jenis Sampah</a>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">📄 Cetak Laporan</a>
    </div>
</div>
@endsection
