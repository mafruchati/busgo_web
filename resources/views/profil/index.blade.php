@extends('layouts.app')
@section('title', 'Profil')

@section('content')
<div class="profil-page">

    {{-- HEADER --}}
    <div class="profil-header">
        <div class="profil-logo-box">
            <svg viewBox="0 0 24 24" width="28" fill="#1B2E4B"><path d="M4 16c0 .88.39 1.67 1 2.22V20c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h8v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1.78c.61-.55 1-1.34 1-2.22V6c0-3.5-3.58-4-8-4s-8 .5-8 4v10zm3.5 1c-.83 0-1.5-.67-1.5-1.5S6.67 14 7.5 14s1.5.67 1.5 1.5S8.33 17 7.5 17zm9 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm1.5-6H6V6h12v5z"/></svg>
        </div>
        <div class="profil-name-box">
            <span>My Profil</span>
        </div>
        <svg viewBox="0 0 24 24" width="26" fill="white"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
    </div>

    <div class="profil-body">

        {{-- SECTION: RINCIAN SAYA --}}
        @php
        $sections = [
            'Rincian Saya' => [
                ['icon' => 'lock', 'label' => 'Informasi Profil'],
                ['icon' => 'receipt', 'label' => 'Pemesanan'],
                ['icon' => 'people', 'label' => 'Penumpang'],
                ['icon' => 'notif', 'label' => 'Notifikasi'],
            ],
            'Pembayaran' => [
                ['icon' => 'card', 'label' => 'Metode Pembayaran'],
                ['icon' => 'bank', 'label' => 'Rekening Pengembalian Dana'],
            ],
            'Lainnya' => [
                ['icon' => 'help', 'label' => 'Bantuan'],
                ['icon' => 'info', 'label' => 'Tentang Aplikasi'],
                ['icon' => 'logout', 'label' => 'Keluar'],
            ],
        ];
        @endphp

        @foreach($sections as $title => $items)
        <div class="profil-section">
            <div class="profil-section-title">{{ $title }}</div>
            <div class="profil-menu-card">
                @foreach($items as $item)
                    @if($item['label'] === 'Keluar')
                    <div class="profil-menu-item">
                        <div class="menu-icon">
                            <svg viewBox="0 0 24 24" width="20"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                        </div>
                        <span>{{ $item['label'] }}</span>
                        <svg class="menu-arrow" viewBox="0 0 24 24" width="16"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                        <form action="{{ route('logout') }}" method="POST" style="display:none" id="logout-form">@csrf</form>
                        <a href="#" onclick="document.getElementById('logout-form').submit(); return false"
                           style="position:absolute;inset:0"></a>
                    </div>
                    @elseif($item['label'] === 'Bantuan')
                    <a href="{{ route('bantuan') }}" class="profil-menu-item" style="text-decoration:none; color:inherit">
                        <div class="menu-icon">
                            <svg viewBox="0 0 24 24" width="20"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg>
                        </div>
                        <span>{{ $item['label'] }}</span>
                        <svg class="menu-arrow" viewBox="0 0 24 24" width="16"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                    </a>
                    @else
                    <div class="profil-menu-item">
                        <div class="menu-icon">
                            <svg viewBox="0 0 24 24" width="20"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                        <span>{{ $item['label'] }}</span>
                        <svg class="menu-arrow" viewBox="0 0 24 24" width="16"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                    </div>
                    @endif
                    @if(!$loop->last)<div class="menu-divider"></div>@endif
                @endforeach
            </div>
        </div>
        @endforeach

    </div>
</div>
@endsection
