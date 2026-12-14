@extends('layouts.app')

@section('content')

<style>
    .theme-page {
        min-height: calc(100vh - 70px);
        background: #faf6f1;
        padding: 35px 45px;
    }

    .theme-container {
        max-width: 1100px;
        margin: auto;
    }

    .theme-title {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        color: #6b3828;
    }

    .theme-subtitle {
        margin: 8px 0 28px;
        color: #92796d;
        font-size: 15px;
    }

    .theme-card {
        background: #fff;
        border: 1px solid #eee4dc;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 5px 18px rgba(92, 54, 35, .05);
    }

    .theme-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .theme-option {
        display: block;
        cursor: pointer;
        border: 2px solid #eee4dc;
        border-radius: 13px;
        padding: 15px;
        transition: .2s;
    }

    .theme-option:has(input:checked) {
        border-color: #8b5034;
        background: #faf6f1;
    }

    .theme-option input {
        accent-color: #8b5034;
        margin-right: 7px;
    }

    .theme-preview {
        height: 145px;
        border-radius: 9px;
        margin-top: 13px;
        padding: 15px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .light-preview {
        background: #f7f1e8;
        border: 1px solid #e5d8cd;
    }

    .dark-preview {
        background: #1f2937;
        border: 1px solid #374151;
    }

    .preview-header {
        height: 20px;
        width: 65%;
        border-radius: 5px;
    }

    .light-preview .preview-header {
        background: #684332;
    }

    .dark-preview .preview-header {
        background: #9ca3af;
    }

    .preview-content {
        height: 65px;
        border-radius: 6px;
    }

    .light-preview .preview-content {
        background: #fff;
        border: 1px solid #e5d8cd;
    }

    .dark-preview .preview-content {
        background: #374151;
    }

    .preview-button {
        height: 20px;
        width: 35%;
        border-radius: 5px;
    }

    .light-preview .preview-button {
        background: #8b5034;
    }

    .dark-preview .preview-button {
        background: #b77b4b;
    }

    .theme-label {
        color: #594438;
        font-size: 15px;
        font-weight: 700;
    }

    .theme-description {
        margin-top: 5px;
        color: #92796d;
        font-size: 13px;
    }

    .theme-footer {
        display: flex;
        justify-content: flex-end;
    }

    .btn-theme-save {
        min-height: 46px;
        padding: 0 25px;
        border: none;
        border-radius: 9px;
        background: #8b5034;
        color: white;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-theme-save:hover {
        background: #684332;
    }

    @media(max-width: 768px) {
        .theme-page {
            padding: 25px 15px;
        }

        .theme-options {
            grid-template-columns: 1fr;
        }

        .theme-footer button {
            width: 100%;
        }
    }

    /* ==============================
    DARK COFFEE - PENGATURAN TAMPILAN
    ============================== */

    body[data-theme="dark"] .theme-page {
        background: #1C1917 !important;
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .theme-title {
        color: #E8C6A5 !important;
    }

    body[data-theme="dark"] .theme-subtitle {
        color: #C2ADA0 !important;
    }

    body[data-theme="dark"] .theme-card {
        background: #29211D !important;
        border-color: #4B3A30 !important;
        box-shadow: 0 5px 18px rgba(0,0,0,.2);
    }

    body[data-theme="dark"] .theme-option {
        background: #342922 !important;
        border-color: #4B3A30 !important;
    }

    body[data-theme="dark"] .theme-option:hover {
        border-color: #B77B4B !important;
    }

    body[data-theme="dark"] .theme-option:has(input:checked) {
        background: #49352A !important;
        border-color: #B77B4B !important;
    }

    body[data-theme="dark"] .theme-label {
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .theme-description {
        color: #C2ADA0 !important;
    }

    body[data-theme="dark"] .theme-option input {
        accent-color: #B77B4B !important;
    }

    body[data-theme="dark"] .btn-theme-save {
        background: #B77B4B !important;
    }

    body[data-theme="dark"] .btn-theme-save:hover {
        background: #8F5B3B !important;
    }

    /* PREVIEW DARK COFFEE */
    .dark-preview {
        background: #1C1917 !important;
        border-color: #684332 !important;
    }

    .dark-preview .preview-header {
        background: #B77B4B !important;
    }

    .dark-preview .preview-content {
        background: #342922 !important;
        border: 1px solid #684332 !important;
    }

    .dark-preview .preview-button {
        background: #B77B4B !important;
    }

    /* NOTIFIKASI */
    body[data-theme="dark"] .theme-page div[style*="background:#e8f5e9"] {
        background: #293B2D !important;
        color: #B7D6B5 !important;
    }
</style>

<div class="theme-page">
    <div class="theme-container">

        <h1 class="theme-title">Pengaturan Tampilan</h1>

        <p class="theme-subtitle">
            Pilih tampilan aplikasi RUANG SEDUH sesuai preferensi Anda.
        </p>

        <form action="{{ route('theme.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="theme-card">

                <div class="theme-options">

                    <label class="theme-option">
                        <div class="theme-label">
                            <input
                                type="radio"
                                name="theme"
                                value="light"
                                {{ auth()->user()->theme === 'light' ? 'checked' : '' }}
                            >
                            Light Mode
                        </div>

                        <div class="theme-description">
                            Tampilan terang dengan warna cream dan cokelat.
                        </div>

                        <div class="theme-preview light-preview">
                            <div class="preview-header"></div>
                            <div class="preview-content"></div>
                            <div class="preview-button"></div>
                        </div>
                    </label>

                    <label class="theme-option">
                        <div class="theme-label">
                            <input
                                type="radio"
                                name="theme"
                                value="dark"
                                {{ auth()->user()->theme === 'dark' ? 'checked' : '' }}
                            >
                            Dark Mode
                        </div>

                        <div class="theme-description">
                            Tampilan gelap untuk penggunaan dengan cahaya rendah.
                        </div>

                        <div class="theme-preview dark-preview">
                            <div class="preview-header"></div>
                            <div class="preview-content"></div>
                            <div class="preview-button"></div>
                        </div>
                    </label>

                </div>
            </div>

            <div class="theme-footer">
                <button type="submit" class="btn-theme-save">
                    Simpan Tampilan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection