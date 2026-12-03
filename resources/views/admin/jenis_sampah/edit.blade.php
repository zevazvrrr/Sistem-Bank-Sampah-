@extends('layouts.app')

@section('title', 'Edit Jenis Sampah - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Jenis Sampah</h1>
    <a href="{{ route('admin.jenis-sampah.index') }}" class="btn btn-secondary">⬅️ Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.jenis-sampah.update', $jenisSampah->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama">Nama Jenis Sampah *</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $jenisSampah->nama) }}" required>
        </div>

        <div class="form-group">
            <label for="harga_per_kg">Harga per Kg (Rp) *</label>
            <input type="number" step="0.01" min="0" max="9999999999.99" name="harga_per_kg" id="harga_per_kg" class="form-control" value="{{ old('harga_per_kg', $jenisSampah->harga_per_kg) }}" required>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn btn-primary">Perbarui Data</button>
            <a href="{{ route('admin.jenis-sampah.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
