@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<div class="beranda-page">

    {{-- HEADER BIRU + SEARCH --}}
    <div class="beranda-header">
        <form action="{{ route('beranda') }}" method="GET" id="search-form">
            <div class="search-box">
                <svg class="search-icon" viewBox="0 0 24 24">
                    <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                </svg>
                <input type="text" name="search" id="search-input"
                       placeholder="Cari Rute..."
                       value="{{ $search }}"
                       autocomplete="off">
            </div>
        </form>
    </div>

    {{-- CARD PUTIH LIST --}}
    <div class="beranda-body">
        <div class="drag-bar"></div>
        <h2 class="section-title">Tiket Pilihan</h2>

        @if($jadwal->isEmpty())
            {{-- DATA KOSONG --}}
            <div class="data-kosong">
                <svg viewBox="0 0 24 24" width="64" fill="#ccc"><path d="M20 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
                <p>Rute tidak ditemukan</p>
                <span>Coba kata kunci lain</span>
            </div>
        @else
            <div class="ticket-list">
                @foreach($jadwal as $index => $bus)
                <div class="ticket-row">
                    {{-- Nomor urut --}}
                    <div class="ticket-number">{{ $index + 1 }}</div>

                    {{-- Card tiket --}}
                    <div class="ticket-card">
                        {{-- Baris atas: waktu + ikon --}}
                        <div class="ticket-top">
                            <div>
                                <div class="label-xs">DEPARTURE ON</div>
                                <div class="departure-time">{{ $bus->travel_time }}</div>
                            </div>
                            <div>
                                <div class="label-xs">TRAVEL TIME &nbsp; {{ $bus->travel_time }}</div>
                                <div class="time-row">
                                    <svg viewBox="0 0 24 24" width="14" fill="#888"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
                                    <span>{{ $bus->jam_berangkat }}</span>
                                    &nbsp;
                                    <svg viewBox="0 0 24 24" width="14" fill="#888"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
                                    <span>{{ $bus->jam_tiba }}</span>
                                </div>
                            </div>
                            <svg viewBox="0 0 24 24" width="22" fill="#78909c"><path d="M2.5 19h19v2h-19zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49L21 11.49c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                        </div>

                        <div class="divider"></div>

                        {{-- Rute --}}
                        <div class="ticket-route">
                            <div class="route-dots">
                                <div class="dot dot-orange"></div>
                                <div class="route-line"></div>
                                <div class="dot dot-blue"></div>
                            </div>
                            <div class="route-info">
                                <div class="route-name">{{ $bus->rute }}</div>
                                <div class="label-xs">From</div>
                                <div class="terminal-name">{{ $bus->terminal }}</div>
                                <div class="label-xs">{{ $bus->tanggal_label }}</div>
                            </div>
                        </div>

                        {{-- Harga + tombol --}}
                        <div class="ticket-footer">
                            <div class="harga">{{ $bus->harga_format }}</div>
                            <a href="{{ route('pemesanan.kursi', $bus->id) }}" class="btn-buy">
                                <svg viewBox="0 0 24 24" width="14" fill="white"><path d="M20 12c0-1.1.9-2 2-2V6c0-1.1-.9-2-2-2H4c-1.1 0-1.99.9-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2zm-5 5.5h-6v-3h6v3zm0-6h-6v-3h6v3zm0-6h-6v-3h6v3z"/></svg>
                                BUY TICKET
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-submit saat user mengetik (live search)
document.getElementById('search-input').addEventListener('input', function() {
    clearTimeout(this._timer);
    this._timer = setTimeout(() => document.getElementById('search-form').submit(), 400);
});
</script>
@endpush
