@extends('layouts.app')

@section('title', 'Tambah Nasabah Baru - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tambah Nasabah Baru</h1>
    <a href="{{ route('admin.nasabah.index') }}" class="btn btn-secondary">⬅️ Kembali</a>
</div>

<div class="card" style="max-width: 650px;">
    <form action="{{ route('admin.nasabah.store') }}" method="POST">
        @csrf

        <h4 style="font-size: 15px; margin-bottom: 14px; color: var(--primary);">Informasi Profil</h4>
        <div class="form-group">
            <label for="nama">Nama Lengkap *</label>
            <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama lengkap nasabah" value="{{ old('nama') }}" required>
        </div>

        <div class="form-group">
            <label for="no_telp">Nomor Telepon / WhatsApp *</label>
            <input type="text" name="no_telp" id="no_telp" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('no_telp') }}" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat" rows="2" class="form-control" placeholder="Alamat tempat tinggal">{{ old('alamat') }}</textarea>
        </div>

        <div class="form-group">
            <label for="status">Status Keaktifan *</label>
            <select name="status" id="status" class="form-control" required>
                <option value="aktif" {{ old('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="tidak_aktif" {{ old('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        <hr style="margin: 20px 0; border: none; border-top: 1px dashed #e5e7eb;">

        <h4 style="font-size: 15px; margin-bottom: 14px; color: var(--primary);">Akun Login Nasabah</h4>
        <div class="form-group">
            <label for="username">Username Akun *</label>
            <input type="text" name="username" id="username" class="form-control" placeholder="Username untuk nasabah login" value="{{ old('username') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Password Akun (Minimal 8 Karakter) *</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 8 karakter" required>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" class="btn btn-primary">Simpan Nasabah</button>
            <a href="{{ route('admin.nasabah.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
