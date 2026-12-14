<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'RUANG SEDUH') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ==========================
           UKURAN GLOBAL APLIKASI
        ========================== */

        body {
            zoom: 0.75;
            background: #F7F1E8;
        }

        .min-h-screen {
            margin-left: 255px;
        }

        @media (max-width: 768px) {
            .min-h-screen {
                margin-left: 0;
            }
        }

        /* ==========================
           HEADER ATAS
        ========================== */

        .app-topbar {
            height: 76px;
            padding: 0 35px;
            background: #FFFFFF;
            border-bottom: 1px solid #E8DCCF;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            position: relative;
            z-index: 1000;
        }

        .app-profile {
            position: relative;
        }

        .app-profile-button {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            border: 1px solid transparent;
            border-radius: 12px;
            background: transparent;
            cursor: pointer;
            transition: .2s;
        }

        .app-profile-button:hover {
            background: #F7F1E8;
            border-color: #E8DCCF;
        }

        .app-profile-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 50%;
            background: #684332;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            font-weight: 700;
            overflow: hidden;
        }

        .app-profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .app-profile-info {
            text-align: left;
        }

        .app-profile-name {
            font-size: 14px;
            font-weight: 700;
            color: #352820;
        }

        .app-profile-role {
            font-size: 11px;
            color: #849078;
            margin-top: 3px;
        }

        .app-profile-arrow {
            color: #684332;
            font-size: 12px;
            margin-left: 5px;
        }

        /* DROPDOWN */

        .app-profile-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            width: 230px;
            background: #FFFFFF;
            border: 1px solid #E8DCCF;
            border-radius: 13px;
            box-shadow: 0 10px 30px rgba(53, 40, 32, .15);
            padding: 8px;
            z-index: 10001;
        }

        .app-profile-dropdown.show {
            display: block;
            animation: profileDropdown .18s ease;
        }

        @keyframes profileDropdown {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .app-dropdown-user {
            padding: 12px;
            border-bottom: 1px solid #E8DCCF;
            margin-bottom: 7px;
        }

        .app-dropdown-user-name {
            font-size: 13px;
            font-weight: 700;
            color: #352820;
        }

        .app-dropdown-user-role {
            font-size: 11px;
            color: #849078;
            margin-top: 4px;
        }

        .app-dropdown-link {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: #352820;
            font-size: 13px;
            font-weight: 500;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
            transition: .2s;
        }

        .app-dropdown-link:hover {
            background: #F7F1E8;
            color: #684332;
        }

        .app-dropdown-link.logout {
            color: #B91C1C;
        }

        .app-dropdown-link.logout:hover {
            background: #FEF2F2;
            color: #991B1B;
        }

        .app-dropdown-icon {
            width: 19px;
            text-align: center;
            font-size: 15px;
        }

        /* DARK MODE HEADER */

        body[data-theme="dark"] .app-topbar {
            background: #29211D;
            border-color: #4B3A30;
        }

        body[data-theme="dark"] .app-profile-button:hover {
            background: #3A2D25;
            border-color: #684332;
        }

        body[data-theme="dark"] .app-profile-name,
        body[data-theme="dark"] .app-profile-arrow {
            color: #F5EDE6;
        }

        body[data-theme="dark"] .app-profile-dropdown {
            background: #29211D;
            border-color: #4B3A30;
        }

        body[data-theme="dark"] .app-dropdown-user {
            border-color: #4B3A30;
        }

        body[data-theme="dark"] .app-dropdown-user-name {
            color: #F5EDE6;
        }

        body[data-theme="dark"] .app-dropdown-link {
            color: #F5EDE6;
        }

        body[data-theme="dark"] .app-dropdown-link:hover {
            background: #3A2D25;
            color: #D6A16E;
        }

        body[data-theme="dark"] .app-dropdown-link.logout {
            color: #FCA5A5;
        }

        body[data-theme="dark"] .app-dropdown-link.logout:hover {
            background: #451F1F;
        }

        @media (max-width: 768px) {
            .app-topbar {
                height: 65px;
                padding: 0 15px;
            }

            .app-profile-info {
                display: none;
            }

            .app-profile-button {
                gap: 5px;
                padding: 5px;
            }

            .app-profile-dropdown {
                right: 0;
            }
        }

        /* ==========================
           NOTIFIKASI
        ========================== */

        .flash-container {
            position: fixed;
            top: 90px;
            right: 25px;
            z-index: 99999;
            width: min(380px, calc(100% - 30px));
        }

        .flash-message {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 17px;
            border-radius: 12px;
            background: white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .12);
            border: 1px solid #e5e7eb;
            animation: slideIn .3s ease;
            transition: opacity .3s, transform .3s;
        }

        .flash-success {
            border-left: 4px solid #16a34a;
        }

        .flash-error {
            border-left: 4px solid #dc2626;
        }

        .flash-icon {
            width: 34px;
            height: 34px;
            min-width: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            font-weight: 800;
        }

        .flash-success .flash-icon {
            background: #dcfce7;
            color: #15803d;
        }

        .flash-error .flash-icon {
            background: #fee2e2;
            color: #b91c1c;
        }

        .flash-content {
            flex: 1;
        }

        .flash-title {
            font-size: 13px;
            font-weight: 700;
            color: #1f2937;
        }

        .flash-text {
            font-size: 12px;
            color: #64748b;
            margin-top: 3px;
        }

        .flash-close {
            border: none;
            background: transparent;
            color: #94a3b8;
            font-size: 18px;
            cursor: pointer;
        }

        .flash-close:hover {
            color: #1f2937;
        }

        .flash-hide {
            opacity: 0;
            transform: translateX(20px);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (max-width: 500px) {
            .flash-container {
                right: 15px;
                top: 85px;
            }
        }
    </style>

    <style>
        /* ==========================
           DARK MODE GLOBAL
        ========================== */

        body[data-theme="dark"] {
            background: #1C1917 !important;
            color: #F5EDE6 !important;
            color-scheme: dark;
        }

        body[data-theme="dark"] .min-h-screen {
            background: #1C1917 !important;
            color: #F5EDE6 !important;
        }

        body[data-theme="dark"] main {
            background: #1C1917 !important;
            color: #F5EDE6 !important;
        }

        body[data-theme="dark"] main .bg-white,
        body[data-theme="dark"] main .bg-gray-50,
        body[data-theme="dark"] main .bg-gray-100 {
            background-color: #1F2937 !important;
            color: #E5E7EB !important;
        }

        body[data-theme="dark"] main input,
        body[data-theme="dark"] main select,
        body[data-theme="dark"] main textarea {
            background-color: #374151 !important;
            color: #F9FAFB !important;
            border-color: #4B5563 !important;
        }

        body[data-theme="dark"] main table th,
        body[data-theme="dark"] main table td {
            border-color: #374151 !important;
        }

        body[data-theme="dark"] main hr {
            border-color: #374151 !important;
        }

        body[data-theme="dark"] main > div {
            background-color: #1C1917 !important;
            color: #F5EDE6 !important;
        }

        body[data-theme="dark"] main > div .bg-white,
        body[data-theme="dark"] main > div [style*="background: white"],
        body[data-theme="dark"] main > div [style*="background:#fff"] {
            background-color: #1F2937 !important;
            color: #E5E7EB !important;
        }

        /* ==========================
           DARK COFFEE - DASHBOARD
        ========================== */

        body[data-theme="dark"] .dashboard-page {
            background: #1C1917 !important;
            color: #F5EDE6 !important;
        }

        body[data-theme="dark"] .dashboard-title,
        body[data-theme="dark"] .section-title,
        body[data-theme="dark"] .card-value,
        body[data-theme="dark"] .product-name,
        body[data-theme="dark"] .empty-title {
            color: #F5EDE6 !important;
        }

        body[data-theme="dark"] .dashboard-subtitle,
        body[data-theme="dark"] .card-label,
        body[data-theme="dark"] .card-description,
        body[data-theme="dark"] .section-subtitle,
        body[data-theme="dark"] .chart-empty,
        body[data-theme="dark"] .empty-description {
            color: #C2ADA0 !important;
        }

        body[data-theme="dark"] .dashboard-date,
        body[data-theme="dark"] .dashboard-card,
        body[data-theme="dark"] .dashboard-chart,
        body[data-theme="dark"] .dashboard-section {
            background: #29211D !important;
            color: #F5EDE6 !important;
            border-color: #4B3A30 !important;
        }

        body[data-theme="dark"] .product-card,
        body[data-theme="dark"] .empty-product {
            background: #342922 !important;
            color: #F5EDE6 !important;
            border-color: #4B3A30 !important;
        }

        body[data-theme="dark"] .card-decoration {
            background: #3A2D25 !important;
        }

        body[data-theme="dark"] .card-icon,
        body[data-theme="dark"] .product-icon,
        body[data-theme="dark"] .section-badge,
        body[data-theme="dark"] .product-qty {
            background: #49352A !important;
            color: #D6A16E !important;
            border-color: #684332 !important;
        }

        body[data-theme="dark"] .dashboard-card,
        body[data-theme="dark"] .dashboard-chart,
        body[data-theme="dark"] .dashboard-section {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.18) !important;
        }
    </style>
