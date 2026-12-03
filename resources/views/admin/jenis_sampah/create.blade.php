@extends('layouts.app')

@section('title', 'Tambah Jenis Sampah - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tambah Jenis Sampah</h1>
    <a href="{{ route('admin.jenis-sampah.index') }}" class="btn btn-secondary">⬅️ Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.jenis-sampah.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nama">Nama Jenis Sampah *</label>
            <input type="text" name="nama" id="nama" class="form-control" placeholder="Contoh: Kardus, Botol Plastik PET" value="{{ old('nama') }}" required>
        </div>

        <div class="form-group">
            <label for="harga_per_kg">Harga per Kg (Rp) *</label>
            <input type="number" step="0.01" min="0" max="9999999999.99" name="harga_per_kg" id="harga_per_kg" class="form-control" placeholder="Contoh: 3000" value="{{ old('harga_per_kg') }}" required>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn btn-primary">Simpan Jenis Sampah</button>
            <a href="{{ route('admin.jenis-sampah.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
