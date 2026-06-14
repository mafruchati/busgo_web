@extends('layouts.app')
@section('title', 'Konfirmasi Pemesanan')

@section('content')
<div class="booking-page">

    <div class="booking-header">
        <button onclick="history.back()" class="back-btn">
            <svg viewBox="0 0 24 24" width="24" fill="white"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </button>
        <h1 class="booking-title">Konfirmasi Pemesanan</h1>
    </div>

    <div class="booking-body">
        <div class="drag-bar"></div>
        <h3 class="form-section-title" style="margin-top:12px">Detail Pemesanan</h3>

        {{-- DETAIL CARD --}}
        <div class="detail-card">
            <div class="detail-row">
                <span class="detail-label">Rute</span>
                <span class="detail-value">{{ $jadwal->rute }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tanggal</span>
                <span class="detail-value">{{ $jadwal->tanggal_label }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Terminal</span>
                <span class="detail-value">{{ $jadwal->terminal }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Berangkat</span>
                <span class="detail-value">{{ $jadwal->jam_berangkat }} → {{ $jadwal->jam_tiba }}</span>
            </div>
        </div>

        <div style="height:12px"></div>

        <div class="detail-card">
            <div class="detail-row">
                <span class="detail-label">Penumpang</span>
                <span class="detail-value">{{ $nama }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">{{ $jenisId }}</span>
                <span class="detail-value">{{ $nomorId }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Kursi</span>
                <span class="detail-value">{{ $kursiDipilih }}</span>
            </div>
        </div>

        <div style="height:12px"></div>

        <div class="detail-card">
            <div class="detail-row">
                <span class="detail-label">Metode Bayar</span>
                <span class="detail-value">{{ $metodePembayaran }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total Harga</span>
                <span class="detail-value" style="color:#0A47A2; font-weight:700">
                    Rp {{ number_format($totalHarga, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- FORM SUBMIT (meneruskan semua data ke controller simpan) --}}
        <form action="{{ route('pemesanan.simpan', $jadwal->id) }}" method="POST">
            @csrf
            <input type="hidden" name="kursi_dipilih" value="{{ $kursiDipilih }}">
            <input type="hidden" name="nama" value="{{ $nama }}">
            <input type="hidden" name="jenis_id" value="{{ $jenisId }}">
            <input type="hidden" name="nomor_id" value="{{ $nomorId }}">
            <input type="hidden" name="metode_pembayaran" value="{{ $metodePembayaran }}">

            <button type="submit" class="btn-primary btn-block" style="margin-top:24px">
                Konfirmasi &amp; Bayar
            </button>
        </form>
    </div>
</div>
@endsection
