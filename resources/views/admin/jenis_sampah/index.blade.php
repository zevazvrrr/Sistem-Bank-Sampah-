@extends('layouts.app')

@section('title', 'Kelola Jenis Sampah - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Kelola Jenis Sampah</h1>
    <a href="{{ route('admin.jenis-sampah.create') }}" class="btn btn-primary">➕ Tambah Jenis Sampah</a>
</div>

<div class="card">
    <table class="custom-table">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Nama Jenis Sampah</th>
                <th>Harga per Kg</th>
                <th style="width: 160px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jenisSampah as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $item->nama }}</strong></td>
                <td>Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }} / kg</td>
                <td>
                    <div style="display: flex; gap: 6px;">
                        <a href="{{ route('admin.jenis-sampah.edit', $item->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form action="{{ route('admin.jenis-sampah.destroy', $item->id) }}" method="POST" class="form-delete-jenis">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #6b7280; padding: 24px;">Belum ada jenis sampah. Silakan tambahkan jenis sampah baru.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script nonce="{{ Vite::cspNonce() }}">
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.form-delete-jenis').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!confirm('Yakin ingin menghapus jenis sampah ini?')) {
                event.preventDefault();
            }
        });
    });
});
</script>
@endsection
