<nav x-data="{
    open: false,
    settingsExpanded: {{ request()->routeIs('pos-settings.*', 'payment-methods.*', 'theme.*') ? 'true' : 'false' }}
}" class="lr-sidebar">

    <style>
        [x-cloak] {
            display: none !important;
        }

        .lr-sidebar {
            font-family: 'Figtree', sans-serif;
        }

        /* SIDEBAR */
        .lr-sidebar-panel {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            background: #38251D;
            border-right: 1px solid #594438;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow: hidden;
        }

        /* LOGO */
        .lr-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            padding: 5px 8px 30px;
            border-bottom: 1px solid #594438;
        }

        .lr-brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: #B77B4B;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .lr-brand-name {
            color: #FFFFFF;
            font-size: 20px;
            font-weight: 800;
        }

        .lr-brand-caption {
            color: #C9B8A8;
            font-size: 9px;
            letter-spacing: 2px;
            margin-top: 2px;
        }

        /* MENU */
        .lr-menu-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #C9B8A8;
            padding: 25px 12px 12px;
        }

        .lr-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 5px;
            overscroll-behavior: contain;
        }

        .lr-menu::-webkit-scrollbar {
            width: 5px;
        }

        .lr-menu::-webkit-scrollbar-track {
            background: transparent;
        }

        .lr-menu::-webkit-scrollbar-thumb {
            background: #806454;
            border-radius: 10px;
        }

        .lr-menu::-webkit-scrollbar-thumb:hover {
            background: #B77B4B;
        }

        .lr-menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 11px;
            text-decoration: none;
            color: #E8DCCF;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .lr-menu-link:hover {
            background: #594438;
            color: #FFFFFF;
        }

        .lr-menu-link.active {
            background: #B77B4B;
            color: #FFFFFF;
            font-weight: 700;
        }

        .lr-menu-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* PENGATURAN DAN SUBMENU */
        .lr-settings-button {
            width: 100%;
            border: none;
            background: transparent;
            cursor: pointer;
            text-align: left;
        }

        .lr-settings-arrow {
            width: 15px;
            height: 15px;
            margin-left: auto;
            transition: transform .2s;
        }

        .lr-settings-arrow.rotated {
            transform: rotate(180deg);
        }

        .lr-settings-submenu {
            margin: 2px 0 8px 18px;
            padding-left: 13px;
            border-left: 1px solid #806454;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .lr-submenu-heading {
            color: #B7A397;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 10px 10px 3px;
            text-transform: uppercase;
        }

        .lr-submenu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 11px;
            border-radius: 9px;
            text-decoration: none;
            color: #E8DCCF;
            font-size: 12px;
            transition: .2s;
        }

        .lr-submenu-link:hover {
            background: #594438;
            color: #fff;
        }

        .lr-submenu-link.active {
            background: #B77B4B;
            color: #fff;
            font-weight: 700;
        }

        .lr-submenu-icon {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        /* TOMBOL MOBILE */
        .lr-mobile-header {
            display: none;
        }

        .lr-mobile-overlay {
            display: none;
        }

        @media (max-width: 768px) {
            .lr-sidebar-panel {
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .lr-sidebar-panel.mobile-open {
                transform: translateX(0);
            }

            .lr-mobile-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                height: 65px;
                padding: 0 18px;
                background: white;
                border-bottom: 1px solid #594438;
                position: relative;
                z-index: 900;
            }

            .lr-mobile-toggle {
                border: 1px solid #594438;
                background: #594438;
                color: #FFFFFF;
                border-radius: 9px;
                padding: 8px 11px;
                font-size: 20px;
                cursor: pointer;
            }

            .lr-mobile-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .35);
                z-index: 999;
            }
        }

        @media (min-width: 769px) {
            .lr-sidebar-panel {
                transform: translateX(0) !important;
            }
        }
    </style>

    {{-- HEADER MOBILE --}}
    <div class="lr-mobile-header">

        <a href="{{ route(strcasecmp(auth()->user()->role->name ?? '', 'admin') === 0 ? 'admin.dashboard' : 'kasir.dashboard') }}"
            class="lr-brand"
            style="padding:0;border:0;">

            <div class="lr-brand-icon">
                <svg width="26" height="26" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 8h13v8a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V8z"/>
                    <path d="M17 10h1a3 3 0 1 1 0 6h-2"/>
                    <path d="M8 4c-1 1 1 2 0 3"/>
                    <path d="M12 4c-1 1 1 2 0 3"/>
                </svg>
            </div>

            <div>
                <div class="lr-brand-name">RUANG SEDUH</div>
                <div class="lr-brand-caption">COFFEE • DRINKS • BITES</div>
            </div>

        </a>

        <button type="button"
                class="lr-mobile-toggle"
                @click="open = !open">
            ☰
        </button>

    </div>

    {{-- OVERLAY MOBILE --}}
    <div class="lr-mobile-overlay"
         :class="{ 'show': open }"
         @click="open = false">
    </div>

    {{-- SIDEBAR --}}
    <aside class="lr-sidebar-panel"
           :class="{ 'mobile-open': open }">

        {{-- LOGO --}}
        <a href="{{ route(strcasecmp(auth()->user()->role->name ?? '', 'admin') === 0 ? 'admin.dashboard' : 'kasir.dashboard') }}" class="lr-brand">

            <div class="lr-brand-icon">
                <svg width="26" height="26" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 8h13v8a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V8z"/>
                    <path d="M17 10h1a3 3 0 1 1 0 6h-2"/>
                    <path d="M8 4c-1 1 1 2 0 3"/>
                    <path d="M12 4c-1 1 1 2 0 3"/>
                </svg>
            </div>

            <div>
                <div class="lr-brand-name">RUANG SEDUH</div>
                <div class="lr-brand-caption">COFFEE • DRINKS • BITES</div>
            </div>

        </a>

        {{-- MENU --}}
        <div class="lr-menu-title">
            MENU UTAMA
        </div>

        <div class="lr-menu">

            {{-- DASHBOARD --}}
            <a href="{{ route(strcasecmp(auth()->user()->role->name ?? '', 'admin') === 0 ? 'admin.dashboard' : 'kasir.dashboard') }}"
               class="lr-menu-link {{ request()->routeIs('admin.dashboard', 'kasir.dashboard') ? 'active' : '' }}">

                <svg class="lr-menu-icon" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="3" width="8" height="8" rx="2"/>
                    <rect x="13" y="3" width="8" height="5" rx="2"/>
                    <rect x="13" y="10" width="8" height="11" rx="2"/>
                    <rect x="3" y="13" width="8" height="8" rx="2"/>
                </svg>

                Dashboard
            </a>

            {{-- ADMIN --}}
            @if(strcasecmp(auth()->user()->role->name, 'admin') === 0)

                {{-- PELANGGAN --}}
                <a href="{{ route('customers.index') }}"
                   class="lr-menu-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="9" cy="8" r="4"/>
                        <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                        <path d="M19 8a4 4 0 0 1 0 8"/>
                        <path d="M22 21v-2a7 7 0 0 0-3-5.7"/>
                    </svg>

                    Pelanggan
                </a>

                {{-- PRODUK --}}
                <a href="{{ route('products.index') }}"
                   class="lr-menu-link {{ request()->routeIs('products.*') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 7h18l-2 13H5L3 7z"/>
                        <path d="M8 7a4 4 0 0 1 8 0"/>
                    </svg>

                    Produk
                </a>

                {{-- KATEGORI --}}
                <a href="{{ route('categories.index') }}"
                   class="lr-menu-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="8" height="8" rx="2"/>
                        <rect x="13" y="3" width="8" height="8" rx="2"/>
                        <rect x="3" y="13" width="8" height="8" rx="2"/>
                        <rect x="13" y="13" width="8" height="8" rx="2"/>
                    </svg>

                    Kategori
                </a>

                {{-- PROMOSI --}}
                <a href="{{ route('promotions.index') }}"
                   class="lr-menu-link {{ request()->routeIs('promotions.*') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20 12l-8 8-9-9V3h8l9 9z"/>
                        <circle cx="7.5" cy="7.5" r="1"/>
                        <path d="M12 8l4 4m-4 0 4-4"/>
                    </svg>

                    Promosi & Diskon
                </a>

                {{-- PENGELUARAN --}}
                <a href="{{ route('expenses.index') }}"
                   class="lr-menu-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="M3 10h18M7 15h4"/>
                    </svg>

                    Pengeluaran
                </a>

                {{-- LAPORAN --}}
                <a href="{{ route('reports.index') }}"
                   class="lr-menu-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 19V5M4 19h17"/>
                        <path d="M8 15l4-4 3 2 5-7"/>
                    </svg>

                    Laporan
                </a>

                {{-- RIWAYAT AKTIVITAS --}}
                <a href="{{ route('activity-logs.index') }}"
                   class="lr-menu-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                        <path d="M5 5 3 3"/>
                    </svg>

                    Riwayat Aktivitas
                </a>

                {{-- PENGATURAN --}}
                <button type="button"
                        class="lr-menu-link lr-settings-button
                        {{ request()->routeIs('pos-settings.*', 'payment-methods.*', 'theme.*') ? 'active' : '' }}"
                        @click="settingsExpanded = !settingsExpanded"
                        :aria-expanded="settingsExpanded.toString()">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-1.7 1.7-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5v.2h-2.4v-.2a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1L8 17l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H6.7v-2.4h.2a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9L8 8.6l1.7-1.7.1.1a1.7 1.7 0 0 0 1.9.3 1.7 1.7 0 0 0 1-1.5v-.2h2.4v.2a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1 1.7 1.7-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.5 1h.2V14h-.2a1.7 1.7 0 0 0-1.5 1z"/>
                    </svg>

                    Pengaturan

                    <svg class="lr-settings-arrow"
                         :class="{ 'rotated': settingsExpanded }"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div class="lr-settings-submenu"
                     x-show="settingsExpanded"
                     x-transition
                     x-cloak>

                    {{-- BISNIS --}}
                    <div class="lr-submenu-heading">Bisnis</div>

                    <a href="{{ route('pos-settings.identity') }}"
                       class="lr-submenu-link {{ request()->routeIs('pos-settings.identity*') ? 'active' : '' }}">

                        <svg class="lr-submenu-icon" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 21h18M5 21V8l7-5 7 5v13"/>
                            <path d="M9 21v-7h6v7M9 9h.01M15 9h.01"/>
                        </svg>

                        Identitas Toko
                    </a>

                    {{-- OPERASIONAL --}}
                    <div class="lr-submenu-heading">Operasional</div>

                    <a href="{{ route('payment-methods.index') }}"
                       class="lr-submenu-link {{ request()->routeIs('payment-methods.*') ? 'active' : '' }}">

                        <svg class="lr-submenu-icon" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <path d="M2 10h20M6 15h4"/>
                        </svg>

                        Metode Pembayaran
                    </a>

                    <a href="{{ route('pos-settings.index') }}"
                       class="lr-submenu-link {{ request()->routeIs('pos-settings.index', 'pos-settings.update') ? 'active' : '' }}">

                        <svg class="lr-submenu-icon" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 2v20M17 5H9a3 3 0 0 0 0 6h6a3 3 0 0 1 0 6H6"/>
                        </svg>

                        Pajak & Biaya Tambahan
                    </a>

                    {{-- SISTEM --}}
                    <div class="lr-submenu-heading">Sistem</div>

                    <a href="{{ route('theme.index') }}"
                       class="lr-submenu-link {{ request()->routeIs('theme.*') ? 'active' : '' }}">

                        <svg class="lr-submenu-icon" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
                        </svg>

                        Tampilan
                    </a>

                </div>

            @endif

            {{-- KASIR --}}
            @if(strcasecmp(auth()->user()->role->name, 'kasir') === 0)

                {{-- TRANSAKSI --}}
                <a href="{{ route('transactions.index') }}"
                   class="lr-menu-link {{ request()->routeIs('transactions.index') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="7" width="18" height="14" rx="2"/>
                        <path d="M7 7V4h10v3M7 12h10M8 16h2m4 0h2"/>
                    </svg>

                    Transaksi
                </a>

                {{-- RIWAYAT TRANSAKSI --}}
                <a href="{{ route('transactions.history') }}"
                   class="lr-menu-link {{ request()->routeIs('transactions.history', 'transactions.show') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>

                    Riwayat Transaksi
                </a>

                {{-- LAPORAN --}}
                <a href="{{ route('reports.index') }}"
                   class="lr-menu-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 19V5M4 19h17"/>
                        <path d="M8 15l4-4 3 2 5-7"/>
                    </svg>

                    Laporan
                </a>

                {{-- TAMPILAN --}}
                <a href="{{ route('theme.index') }}"
                   class="lr-menu-link {{ request()->routeIs('theme.*') ? 'active' : '' }}">

                    <svg class="lr-menu-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2"/>
                    </svg>

                    Tampilan
                </a>

            @endif

        </div>

    </aside>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.querySelector('.lr-sidebar');

            if (!sidebar) return;

            sidebar.querySelectorAll('a.lr-menu-link, a.lr-submenu-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 768) {
                        const alpineData = Alpine.$data(sidebar);

                        if (alpineData) {
                            alpineData.open = false;
                        }
                    }
                });
            });
        });
    </script>

</nav>