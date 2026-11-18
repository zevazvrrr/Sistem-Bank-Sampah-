@extends('layouts.app')

@section('title', 'Kelola Data Nasabah - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Kelola Data Nasabah</h1>
    <a href="{{ route('admin.nasabah.create') }}" class="btn btn-primary">➕ Tambah Nasabah</a>
</div>

<div class="card">
    <table class="custom-table">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Nama Lengkap</th>
                <th>Username Akun</th>
                <th>No. Telepon</th>
                <th>Alamat</th>
                <th>Status</th>
                <th>Saldo Terkumpul</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($nasabahs as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $item->nama }}</strong></td>
                <td><code style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px;">{{ $item->user->name ?? '-' }}</code></td>
                <td>{{ $item->no_telp }}</td>
                <td>{{ $item->alamat ?? '-' }}</td>
                <td>
                    <span style="padding: 3px 8px; border-radius: 10px; font-size: 12px; font-weight: 600; background: {{ $item->status === 'aktif' ? '#dcfce7; color: #166534;' : '#fee2e2; color: #991b1b;' }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
                <td><strong style="color: #065f34;">Rp {{ number_format($item->user->saldo ?? 0, 0, ',', '.') }}</strong></td>
                <td>
                    <div style="display: flex; gap: 6px;">
                        <a href="{{ route('admin.nasabah.edit', $item->id_nasabah) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form action="{{ route('admin.nasabah.destroy', $item->id_nasabah) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus nasabah ini? Akun login dan data riwayat terkait akan terhapus.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; color: #6b7280; padding: 24px;">Belum ada nasabah terdaftar. Silakan tambahkan nasabah baru.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
