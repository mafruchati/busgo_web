<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BusGo – @yield('title', 'Pemesanan Tiket Bus')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <style>
        /* CSS KHUSUS UNTUK HALAMAN LOGIN & REGISTER SAJA */
        .auth-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #1e293b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-desktop-container {
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            display: flex;
            overflow: hidden;
        }
        .auth-branding {
            flex: 1;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .branding-content {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .branding-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 3rem;
        }
        .branding-logo svg {
            background: rgba(255,255,255,0.2);
            border-radius: 14px;
            padding: 8px;
        }
        .branding-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            letter-spacing: 1px;
        }
        .branding-title {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
            line-height: 1.3;
        }
        .branding-desc {
            font-size: 1rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 3rem;
            line-height: 1.5;
        }
        .branding-footer {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.7);
        }
        .branding-dot {
            width: 6px;
            height: 6px;
            background: rgba(255,255,255,0.5);
            border-radius: 50%;
        }
        .auth-form-container {
            flex: 1;
            padding: 2.5rem;
            display: flex;
            align-items: center;
        }
        .auth-form-wrapper {
            width: 100%;
        }
        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .auth-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        .auth-subtitle {
            font-size: 0.95rem;
            color: #64748b;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #334155;
            margin-bottom: 0.5rem;
        }
        .input-icon-wrapper {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: #94a3b8;
            pointer-events: none;
        }
        .form-input.with-icon {
            width: 100%;
            padding: 0.75rem 0.75rem 0.75rem 2.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
        }
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
        }
        .eye-icon {
            width: 18px;
            height: 18px;
            color: #94a3b8;
        }
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.875rem;
            color: #475569;
            cursor: pointer;
        }
        .forgot-link {
            font-size: 0.875rem;
            color: #1B2E4B;
            text-decoration: none;
        }
        .btn-primary {
            background: #1B2E4B;
            color: white;
            border: none;
            padding: 0.75rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        .btn-primary:hover {
            background: #1B2E4B;
        }
        .auth-footer-text {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.875rem;
            color: #64748b;
        }
        .auth-link {
            color: #1B2E4B;
            text-decoration: none;
            font-weight: 600;
        }
        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            padding: 0.75rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 768px) {
            .auth-branding { display: none; }
            .auth-desktop-container { max-width: 450px; }
            .auth-page { padding: 1rem; }
            .auth-form-container { padding: 2rem; }
        }
    </style>
</head>
<body>

<div id="app-wrapper">
    <main id="main-content">
        @yield('content')
    </main>

    @auth
    <nav id="bottom-nav">
        <a href="{{ route('beranda') }}" class="nav-item {{ request()->routeIs('beranda') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('tiket') }}" class="nav-item {{ request()->routeIs('tiket') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M20 12c0-1.1.9-2 2-2V6c0-1.1-.9-2-2-2H4c-1.1 0-1.99.9-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2z"/></svg>
            <span>Tiket</span>
        </a>
        <a href="{{ route('bantuan') }}" class="nav-item {{ request()->routeIs('bantuan') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/></svg>
            <span>Bantuan</span>
        </a>
        <a href="{{ route('profil') }}" class="nav-item {{ request()->routeIs('profil') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z"/></svg>
            <span>Profil</span>
        </a>
        <a href="{{ route('admin') }}" class="nav-item {{ request()->routeIs('admin') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
            <span>Admin</span>
        </a>
    </nav>
    @endauth
</div>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>