</head>

<body class="font-sans antialiased"
      data-theme="{{ auth()->user()?->theme ?? 'light' }}">

    <div class="min-h-screen" style="background: #F7F1E8;">

        @include('layouts.navigation')

        <!-- HEADER ATAS -->
        @auth
            <header class="app-topbar">

                <div class="app-profile">

                    <button type="button"
                            class="app-profile-button"
                            id="profileDropdownButton"
                            aria-expanded="false"
                            aria-controls="profileDropdown">

                        <div class="app-profile-avatar">
                            @if (auth()->user()->profile_photo_path)
                                <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                                     alt="Foto profil">
                            @else
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </div>

                        <div class="app-profile-info">
                            <div class="app-profile-name">
                                {{ auth()->user()->name }}
                            </div>

                            <div class="app-profile-role">
                                {{ auth()->user()->role?->name ?? 'Pengguna' }}
                            </div>
                        </div>

                        <span class="app-profile-arrow">▼</span>
                    </button>

                    <!-- DROPDOWN PROFIL -->
                    <div class="app-profile-dropdown" id="profileDropdown">

                        <div class="app-dropdown-user">
                            <div class="app-dropdown-user-name">
                                {{ auth()->user()->name }}
                            </div>

                            <div class="app-dropdown-user-role">
                                {{ auth()->user()->role?->name ?? 'Pengguna' }}
                            </div>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                           class="app-dropdown-link">
                            <span class="app-dropdown-icon">⚙</span>
                            Pengaturan Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="app-dropdown-link logout">
                                <span class="app-dropdown-icon">↪</span>
                                Keluar dari Aplikasi
                            </button>
                        </form>

                    </div>
                </div>

            </header>
        @endauth

        <!-- NOTIFIKASI -->
        <div class="flash-container">

            @if (session('success'))

                <div class="flash-message flash-success" role="alert">
                    <div class="flash-icon">✓</div>

                    <div class="flash-content">
                        <div class="flash-title">Berhasil!</div>
                        <div class="flash-text">{{ session('success') }}</div>
                    </div>

                    <button type="button"
                            class="flash-close"
                            onclick="this.parentElement.remove()">
                        &times;
                    </button>
                </div>

            @elseif (session('error'))

                <div class="flash-message flash-error" role="alert">
                    <div class="flash-icon">!</div>

                    <div class="flash-content">
                        <div class="flash-title">Terjadi Kesalahan</div>
                        <div class="flash-text">{{ session('error') }}</div>
                    </div>

                    <button type="button"
                            class="flash-close"
                            onclick="this.parentElement.remove()">
                        &times;
                    </button>
                </div>

            @elseif ($errors->any())

                <div class="flash-message flash-error" role="alert">
                    <div class="flash-icon">!</div>

                    <div class="flash-content">
                        <div class="flash-title">Periksa Kembali!</div>
                        <div class="flash-text">{{ $errors->first() }}</div>
                    </div>

                    <button type="button"
                            class="flash-close"
                            onclick="this.parentElement.remove()">
                        &times;
                    </button>
                </div>

            @endif

        </div>

        <!-- PAGE HEADING -->
        @isset($header)

            <header class="bg-white shadow">

                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>

            </header>

        @endisset

        <!-- PAGE CONTENT -->
        <main>
            @yield('content')
        </main>

    </div>

    <!-- SWEETALERT2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- DROPDOWN PROFIL -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById('profileDropdownButton');
            const dropdown = document.getElementById('profileDropdown');

            if (button && dropdown) {
                button.addEventListener('click', function (event) {
                    event.stopPropagation();

                    const isOpen = dropdown.classList.toggle('show');
                    button.setAttribute('aria-expanded', isOpen);
                });

                document.addEventListener('click', function (event) {
                    if (!dropdown.contains(event.target) && !button.contains(event.target)) {
                        dropdown.classList.remove('show');
                        button.setAttribute('aria-expanded', 'false');
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        dropdown.classList.remove('show');
                        button.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            // AUTO HIDE NOTIFICATION
            const notifications = document.querySelectorAll('.flash-message');

            notifications.forEach(function (notification) {
                setTimeout(function () {
                    notification.classList.add('flash-hide');

                    setTimeout(function () {
                        notification.remove();
                    }, 300);

                }, 4000);
            });
        });
    </script>

    @stack('scripts')

</body>
</html>