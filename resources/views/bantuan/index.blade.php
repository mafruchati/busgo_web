@extends('layouts.app')
@section('title', 'Bantuan')

@section('content')
<div class="bantuan-page">

    {{-- HEADER --}}
    <div class="bantuan-header">
        <a href="{{ route('profil') }}" class="back-btn">
            <svg viewBox="0 0 24 24" width="24" fill="white"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <div class="bantuan-title-box">
            <svg viewBox="0 0 24 24" width="20"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg>
            <span>Bantuan</span>
        </div>
    </div>

    <div class="bantuan-body">

        {{-- CARD BANTUAN TELEPON --}}
        <div class="bantuan-card">
            <div class="bantuan-icon">
                <svg viewBox="0 0 24 24" width="22"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
            </div>
            <div class="bantuan-info">
                <div class="bantuan-label">Bantuan Bus</div>
                <div class="bantuan-value">+6282245635674</div>
            </div>
            <svg viewBox="0 0 24 24" width="16" fill="#aaa"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
        </div>

        {{-- CARD BANTUAN EMAIL --}}
        <div class="bantuan-card" style="margin-top:16px">
            <div class="bantuan-icon">
                <svg viewBox="0 0 24 24" width="22"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
            </div>
            <div class="bantuan-info">
                <div class="bantuan-label">Bantuan Email</div>
                <div class="bantuan-value">mafruchatilulfi@gmail.com</div>
            </div>
            <svg viewBox="0 0 24 24" width="16" fill="#aaa"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
        </div>

    </div>
</div>
@endsection
