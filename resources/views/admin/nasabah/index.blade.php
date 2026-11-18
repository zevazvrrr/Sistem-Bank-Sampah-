@extends('layouts.app')

@section('title', 'Kelola Data Nasabah - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Kelola Data Nasabah</h1>
    <a href="{{ route('admin.nasabah.create') }}" class="btn btn-primary">➕ Tambah Nasabah</a>
</div>

{{-- Form Pencarian Data Nasabah --}}
<div class="card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form action="{{ route('admin.nasabah.index') }}" method="GET" id="form-search-nasabah" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 260px; position: relative;">
            <input 
                type="text" 
                name="search" 
                id="search-input"
                class="form-control" 
                placeholder="Cari berdasarkan nama, username/email, nomor telepon, atau ID..." 
                value="{{ request('search') }}"
                maxlength="100"
                autocomplete="off"
            >
        </div>

        <div style="display: flex; gap: 8px; align-items: center;">
            <button type="submit" class="btn btn-primary" id="btn-submit-search">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-right: 4px;">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                Cari
            </button>

            @if(request()->filled('search'))
                <a href="{{ route('admin.nasabah.index') }}" class="btn btn-secondary" id="btn-reset-search">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-right: 4px;">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                    Reset
                </a>
            @endif
        </div>
    </form>

    @if(request()->filled('search'))
        <div style="margin-top: 10px; font-size: 13.5px; color: var(--text-muted); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <span>
                Menampilkan hasil pencarian untuk: <strong>"{{ request('search') }}"</strong>
                @if(method_exists($nasabahs, 'total'))
                    ({{ $nasabahs->total() }} nasabah ditemukan)
                @endif
            </span>
        </div>
    @endif
</div>

{{-- Tabel Data Nasabah --}}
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
                <td>{{ method_exists($nasabahs, 'firstItem') && $nasabahs->firstItem() ? ($nasabahs->firstItem() + $index) : ($index + 1) }}</td>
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
                        <form action="{{ route('admin.nasabah.destroy', $item->id_nasabah) }}" method="POST" class="form-delete-nasabah">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; color: #6b7280; padding: 32px 20px;">
                    @if(request()->filled('search'))
                        <div style="font-size: 14.5px; margin-bottom: 10px;">
                            Tidak ditemukan data nasabah dengan kata kunci <strong>"{{ request('search') }}"</strong>.
                        </div>
                        <a href="{{ route('admin.nasabah.index') }}" class="btn btn-secondary btn-sm">Kembali ke Semua Data</a>
                    @else
                        <div style="font-size: 14.5px;">Belum ada nasabah terdaftar. Silakan tambahkan nasabah baru.</div>
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if(method_exists($nasabahs, 'hasPages') && $nasabahs->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <span style="font-size: 13px; color: var(--text-muted);">
            Menampilkan {{ $nasabahs->firstItem() ?? 0 }} - {{ $nasabahs->lastItem() ?? 0 }} dari {{ $nasabahs->total() }} nasabah
        </span>
        <div style="font-size: 13px;">
            {{ $nasabahs->links() }}
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script nonce="{{ Vite::cspNonce() }}">
document.addEventListener('DOMContentLoaded', function () {
    // Event listener konfirmasi hapus tanpa inline onsubmit (CSP Compliant)
    const deleteForms = document.querySelectorAll('.form-delete-nasabah');
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const confirmed = confirm('Yakin ingin menghapus nasabah ini? Akun login dan data riwayat terkait akan terhapus.');
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

    // Keyboard shortcut Esc pada input pencarian untuk mengosongkan text
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                searchInput.value = '';
            }
        });
    }
});
</script>
@endsection
