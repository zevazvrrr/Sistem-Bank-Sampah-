@extends('layouts.app')

@section('title', 'Penarikan Saldo - Bank Sampah')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Penarikan Saldo Tunai</h1>
        <p style="color: #6b7280; font-size: 14px; margin-top: 4px;">Ikuti prosedur di bawah ini untuk melakukan penarikan saldo tabungan Anda.</p>
    </div>
    <a href="{{ route('nasabah.saldo') }}" class="btn btn-secondary">⬅️ Kembali ke Saldo</a>
</div>

{{-- Ringkasan Saldo & Prosedur --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="card" style="margin-bottom: 0; background: linear-gradient(135deg, #065f34, #0d7a41); color: white; border: none;">
        <div style="font-size: 12.5px; font-weight: 600; opacity: 0.85; text-transform: uppercase;">Saldo Tersedia</div>
        <div style="font-size: 30px; font-weight: 800; margin-top: 6px;" id="display-saldo-aktif" data-saldo="{{ (float) $user->saldo }}">
            Rp {{ number_format($user->saldo ?? 0, 0, ',', '.') }}
        </div>
        <div style="font-size: 12px; opacity: 0.85; margin-top: 4px;">Minimal penarikan: Rp {{ number_format(\App\Http\Controllers\Nasabah\PenarikanSaldoController::MIN_PENARIKAN, 0, ',', '.') }}</div>
    </div>

    <div class="card" style="margin-bottom: 0; border-left: 4px solid #2563eb;">
        <div style="font-size: 12.5px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Total Sudah Ditarik</div>
        <div style="font-size: 28px; font-weight: 700; color: #1f2937; margin-top: 6px;">Rp {{ number_format($totalDitarik ?? 0, 0, ',', '.') }}</div>
        <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">{{ $riwayatPenarikan->count() }} kali penarikan tercatat</div>
    </div>

    <div class="card" style="margin-bottom: 0; border-left: 4px solid #d97706;">
        <div style="font-size: 12.5px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Prosedur Penarikan</div>
        <ol style="font-size: 12.5px; color: #4b5563; margin-top: 6px; padding-left: 16px; line-height: 1.55;">
            <li>Pastikan akun berstatus <strong>Aktif</strong> &amp; saldo &ge; Rp 10.000.</li>
            <li>Pilih metode <strong>Tunai</strong> &amp; isi nominal penarikan.</li>
            <li>Masukkan <strong>password akun</strong> untuk verifikasi keamanan.</li>
        </ol>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 24px;">
    {{-- Form Penarikan Saldo --}}
    <div class="card" style="margin-bottom: 0;">
        <h3 class="card-title">Formulir Penarikan Saldo</h3>

        @php
            $isTidakAktif = $user->nasabah && $user->nasabah->status === 'tidak_aktif';
            $saldoCukup = (float) $user->saldo >= \App\Http\Controllers\Nasabah\PenarikanSaldoController::MIN_PENARIKAN;
        @endphp

        @if($isTidakAktif)
            <div class="alert alert-danger" style="margin-bottom: 16px;">
                Akun Anda berstatus <strong>Tidak Aktif</strong>. Silakan hubungi pengelola Bank Sampah untuk mengaktifkan kembali fitur penarikan.
            </div>
        @elseif(!$saldoCukup)
            <div class="alert alert-danger" style="margin-bottom: 16px;">
                Saldo Anda belum mencapai batas minimal penarikan (Rp {{ number_format(\App\Http\Controllers\Nasabah\PenarikanSaldoController::MIN_PENARIKAN, 0, ',', '.') }}).
            </div>
        @endif

        <form action="{{ route('nasabah.penarikan.store') }}" method="POST" id="form-penarikan" autocomplete="off">
            @csrf

            {{-- Prosedur 1: Metode Pencairan --}}
            <div class="form-group">
                <label>1. Pilih Metode Pencairan *</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <label style="display: flex; align-items: flex-start; gap: 10px; padding: 12px; border: 2px solid var(--primary); border-radius: 8px; background: var(--primary-light); cursor: pointer; margin-bottom: 0;">
                        <input type="radio" name="metode" value="tunai" checked style="margin-top: 3px;">
                        <div>
                            <div style="font-weight: 700; color: var(--primary); font-size: 14px;">💵 Penarikan Tunai</div>
                            <div style="font-size: 12px; color: #4b5563; font-weight: 400;">Ambil langsung di loket Bank Sampah</div>
                        </div>
                    </label>

                    <label style="display: flex; align-items: flex-start; gap: 10px; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: #f9fafb; opacity: 0.65; cursor: not-allowed; margin-bottom: 0;">
                        <input type="radio" name="metode" value="transfer" disabled style="margin-top: 3px;">
                        <div>
                            <div style="font-weight: 700; color: #6b7280; font-size: 14px;">🏦 Transfer Bank / E-Wallet</div>
                            <div style="font-size: 11.5px; color: #dc2626; font-weight: 600;">Belum tersedia saat ini</div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Prosedur 2: Nominal & Catatan --}}
            <div class="form-group">
                <label for="jumlah">2. Nominal Penarikan (Rp) *</label>
                <input
                    type="number"
                    name="jumlah"
                    id="jumlah"
                    class="form-control"
                    placeholder="Contoh: 50000"
                    min="{{ \App\Http\Controllers\Nasabah\PenarikanSaldoController::MIN_PENARIKAN }}"
                    max="{{ max(\App\Http\Controllers\Nasabah\PenarikanSaldoController::MIN_PENARIKAN, floor((float) $user->saldo)) }}"
                    step="1000"
                    value="{{ old('jumlah') }}"
                    {{ ($isTidakAktif || !$saldoCukup) ? 'disabled' : 'required' }}
                >
            </div>

            <div class="form-group">
                <label for="keterangan">Catatan Pengambilan (Opsional)</label>
                <input
                    type="text"
                    name="keterangan"
                    id="keterangan"
                    class="form-control"
                    placeholder="Contoh: Ambil tunai hari ini"
                    maxlength="255"
                    value="{{ old('keterangan') }}"
                    {{ ($isTidakAktif || !$saldoCukup) ? 'disabled' : '' }}
                >
            </div>

            {{-- Prosedur 3: Verifikasi Password --}}
            <div class="form-group">
                <label for="password">3. Konfirmasi Password Akun *</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Masukkan password akun Anda untuk verifikasi"
                    autocomplete="current-password"
                    {{ ($isTidakAktif || !$saldoCukup) ? 'disabled' : 'required' }}
                >
            </div>

            <button
                type="submit"
                id="btn-submit-penarikan"
                class="btn btn-primary"
                style="width: 100%; padding: 12px; font-size: 15px; margin-top: 6px;"
                {{ ($isTidakAktif || !$saldoCukup) ? 'disabled' : '' }}
            >
                💸 Konfirmasi &amp; Tarik Saldo Tunai
            </button>
        </form>
    </div>

    {{-- Ringkasan Estimasi --}}
    <div>
        <div class="card" style="background: #f8fafc; border-top: 4px solid var(--primary); margin-bottom: 0;">
            <h3 class="card-title" style="margin-bottom: 12px;">Ringkasan Penarikan</h3>
            <div style="font-size: 13.5px; color: #4b5563; line-height: 1.6;">
                <p>Saldo saat ini: <br><strong style="font-size: 16px; color: #1f2937;">Rp {{ number_format($user->saldo ?? 0, 0, ',', '.') }}</strong></p>
                <hr style="margin: 12px 0; border: none; border-top: 1px dashed #d1d5db;">
                <p>Nominal ditarik: <br><strong id="preview-nominal" style="font-size: 16px; color: #dc2626;">- Rp 0</strong></p>
                <hr style="margin: 12px 0; border: none; border-top: 1px dashed #d1d5db;">
                <p style="color: var(--primary); font-weight: 600;">Estimasi Sisa Saldo: <br>
                    <span id="preview-sisa" style="font-size: 22px; font-weight: 700; color: var(--primary);">Rp {{ number_format($user->saldo ?? 0, 0, ',', '.') }}</span>
                </p>
            </div>
            <div style="margin-top: 16px; font-size: 12px; color: #6b7280; background: #e0f2fe; padding: 10px; border-radius: 6px;">
                💡 Setelah berhasil, simpan <strong>Kode Penarikan</strong> pada tabel riwayat untuk ditunjukkan saat pengambilan uang tunai.
            </div>
        </div>
    </div>
