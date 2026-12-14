@extends('layouts.app')

@section('content')

<style>
    /* =====================================
       RUANG SEDUH - PROFILE PAGE
    ===================================== */

    .profile-page {
        min-height: calc(100vh - 70px);
        padding: 30px;
        background: #F7F1E8;
        color: #352820;
        font-family: 'Poppins', sans-serif;
    }

    .profile-container {
        max-width: 1250px;
        margin: auto;
    }

    /* HEADER */

    .profile-heading {
        margin-bottom: 22px;
        background: transparent;
        border: none;
        padding: 0;
        box-shadow: none;
    }

    .profile-title {
        font-size: 26px;
        font-weight: 800;
        color: #38251D;
        margin: 0;
    }

    .profile-subtitle {
        color: #8B776B;
        font-size: 13px;
        margin-top: 5px;
    }

    /* CARD */

    .profile-card,
    .form-card {
        background: #FFFFFF;
        border: 1px solid #E8DCCF;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(56,37,29,.06);
    }

    /* PROFILE CARD */

    .profile-card {
        display: flex;
        align-items: center;
        gap: 25px;
        padding: 25px 30px;
        margin-bottom: 20px;
    }

    .profile-avatar {
        width: 105px;
        height: 105px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #F1E2D3;
        border: 4px solid #E8DCCF;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #684332;
        font-size: 38px;
        font-weight: 800;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .camera-button {
        position: absolute;
        right: -3px;
        bottom: 0;
        width: 32px;
        height: 32px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #B77B4B;
        color: white;
        border: 3px solid white;
        border-radius: 50%;
        cursor: pointer;
    }

    .camera-button svg {
        width: 15px;
        height: 15px;
    }

    .profile-details {
        flex: 1;
        min-width: 0;
    }

    .profile-name {
        font-size: 22px;
        font-weight: 800;
        color: #38251D;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .profile-email {
        font-size: 13px;
        color: #8B776B;
        margin-bottom: 12px;
        overflow-wrap: anywhere;
    }

    .profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .profile-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 13px;
        border-radius: 20px;
        background: #F7F1E8;
        border: 1px solid #E8DCCF;
        color: #684332;
        font-size: 11px;
        font-weight: 700;
    }

    .profile-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 9px;
    }

    .photo-info {
        font-size: 10px;
        color: #9B8A7E;
        margin-top: 9px;
    }

    .photo-error {
        font-size: 12px;
        color: #DC2626;
        margin-top: 8px;
    }

    .delete-photo-form {
        margin: 0;
    }

    .delete-photo-button {
        border: 1px solid #E7B8B3;
        background: #FFF5F4;
        color: #B84038;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .delete-photo-button:hover {
        background: #FDE8E6;
    }

    /* FORM */

    .profile-forms {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        align-items: start;
    }

    .form-card {
        padding: 24px;
        min-width: 0;
    }

    .form-card h3 {
        font-size: 16px;
        font-weight: 800;
        color: #38251D;
        margin: 0 0 20px;
        padding-bottom: 13px;
        border-bottom: 1px solid #E8DCCF;
    }

    .profile-page .form-card section {
        color: #352820;
    }

    .profile-page .form-card section header {
        margin-bottom: 18px;
    }

    .profile-page .form-card section header h2 {
        color: #684332;
        font-size: 13px !important;
        font-weight: 700 !important;
    }

    .profile-page .form-card section header p {
        color: #8B776B;
        font-size: 11px !important;
        line-height: 1.6;
    }

    .profile-page .form-card label {
        display: block;
        color: #684332;
        font-size: 12px !important;
        font-weight: 700 !important;
        margin-bottom: 6px;
    }

    .profile-page .form-card input:not([type="checkbox"]),
    .profile-page .form-card select {
        width: 100%;
        min-height: 42px;
        padding: 9px 12px;
        background: #FBF8F4;
        color: #352820;
        border: 1px solid #D8C7B8;
        border-radius: 8px;
        font-size: 12px;
        box-shadow: none;
    }

    .profile-page .form-card input:focus {
        border-color: #B77B4B;
        outline: none;
        box-shadow: 0 0 0 3px rgba(183,123,75,.13);
    }

    .profile-page .form-card .mt-6 {
        margin-top: 18px;
    }

    .profile-page .form-card .space-y-6 > :not([hidden]) ~ :not([hidden]) {
        margin-top: 17px;
    }

    .profile-page .form-card button[type="submit"],
    .profile-page .form-card button.inline-flex {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 9px 22px;
        background: #B77B4B !important;
        color: #FFFFFF !important;
        border: none !important;
        border-radius: 8px !important;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .profile-page .form-card button[type="submit"]:hover,
    .profile-page .form-card button.inline-flex:hover {
        background: #684332 !important;
    }

    .profile-page .form-card .text-sm.text-red-600,
    .profile-page .form-card .text-sm.text-red-500 {
        color: #DC2626 !important;
        font-size: 11px;
    }

    .profile-page .form-card .text-sm.text-green-600 {
        color: #15803D !important;
    }

    /* =====================================
       DARK MODE
    ===================================== */

    body[data-theme="dark"] .profile-page {
        background: #1C1917 !important;
        color: #F5EDE6 !important;
    }

    /* Judul tanpa kartu tambahan */

    body[data-theme="dark"] .profile-page .profile-heading {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }

    body[data-theme="dark"] .profile-page .profile-title {
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .profile-page .profile-subtitle {
        color: #B7A397 !important;
    }

    /* Kartu profil dan form */

    body[data-theme="dark"] .profile-page .profile-card,
    body[data-theme="dark"] .profile-page .form-card {
        background: #29211D !important;
        border: 1px solid #594438 !important;
        box-shadow: 0 4px 15px rgba(0,0,0,.15) !important;
    }

    body[data-theme="dark"] .profile-page .profile-name,
    body[data-theme="dark"] .profile-page .form-card h3 {
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .profile-page .profile-email,
    body[data-theme="dark"] .profile-page .photo-info {
        color: #B7A397 !important;
    }

    body[data-theme="dark"] .profile-page .profile-avatar {
        background: #382820 !important;
        border-color: #594438 !important;
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .profile-page .camera-button {
        border-color: #29211D !important;
    }

    body[data-theme="dark"] .profile-page .profile-badge {
        background: #382820 !important;
        border-color: #594438 !important;
        color: #E5C8AF !important;
    }

    /* Form dark mode */

    body[data-theme="dark"] .profile-page .form-card section {
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .profile-page .form-card section header h2 {
        color: #E5C8AF !important;
    }

    body[data-theme="dark"] .profile-page .form-card section header p {
        color: #B7A397 !important;
    }

    body[data-theme="dark"] .profile-page .form-card label {
        color: #D6C2B3 !important;
    }

    body[data-theme="dark"] .profile-page .form-card input:not([type="checkbox"]),
    body[data-theme="dark"] .profile-page .form-card select {
        background: #382820 !important;
        color: #F5EDE6 !important;
        border-color: #594438 !important;
    }

    body[data-theme="dark"] .profile-page .form-card input::placeholder {
        color: #A99587 !important;
    }

    body[data-theme="dark"] .profile-page .form-card input:focus {
        border-color: #B77B4B !important;
        box-shadow: 0 0 0 3px rgba(183,123,75,.18) !important;
    }

    body[data-theme="dark"] .profile-page .form-card h3 {
        border-bottom-color: #594438 !important;
    }

    body[data-theme="dark"] .profile-page .form-card .text-sm.text-green-600 {
        color: #86D6A0 !important;
    }

    body[data-theme="dark"] .profile-page .form-card .text-gray-600,
    body[data-theme="dark"] .profile-page .form-card .text-gray-800 {
        color: #D6C2B3 !important;
    }

    body[data-theme="dark"] .profile-page .delete-photo-button {
        background: #382820 !important;
        border-color: #80504B !important;
        color: #FCA5A5 !important;
    }

    /* RESPONSIVE */

    @media(max-width: 900px) {
        .profile-page {
            padding: 22px 18px;
        }

        .profile-forms {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 600px) {
        .profile-page {
            padding: 18px 12px;
        }

        .profile-card {
            flex-direction: column;
            align-items: flex-start;
            padding: 22px;
            gap: 15px;
        }

        .profile-actions {
            align-items: flex-start;
        }

        .profile-title {
            font-size: 22px;
        }

        .profile-name {
            font-size: 19px;
        }

        .form-card {
            padding: 18px;
        }
    }
</style>

<div class="profile-page">
    <div class="profile-container">

        {{-- HEADER --}}

        <div class="profile-heading">
            <h1 class="profile-title">Profil Saya</h1>

            <p class="profile-subtitle">
                Kelola informasi akun dan keamanan akun RUANG SEDUH.
            </p>
        </div>

        {{-- KARTU PROFIL --}}

        <div class="profile-card">

            <form
                action="{{ route('profile.photo.update') }}"
                method="POST"
                enctype="multipart/form-data"
                id="profilePhotoForm"
            >
                @csrf

                <div class="profile-avatar">

                    @if ($user->profile_photo_path)
                        <img
                            src="{{ asset('storage/' . $user->profile_photo_path) }}"
                            alt="Foto Profil"
                        >
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif

                    <label
                        for="profile_photo"
                        class="camera-button"
                        title="Ganti foto profil"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M14 4h-4l-2 3H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-4z"/>
                            <circle cx="12" cy="13" r="3"/>
                        </svg>
                    </label>

                    <input
                        type="file"
                        name="profile_photo"
                        id="profile_photo"
                        accept=".jpg,.jpeg,.png,.webp"
                        hidden
                        onchange="document.getElementById('profilePhotoForm').submit()"
                    >
                </div>

                @error('profile_photo')
                    <div class="photo-error">{{ $message }}</div>
                @enderror
            </form>

            <div class="profile-details">

                <div class="profile-name">
                    {{ $user->name }}
                </div>

                <div class="profile-email">
                    {{ $user->email }}
                </div>

                <div class="profile-meta">
                    <span class="profile-badge">
                        {{ $user->role->name ?? 'Pengguna' }}
                    </span>

                    <span class="profile-badge">
                        Bergabung:
                        {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                    </span>
                </div>

                <div class="photo-info">
                    Klik ikon kamera untuk mengganti foto.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </div>

            </div>

            @if ($user->profile_photo_path)
                <div class="profile-actions">

                    <form
                        action="{{ route('profile.photo.delete') }}"
                        method="POST"
                        class="delete-photo-form"
                        onsubmit="return confirm('Yakin ingin menghapus foto profil?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="delete-photo-button"
                        >
                            Hapus Foto
                        </button>
                    </form>

                </div>
            @endif

        </div>

        {{-- FORM PROFIL DAN PASSWORD --}}

        <div class="profile-forms">

            <div class="form-card">
                <h3>Edit Informasi Profil</h3>

                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="form-card">
                <h3>Ubah Password</h3>

                @include('profile.partials.update-password-form')
            </div>

        </div>

    </div>
</div>

@endsection