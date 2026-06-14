@extends('layouts.app')
@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="booking-page">
    <div style="background:#0A47A2; flex:1; display:flex; flex-direction:column">

        {{-- BODY PUTIH --}}
        <div class="booking-body" style="flex:1; margin-top:30px; overflow-y:auto">

            {{-- ICON SUKSES --}}
            <div style="text-align:center; padding-top:20px">
                <div class="success-circle">
                    <svg viewBox="0 0 24 24" width="60" fill="#4CAF50"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                </div>
                <h2 class="sukses-title">Pembayaran Berhasil!</h2>
                <p class="sukses-subtitle">Tiket kamu sudah berhasil dipesan</p>
            </div>

            {{-- CARD E-TIKET --}}
            <div class="etiket-card">
                {{-- Header biru --}}
                <div class="etiket-header">
                    <span>{{ $pemesanan->jadwal->kota_asal }}</span>
                    <svg viewBox="0 0 24 24" width="24" fill="white"><path d="M4 11v2h12l-5.5 5.5 1.42 1.42L19.84 12l-7.92-7.92L10.5 5.5 16 11H4z"/></svg>
                    <span>{{ $pemesanan->jadwal->kota_tujuan }}</span>
                </div>

                {{-- Garis putus-putus --}}
                <div class="ticket-dashed-line"></div>

                {{-- Detail --}}
                <div class="etiket-body">
                    <div class="etiket-row">
                        <span>Tanggal</span>
                        <span>{{ $pemesanan->jadwal->tanggal_label }}</span>
                    </div>
                    <div class="etiket-row">
                        <span>Terminal</span>
                        <span>{{ $pemesanan->jadwal->terminal }}</span>
                    </div>
                    <div class="etiket-row">
                        <span>Kursi</span>
                        <span>{{ $pemesanan->kursi_dipilih }}</span>
                    </div>
                    <div class="etiket-row">
                        <span>Metode Bayar</span>
                        <span>{{ $pemesanan->metode_pembayaran }}</span>
                    </div>
                    <div class="etiket-row">
                        <span>Harga</span>
                        <span>{{ $pemesanan->harga_format }}</span>
                    </div>
                    <div class="etiket-row">
                        <span>Status</span>
                        <span style="color:#4CAF50; font-weight:700">Lunas ✓</span>
                    </div>
                </div>

                {{-- Garis putus-putus bawah --}}
                <div class="ticket-dashed-line"></div>

                {{-- Barcode area --}}
                <div class="barcode-area">
                    <div class="barcode-bars">
                        @for($i = 0; $i < 22; $i++)
                        <div class="bar" style="width:{{ $i % 3 == 0 ? 4 : 2 }}px; height:{{ $i % 2 == 0 ? 50 : 35 }}px"></div>
                        @endfor
                    </div>
                    <div class="barcode-code">{{ $pemesanan->kode_booking }}</div>
                </div>
            </div>

        </div>

        {{-- TOMBOL KEMBALI --}}
        <div style="padding: 15px 20px 30px; background:#0A47A2">
            <a href="{{ route('beranda') }}" class="btn-white btn-block">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</div>
@endsection
