<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>RUANG SEDUH - Login</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #faf6ef;
            color: #3b2921;
        }

       .login-page {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
            justify-content: stretch;
            padding: 0;
        }

        .login-container {
            width: 100%;
            max-width: none;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 45% 55%;
            background: white;
            border-radius: 0;
            overflow: hidden;
            box-shadow: none;
        }

        /* BAGIAN KIRI */

        .login-brand {
            background: linear-gradient(145deg, #38251D, #684332);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .logo-icon {
            width: 55px;
            height: 55px;
            background: white;
            color: #38251D;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-name {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-subtitle {
            font-size: 11px;
            letter-spacing: 3px;
            opacity: 0.85;
        }

        .brand-content {
            position: relative;
            z-index: 2;
        }

        .brand-content h1 {
            font-size: 34px;
            line-height: 1.4;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .brand-content p {
            font-size: 14px;
            line-height: 1.9;
            color: #ffebe1;
        }

        .brand-features {
            margin-top: 35px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 17px;
            font-size: 13px;
        }

        .feature-check {
            width: 28px;
            height: 28px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-footer {
            font-size: 11px;
            color: #ffded0;
            margin-top: 35px;
        }

        /* BAGIAN KANAN */

        .login-form {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading {
            margin-bottom: 35px;
        }

        .login-heading h2 {
            font-size: 27px;
            font-weight: 700;
            color: #38251c;
            margin-bottom: 8px;
        }

        .login-heading p {
            font-size: 13px;
            color: #94877f;
        }

        .login-form label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #594337;
            margin-bottom: 8px;
        }

        .login-form input:not([type="checkbox"]) {
            width: 100%;
            height: 48px;
            padding: 0 15px;
            border: 1px solid #e5d9d0;
            border-radius: 10px;
            background: #fffdfb;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .login-form input:focus {
            border-color: #B77B4B;
            box-shadow: 0 0 0 3px rgba(198,91,53,0.1);
        }

        .login-form input[type="checkbox"] {
            accent-color: #bd532e;
        }

        .login-form button {
            background: #b84e2b;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 13px 25px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-form button:hover {
            background: #963c20;
        }

        .login-form a {
            color: #b84e2b;
            font-size: 12px;
        }

        .login-form a:hover {
            text-decoration: underline;
        }

        .login-form .mt-4 {
            margin-top: 15px;
        }

        .login-form .mt-2 {
            margin-top: -12px;
            margin-bottom: 15px;
            font-size: 12px;
            color: #dc2626;
        }

        .login-form .block {
            display: block;
        }

        .login-form .inline-flex {
            display: inline-flex;
            align-items: center;
        }

        .login-form .items-center {
            align-items: center;
        }

        .login-form .justify-end {
            justify-content: flex-end;
        }

        .login-form .ms-2 {
            margin-left: 7px;
        }

        .login-form .ms-3 {
            margin-left: 12px;
        }

        .login-form .underline {
            text-decoration: underline;
        }

        .login-form .text-sm {
            font-size: 12px;
        }

        .login-form .text-gray-600 {
            color: #81746d;
        }

        .login-form .mb-4 {
            margin-bottom: 18px;
        }

        .login-form .flex {
            display: flex;
        }

        .login-form .mt-1 {
            margin-top: 6px;
        }

        .login-form .w-full {
            width: 100%;
        }

        .login-form .rounded-md {
            border-radius: 8px;
        }

        .login-form .shadow-sm {
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .login-form .focus\:outline-none:focus {
            outline: none;
        }

        .login-form .focus\:ring-2:focus {
            outline: 2px solid #B77B4B;
        }

        @media (max-width: 768px) {
            .login-page {
                padding: 0;
            }

            .login-container {
                grid-template-columns: 1fr;
                min-height: 100vh;
            }
            .login-brand {
                padding: 35px 30px;
            }

            .brand-content h1 {
                font-size: 25px;
            }

            .login-form {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    <div class="login-container">

        {{-- BAGIAN IDENTITAS RESTORAN --}}
        <div class="login-brand">

            <div class="brand-logo">

                <div class="logo-icon">

                    {{-- LOGO COFFEE SHOP --}}
                <svg width="34" height="34" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M4 8h13v8a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V8z"></path>
                    <path d="M17 10h1a3 3 0 1 1 0 6h-2"></path>
                    <path d="M8 4c-1 1 1 2 0 3"></path>
                    <path d="M12 4c-1 1 1 2 0 3"></path>

                </svg>

                </div>

                <div>
                    <div class="brand-name">RUANG SEDUH</div>
                    <div class="brand-subtitle">COFFEE • DRINKS • BITES</div>
                </div>

            </div>

            <div class="brand-content">

                <h1>
                    Temukan Ruang untuk Menikmati Kopi!
                </h1>

                <p>
                    Selamat datang di RUANG SEDUH. Kelola produk, stok, transaksi, dan laporan coffee shop dengan lebih mudah melalui satu sistem.
                </p>

                <div class="brand-features">

                    <div class="feature-item">
                        <span class="feature-check">✓</span>
                        Manajemen menu kopi, minuman, dan makanan
                    </div>

                    <div class="feature-item">
                        <span class="feature-check">✓</span>
                        Transaksi kasir yang cepat dan praktis
                    </div>

                    <div class="feature-item">
                        <span class="feature-check">✓</span>
                        Laporan penjualan dan riwayat transaksi
                    </div>

                </div>

            </div>

            <div class="brand-footer">
                © {{ date('Y') }} RUANG SEDUH. All rights reserved.
            </div>

        </div>


        {{-- BAGIAN LOGIN --}}
        <div class="login-form">

            <div class="login-heading">

                <h2>Masuk ke RUANG SEDUH</h2>

                <p>
                    Silakan masuk untuk mengakses sistem kasir RUANG SEDUH.
                </p>

            </div>

            {{ $slot }}

        </div>

    </div>

</div>

</body>
</html>