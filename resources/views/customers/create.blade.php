@extends('layouts.app')

@section('content')

<div class="customer-create-page">

    <div class="customer-create-container">

        {{-- HEADER HALAMAN --}}
        <div class="customer-page-header">
            <div>
                <span class="customer-page-label">MANAJEMEN PELANGGAN</span>
                <h1>Tambah Pelanggan</h1>
                <p>Tambahkan data pelanggan baru RUANG SEDUH.</p>
            </div>

            <a href="{{ route('customers.index') }}" class="customer-back-button">
                ← Kembali
            </a>
        </div>

        {{-- KONTEN UTAMA --}}
        <div class="customer-create-layout">

            {{-- FORM PELANGGAN --}}
            <div class="customer-create-card">

                <div class="customer-form-header">
                    <h2>Informasi Pelanggan</h2>
                    <p>Lengkapi data pelanggan di bawah ini.</p>
                </div>

                <form action="{{ route('customers.store') }}" method="POST">
                    @csrf

                    <div class="customer-form-group">
                        <label for="name">
                            Nama Pelanggan <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            maxlength="100"
                            required
                            placeholder="Masukkan nama pelanggan"
                        >

                        @error('name')
                            <small class="customer-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="customer-form-group">
                        <label for="phone">Nomor Telepon</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            maxlength="20"
                            placeholder="Contoh: 081234567890"
                        >

                        @error('phone')
                            <small class="customer-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="customer-form-note">
                        <span>ⓘ</span>
                        Pastikan informasi pelanggan sudah benar sebelum disimpan.
                    </div>

                    <div class="customer-form-actions">
                        <a href="{{ route('customers.index') }}" class="customer-cancel-button">
                            Batal
                        </a>

                        <button type="submit" class="customer-save-button">
                            Simpan Pelanggan
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

