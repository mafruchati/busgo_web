@extends('layouts.app')
@section('title', 'Pilih Pembayaran')

@section('content')
<div class="booking-page">

    <div class="booking-header">
        <a href="{{ route('pemesanan.kursi', $jadwal->id) }}" class="back-btn">
            <svg viewBox="0 0 24 24" width="24" fill="white"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <h1 class="booking-title">Pilih Pembayaran</h1>
    </div>

    <div class="booking-body" style="padding-top: 16px">

        {{-- INFO RUTE + PENUMPANG --}}
        <div class="info-card-blue">
            <div class="info-row">
                <span class="info-label">Rute</span>
                <span class="info-value">{{ $jadwal->rute }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ $jadwal->tanggal_label }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Terminal</span>
                <span class="info-value">{{ $jadwal->terminal }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Kursi</span>
                <span class="info-value">{{ $kursiDipilih }}</span>
            </div>
            <div class="divider" style="margin: 10px 0; background: rgba(255,255,255,0.2)"></div>
            <div class="info-row">
                <span class="info-label">Penumpang</span>
                <span class="info-value">{{ $nama }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">{{ $jenisId }}</span>
                <span class="info-value">{{ $nomorId }}</span>
            </div>
            <div class="divider" style="margin: 10px 0; background: rgba(255,255,255,0.2)"></div>
            <div class="info-row">
                <span class="info-label">Total</span>
                <span class="info-value total-harga">
                    Rp {{ number_format($jadwal->harga * $jumlahKursi, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <form action="{{ route('pemesanan.konfirmasi', $jadwal->id) }}" method="POST" id="form-bayar">
            @csrf
            <input type="hidden" name="kursi_dipilih" value="{{ $kursiDipilih }}">
            <input type="hidden" name="nama" value="{{ $nama }}">
            <input type="hidden" name="jenis_id" value="{{ $jenisId }}">
            <input type="hidden" name="nomor_id" value="{{ $nomorId }}">
            <input type="hidden" name="metode_pembayaran" id="input-metode">

            {{-- DAFTAR METODE PEMBAYARAN --}}
            @foreach($metodeList as $kategori => $items)
            <div class="payment-section">
                <div class="payment-category">{{ $kategori }}</div>
                @foreach($items as $item)
                <div class="payment-option" onclick="selectMetode(this, '{{ $item }}')" data-metode="{{ $item }}">
                    <div class="payment-icon">
                        @if($kategori === 'QRIS')
                            <svg viewBox="0 0 24 24" width="22" fill="#1B2E4B"><path d="M3 11h8V3H3v8zm2-6h4v4H5V5zm8-2v8h8V3h-8zm6 6h-4V5h4v4zM3 21h8v-8H3v8zm2-6h4v4H5v-4zm13 4h2v2h-2v-2zm-6-4h2v2h-2v-2zm2 2h2v2h-2v-2zm-2 4h2v2h-2v-2zm2 0h2v-2h2v4h-4v-2zm2-8h2v2h-2v-2zm-4 4h2v-2h-2v-4h2v2h2v2h-2v2h-2v-2zm2-8h-2v2h2V5z"/></svg>
                        @elseif($kategori === 'Dompet Digital')
                            <svg viewBox="0 0 24 24" width="22" fill="#1B2E4B"><path d="M21 18v1c0 1.1-.9 2-2 2H5c-1.11 0-2-.9-2-2V5c0-1.1.89-2 2-2h14c1.1 0 2 .9 2 2v1h-9c-1.11 0-2 .9-2 2v8c0 1.1.89 2 2 2h9zm-9-2h10V8H12v8zm4-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
                        @else
                            <svg viewBox="0 0 24 24" width="22" fill="#1B2E4B"><path d="M4 10v7h3v-7H4zm6 0v7h3v-7h-3zM2 22h19v-3H2v3zm14-12v7h3v-7h-3zM11.5 1L2 6v2h19V6l-9.5-5z"/></svg>
                        @endif
                    </div>
                    <span class="payment-name">{{ $item }}</span>
                    <div class="payment-radio" id="radio-{{ Str::slug($item) }}"></div>
                </div>
                @endforeach
            </div>
            @endforeach

            <button type="submit" class="btn-primary btn-block" id="btn-konfirmasi" disabled>
                Lanjut ke Konfirmasi
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedMetode = null;

function selectMetode(el, metode) {
    // Reset semua
    document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('active'));
    document.querySelectorAll('.payment-radio').forEach(r => r.classList.remove('checked'));

    // Aktifkan yang dipilih
    el.classList.add('active');
    const slug = metode.toLowerCase().replace(/[^a-z0-9]/g, '-');
    const radio = document.getElementById('radio-' + slug);
    if (radio) radio.classList.add('checked');

    selectedMetode = metode;
    document.getElementById('input-metode').value = metode;
    document.getElementById('btn-konfirmasi').disabled = false;
}

document.getElementById('form-bayar').addEventListener('submit', function(e) {
    if (!selectedMetode) {
        e.preventDefault();
        alert('Pilih metode pembayaran terlebih dahulu.');
    }
});
</script>
@endpush
