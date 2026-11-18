@extends('layouts.app')

@section('title', 'Edit Data Nasabah - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Data Nasabah</h1>
    <a href="{{ route('admin.nasabah.index') }}" class="btn btn-secondary">⬅️ Kembali</a>
</div>

<div class="card" style="max-width: 650px;">
    <form action="{{ route('admin.nasabah.update', $nasabah->id_nasabah) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama">Nama Lengkap *</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $nasabah->nama) }}" required>
        </div>

        <div class="form-group">
            <label for="no_telp">Nomor Telepon *</label>
            <input type="text" name="no_telp" id="no_telp" class="form-control" value="{{ old('no_telp', $nasabah->no_telp) }}" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat" rows="3" class="form-control">{{ old('alamat', $nasabah->alamat) }}</textarea>
        </div>

        <div class="form-group">
            <label for="status">Status *</label>
            <select name="status" id="status" class="form-control" required>
                <option value="aktif" {{ old('status', $nasabah->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="tidak_aktif" {{ old('status', $nasabah->status) === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.nasabah.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