<style>
    .customer-create-page {
        min-height: calc(100vh - 70px);
        padding: 40px 45px;
        background: #F7F1E8;
        box-sizing: border-box;
    }

    .customer-create-container {
        width: 100%;
        max-width: none;
        margin: 0;
    }

    /* HEADER */

    .customer-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .customer-page-label {
        display: inline-block;
        color: #A8734C;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .customer-page-header h1 {
        color: #352820;
        font-size: 27px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .customer-page-header p {
        color: #88796E;
        font-size: 14px;
        margin: 0;
    }

    .customer-back-button {
        padding: 10px 17px;
        background: #E8DCCF;
        color: #38251D;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .customer-back-button:hover {
        background: #D8C5B3;
    }

    /* LAYOUT */

    .customer-create-layout {
        display: block;
        width: 100%;
    }

    /* PANEL INFORMASI */

    .customer-info-panel {
        background: linear-gradient(145deg, #594033, #38251D);
        border-radius: 16px;
        padding: 35px;
        color: #F5EDE6;
        min-height: 350px;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 5px 18px rgba(56, 37, 29, .12);
    }

    .customer-info-item strong {
        display: block;
        font-size: 12px;
        color: #FFF8F1;
        margin-bottom: 4px;
    }

    .customer-info-item small {
        display: block;
        color: #C7B4A6;
        font-size: 11px;
    }

    /* FORM CARD */

    .customer-create-card {
        background: #FFFFFF;
        border: 1px solid #E8DCCF;
        border-radius: 16px;
        padding: 35px;
        width: 100%;
        max-width: none;
        min-height: calc(100vh - 330px);
        margin: 0;
        box-shadow: 0 5px 20px rgba(56,37,29,.06);
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .customer-form-header {
        margin-bottom: 30px;
    }

    .customer-form-header h2 {
        color: #38251D;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .customer-form-header p {
        color: #88796E;
        font-size: 13px;
        margin: 0;
    }

    .customer-create-card form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        column-gap: 25px;
        row-gap: 5px;
    }

    .customer-form-group {
        margin-bottom: 15px;
    }

    .customer-form-note,
    .customer-form-actions {
        grid-column: 1 / -1;
    }

    .customer-form-group {
        margin-bottom: 23px;
    }

    .customer-form-group label {
        display: block;
        color: #594438;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .customer-form-group label span {
        color: #DC2626;
    }

    .customer-form-group input {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #D8C8B8;
        border-radius: 8px;
        background: #FFFEFC;
        color: #38251D;
        font-size: 13px;
        box-sizing: border-box;
        outline: none;
        transition: .2s;
    }

    .customer-form-group input:focus {
        border-color: #B77B4B;
        box-shadow: 0 0 0 3px rgba(183,123,75,.12);
    }

    .customer-form-group input::placeholder {
        color: #A99A8F;
    }

    .customer-error {
        display: block;
        color: #DC2626;
        font-size: 11px;
        margin-top: 7px;
    }

    .customer-form-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 12px;
        background: #F8F3ED;
        border-radius: 8px;
        color: #88796E;
        font-size: 11px;
        line-height: 1.6;
        margin: 5px 0 28px;
    }

    .customer-form-note span {
        color: #A8734C;
        font-weight: 700;
    }

    /* BUTTONS */

    .customer-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #EEE5DC;
    }

    .customer-cancel-button,
    .customer-save-button {
        padding: 12px 19px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .customer-cancel-button {
        background: #E8DCCF;
        color: #38251D;
    }

    .customer-cancel-button:hover {
        background: #D8C5B3;
    }

    .customer-save-button {
        background: #684332;
        color: white;
        border: none;
    }

    .customer-save-button:hover {
        background: #805337;
    }

    /* DARK MODE */

    body[data-theme="dark"] .customer-create-page {
        background: #1C1917 !important;
    }

    body[data-theme="dark"] .customer-page-header h1 {
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .customer-page-header p {
        color: #B7A397 !important;
    }

    body[data-theme="dark"] .customer-back-button {
        background: #382820 !important;
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .customer-create-card {
        background: #29211D !important;
        border-color: #594438 !important;
    }

    body[data-theme="dark"] .customer-form-header h2 {
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .customer-form-header p {
        color: #B7A397 !important;
    }

    body[data-theme="dark"] .customer-form-group label {
        color: #E5C8AF !important;
    }

    body[data-theme="dark"] .customer-form-group input {
        background: #382820 !important;
        color: #F5EDE6 !important;
        border-color: #594438 !important;
    }

    body[data-theme="dark"] .customer-form-group input::placeholder {
        color: #B7A397 !important;
    }

    body[data-theme="dark"] .customer-form-note {
        background: #382820 !important;
        color: #B7A397 !important;
    }

    body[data-theme="dark"] .customer-form-actions {
        border-color: #594438 !important;
    }

    body[data-theme="dark"] .customer-cancel-button {
        background: #594438 !important;
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .customer-save-button {
        background: #805337 !important;
        color: white !important;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .customer-create-page {
            padding: 25px;
        }

        .customer-create-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .customer-create-card form {
            grid-template-columns: 1fr;
        }

        .customer-form-note,
        .customer-form-actions {
            grid-column: 1;
        }

        .customer-create-page {
            padding: 20px 15px;
        }

        .customer-page-header {
            align-items: flex-start;
            gap: 15px;
        }

        .customer-page-header h1 {
            font-size: 22px;
        }

        .customer-back-button {
            white-space: nowrap;
        }

        .customer-info-panel,
        .customer-create-card {
            padding: 24px;
        }

        .customer-info-panel h2 {
            font-size: 21px;
        }

        .customer-form-actions {
            flex-direction: column-reverse;
        }

        .customer-cancel-button,
        .customer-save-button {
            text-align: center;
        }
    }

    @media (max-height: 650px) {
    .customer-create-card {
        min-height: 350px;
    }
}
</style>

@endsection