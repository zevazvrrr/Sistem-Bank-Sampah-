@extends('layouts.app')

@section('title', 'Input Setoran Sampah - Bank Sampah')

@section('content')
<div class="page-header">
    <h1 class="page-title">Input Setoran Sampah</h1>
    <a href="{{ route('admin.riwayat.index') }}" class="btn btn-secondary">📜 Lihat Riwayat</a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    {{-- Form Input --}}
    <div class="card">
        <h3 class="card-title">Form Tambah Setoran Sampah</h3>

        <form action="{{ route('admin.input-sampah.store') }}" method="POST" id="form-transaksi">
            @csrf

            {{-- Pilih Nasabah --}}
            <div class="form-group">
                <label for="user_id">Pilih Nasabah *</label>
                <select name="user_id" id="user_id" class="form-control" required>
                    <option value="">-- Pilih Akun Nasabah --</option>
                    @foreach($nasabah as $n)
                        <option value="{{ $n->id }}" {{ old('user_id') == $n->id ? 'selected' : '' }}>
                            {{ $n->name }} (Saldo: Rp {{ number_format($n->saldo, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Pilih Jenis Sampah --}}
            <div class="form-group">
                <label for="jenis_sampah_id">Pilih Jenis Sampah *</label>
                <select name="jenis_sampah_id" id="jenis_sampah_id" class="form-control" required>
                    <option value="">-- Pilih Jenis Sampah --</option>
                    @foreach($jenisSampah as $j)
                        <option value="{{ $j->id }}" data-harga="{{ $j->harga_per_kg }}" {{ old('jenis_sampah_id') == $j->id ? 'selected' : '' }}>
                            {{ $j->nama }} - Rp {{ number_format($j->harga_per_kg, 0, ',', '.') }} / kg
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Berat (kg) --}}
            <div class="form-group">
                <label for="berat_kg">Berat Sampah (kg) *</label>
                <input type="number" step="0.01" min="0.01" max="999999.99" name="berat_kg" id="berat_kg" class="form-control" placeholder="Contoh: 2.5" value="{{ old('berat_kg') }}" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 15px; margin-top: 10px;">
                💾 Simpan Transaksi & Tambah Saldo
            </button>
        </form>
    </div>

    {{-- Ringkasan Kalkulasi --}}
    <div>
        <div class="card" style="background: #f8fafc; border-top: 4px solid var(--primary);">
            <h3 class="card-title" style="margin-bottom: 12px;">Kalkulator Otomatis</h3>
            <div style="font-size: 13.5px; color: #4b5563; line-height: 1.6;">
                <p>Harga per kg: <br><strong id="preview-harga" style="font-size: 16px; color: #1f2937;">Rp 0</strong></p>
                <hr style="margin: 12px 0; border: none; border-top: 1px dashed #d1d5db;">
                <p>Berat yang diinput: <br><strong id="preview-berat" style="font-size: 16px; color: #1f2937;">0 kg</strong></p>
                <hr style="margin: 12px 0; border: none; border-top: 1px dashed #d1d5db;">
                <p style="color: var(--primary); font-weight: 600;">Total Saldo Masuk: <br>
                    <span id="preview-total" style="font-size: 22px; font-weight: 700; color: var(--primary);">Rp 0</span>
                </p>
            </div>
            <div style="margin-top: 16px; font-size: 12px; color: #6b7280; background: #e0f2fe; padding: 10px; border-radius: 6px;">
                💡 <em>Sistem menggunakan database transaction untuk menjamin data transaksi dan saldo nasabah selalu konsisten.</em>
            </div>
        </div>
    </div>
</div>

<script nonce="{{ Vite::cspNonce() }}">
    const jenisSelect = document.getElementById('jenis_sampah_id');
    const beratInput = document.getElementById('berat_kg');
    const previewHarga = document.getElementById('preview-harga');
    const previewBerat = document.getElementById('preview-berat');
    const previewTotal = document.getElementById('preview-total');

    function hitungTotal() {
        const selectedOption = jenisSelect.options[jenisSelect.selectedIndex];
        const harga = selectedOption && selectedOption.dataset.harga ? parseFloat(selectedOption.dataset.harga) : 0;
        const berat = parseFloat(beratInput.value) || 0;
        const total = harga * berat;

        previewHarga.innerText = 'Rp ' + harga.toLocaleString('id-ID');
        previewBerat.innerText = berat + ' kg';
        previewTotal.innerText = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    }

    jenisSelect.addEventListener('change', hitungTotal);
    beratInput.addEventListener('input', hitungTotal);
    hitungTotal();
</script>
@endsection
