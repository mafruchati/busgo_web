@extends('layouts.app')
@section('title', 'E-Ticket')

@section('content')
<div class="tiket-page">

    <div class="tiket-header">
        <a href="{{ route('beranda') }}" class="back-btn">
            <svg viewBox="0 0 24 24" width="20" fill="white"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <h1 class="tiket-title">E-TICKET</h1>
        <div style="width:36px"></div>
    </div>

    <div class="tiket-body" style="overflow-y:auto; flex:1; padding: 20px 16px 100px">

        @if($tiket->isEmpty())
        <div class="data-kosong" style="margin-top:60px">
            <svg viewBox="0 0 24 24" width="64" fill="#ccc"><path d="M20 12c0-1.1.9-2 2-2V6c0-1.1-.9-2-2-2H4c-1.1 0-1.99.9-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2zm-5 5.5h-6v-3h6v3zm0-6h-6v-3h6v3zm0-6h-6v-3h6v3z"/></svg>
            <p>Belum ada tiket</p>
            <span>Tiket yang berhasil dipesan akan muncul di sini</span>
            <a href="{{ route('beranda') }}" class="btn-primary" style="margin-top:16px; display:inline-block">
                Pesan Tiket
            </a>
        </div>
        @else

        @foreach($tiket as $t)
        <div class="etiket-card" style="margin-bottom: 24px">

            {{-- Header biru --}}
            <div class="etiket-header">
                <div style="text-align:center">
                    <div style="font-size:11px; opacity:.7; letter-spacing:1px">FROM</div>
                    <div style="font-size:20px; font-weight:700">{{ $t->jadwal->kota_asal }}</div>
                    <div style="font-size:10px; opacity:.7">{{ strtoupper(substr($t->jadwal->kota_asal, 0, 3)) }}</div>
                </div>
                <svg viewBox="0 0 24 24" width="28" fill="white"><path d="M4 11v2h12l-5.5 5.5 1.42 1.42L19.84 12l-7.92-7.92L10.5 5.5 16 11H4z"/></svg>
                <div style="text-align:center">
                    <div style="font-size:11px; opacity:.7; letter-spacing:1px">TO</div>
                    <div style="font-size:20px; font-weight:700">{{ $t->jadwal->kota_tujuan }}</div>
                    <div style="font-size:10px; opacity:.7">{{ strtoupper(substr($t->jadwal->kota_tujuan, 0, 3)) }}</div>
                </div>
            </div>

            {{-- Info penerbangan --}}
            <div style="display:flex; justify-content:space-between; padding:14px 20px; background:#f9fafc; border-bottom:1px solid #eee">
                <div style="text-align:center">
                    <div style="font-size:10px; color:#aaa">BERANGKAT</div>
                    <div style="font-size:18px; font-weight:700">{{ $t->jadwal->jam_berangkat }}</div>
                </div>
                <div style="text-align:center">
                    <div style="font-size:10px; color:#aaa">DURASI</div>
                    <div style="font-size:14px; font-weight:600; color:#555">{{ $t->jadwal->travel_time }}</div>
                </div>
                <div style="text-align:center">
                    <div style="font-size:10px; color:#aaa">TIBA</div>
                    <div style="font-size:18px; font-weight:700">{{ $t->jadwal->jam_tiba }}</div>
                </div>
            </div>

            {{-- Garis putus-putus --}}
            <div class="ticket-dashed-line"></div>

            {{-- Detail --}}
            <div class="etiket-body">
                <div class="etiket-row">
                    <span>Penumpang</span>
                    <span style="font-weight:600">{{ $t->nama_penumpang }}</span>
                </div>
                <div class="etiket-row">
                    <span>Tanggal</span>
                    <span>{{ $t->jadwal->tanggal_label }}</span>
                </div>
                <div class="etiket-row">
                    <span>Kursi</span>
                    <span>{{ $t->kursi_dipilih }}</span>
                </div>
                <div class="etiket-row">
                    <span>Terminal</span>
                    <span>{{ $t->jadwal->terminal }}</span>
                </div>
                <div class="etiket-row">
                    <span>Kelas</span>
                    <span>Executive Sleeper</span>
                </div>
                <div class="etiket-row">
                    <span>Status</span>
                    <span class="status-badge">CONFIRMED ✓</span>
                </div>
            </div>

            <div class="ticket-dashed-line"></div>

            {{-- Barcode --}}
            <div class="barcode-area">
                <div class="barcode-bars">
                    @for($i = 0; $i < 22; $i++)
                    <div class="bar" style="width:{{ $i % 3 == 0 ? 4 : 2 }}px; height:{{ $i % 2 == 0 ? 50 : 35 }}px"></div>
                    @endfor
                </div>
                <div class="barcode-code">{{ $t->kode_booking }}</div>
            </div>

        </div>
        @endforeach
        @endif
    </div>
</div>
@endsection