</div>

{{-- Riwayat Penarikan Saldo --}}
<div class="card">
    <h3 class="card-title">Riwayat Penarikan Saldo Saya</h3>
    <table class="custom-table">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Kode Penarikan</th>
                <th>Tanggal</th>
                <th>Metode</th>
                <th>Keterangan</th>
                <th>Jumlah Ditarik</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayatPenarikan as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><code style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px;">{{ $item->kode_penarikan }}</code></td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                <td>{{ ucfirst($item->metode) }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                <td><strong style="color: #dc2626;">- Rp {{ number_format($item->jumlah, 0, ',', '.') }}</strong></td>
                <td>
                    <span style="padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; background: #dcfce7; color: #166534;">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; color: #6b7280; padding: 28px;">
                    Belum ada riwayat penarikan saldo.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script nonce="{{ Vite::cspNonce() }}">
document.addEventListener('DOMContentLoaded', function () {
    const saldoEl = document.getElementById('display-saldo-aktif');
    const jumlahInput = document.getElementById('jumlah');
    const previewNominal = document.getElementById('preview-nominal');
    const previewSisa = document.getElementById('preview-sisa');

    if (!saldoEl || !jumlahInput || !previewNominal || !previewSisa) {
        return;
    }

    const saldoAktif = parseFloat(saldoEl.dataset.saldo || '0');

    function updatePreview() {
        const nominal = Math.max(0, parseFloat(jumlahInput.value) || 0);
        const sisa = saldoAktif - nominal;

        previewNominal.textContent = '- Rp ' + Math.round(nominal).toLocaleString('id-ID');
        if (sisa < 0) {
            previewSisa.textContent = 'Saldo tidak cukup';
            previewSisa.style.color = '#dc2626';
        } else {
            previewSisa.textContent = 'Rp ' + Math.round(sisa).toLocaleString('id-ID');
            previewSisa.style.color = 'var(--primary)';
        }
    }

    jumlahInput.addEventListener('input', updatePreview);
    updatePreview();
});
</script>
@endsection

