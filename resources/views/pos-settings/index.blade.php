@extends('layouts.app')
@section('content')

<style>
    .setting-page {
        min-height: calc(100vh - 70px);
        background: #faf6f1;
        padding: 35px 45px;
    }

    .setting-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .setting-title {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        color: #6b3828;
    }

    .setting-subtitle {
        margin-top: 8px;
        margin-bottom: 28px;
        color: #92796d;
        font-size: 15px;
    }

    .setting-card {
        background: #fff;
        border: 1px solid #eee4dc;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(92, 54, 35, .05);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .setting-card-header {
        padding: 22px 26px;
        border-bottom: 1px solid #f0e8e2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .setting-card-header h3 {
        margin: 0;
        color: #71351f;
        font-size: 19px;
        font-weight: 700;
    }

    .setting-card-header p {
        margin: 6px 0 0;
        color: #92796d;
        font-size: 13px;
    }

    .setting-card-body {
        padding: 25px 26px;
    }

    .setting-field {
        margin-bottom: 22px;
    }

    .setting-field:last-child {
        margin-bottom: 0;
    }

    .setting-label {
        display: block;
        margin-bottom: 9px;
        color: #594438;
        font-size: 14px;
        font-weight: 600;
    }

    .setting-input {
        width: 100%;
        min-height: 45px;
        padding: 10px 13px;
        border: 1px solid #e5d8cd;
        border-radius: 9px;
        background: #fff;
        color: #352820;
        outline: none;
        font-size: 14px;
    }

    .setting-input:focus {
        border-color: #b77b4b;
        box-shadow: 0 0 0 3px rgba(183, 123, 75, .12);
    }

    .setting-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .setting-toggle {
        display: flex;
        align-items: center;
        gap: 11px;
        cursor: pointer;
    }

    .setting-toggle input {
        width: 19px;
        height: 19px;
        accent-color: #8b5034;
        cursor: pointer;
    }

    .setting-toggle span {
        color: #594438;
        font-size: 14px;
        font-weight: 600;
    }

    .setting-help {
        margin-top: 7px;
        color: #92796d;
        font-size: 12px;
    }

    .setting-error {
        margin-top: 7px;
        color: #dc3545;
        font-size: 12px;
    }

    .setting-alert {
        padding: 13px 17px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .setting-alert-success {
        background: #e8f5e9;
        color: #276738;
        border: 1px solid #c8e6c9;
    }

    .setting-alert-error {
        background: #fff0ee;
        color: #b42318;
        border: 1px solid #f5c6c2;
    }

    .setting-footer {
        display: flex;
        justify-content: flex-end;
        padding-top: 5px;
    }

    .btn-save-setting {
        min-height: 46px;
        padding: 0 25px;
        border: none;
        border-radius: 9px;
        background: #8b5034;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .btn-save-setting:hover {
        background: #684332;
        transform: translateY(-1px);
    }

    @media(max-width: 768px) {
        .setting-page {
            padding: 25px 15px;
        }

        .setting-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .setting-card-header,
        .setting-card-body {
            padding: 19px;
        }

        .setting-title {
            font-size: 25px;
        }

        .setting-footer button {
            width: 100%;
        }
    }

    /* DARK COFFEE - PENGATURAN PAJAK & BIAYA */
body[data-theme="dark"] .setting-page {
    background: #1C1917;
}

body[data-theme="dark"] .setting-title,
body[data-theme="dark"] .setting-card-header h3 {
    color: #F5EDE6;
}

body[data-theme="dark"] .setting-subtitle,
body[data-theme="dark"] .setting-card-header p,
body[data-theme="dark"] .setting-help {
    color: #B7A397;
}

body[data-theme="dark"] .setting-card {
    background: #29211D;
    border-color: #594438;
    box-shadow: 0 5px 18px rgba(0, 0, 0, .18);
}

body[data-theme="dark"] .setting-card-header {
    border-bottom-color: #594438;
}

body[data-theme="dark"] .setting-label,
body[data-theme="dark"] .setting-toggle span {
    color: #E5C8AF;
}

body[data-theme="dark"] .setting-input {
    background: #382820;
    color: #F5EDE6;
    border-color: #594438;
}

body[data-theme="dark"] .setting-input:focus {
    border-color: #B77B4B;
    box-shadow: 0 0 0 3px rgba(183, 123, 75, .16);
}

body[data-theme="dark"] .setting-input option {
    background: #382820;
    color: #F5EDE6;
}

body[data-theme="dark"] .setting-toggle input {
    accent-color: #B77B4B;
}

body[data-theme="dark"] .setting-alert-success {
    background: #294333;
    color: #A9D5B2;
    border-color: #42664C;
}

body[data-theme="dark"] .setting-alert-error {
    background: #4A2926;
    color: #F0AAA2;
    border-color: #75413A;
}

body[data-theme="dark"] .btn-save-setting {
    background: #805337;
    color: #FFFFFF;
}

body[data-theme="dark"] .btn-save-setting:hover {
    background: #A8734C;
}

.setting-toggle input {
    accent-color: #B77B4B;
}

.setting-input:focus,
.setting-input:focus-visible {
    border-color: #B77B4B;
    outline: none;
    box-shadow: 0 0 0 3px rgba(183, 123, 75, .15);
}

/* KOREKSI WARNA INPUT DARK THEME RUANG SEDUH */
body[data-theme="dark"] .setting-page .setting-input {
    background-color: #382820 !important;
    color: #F5EDE6 !important;
    border: 1px solid #594438 !important;
}

body[data-theme="dark"] .setting-page .setting-input:focus {
    background-color: #382820 !important;
    color: #F5EDE6 !important;
    border-color: #B77B4B !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(183, 123, 75, .16) !important;
}

body[data-theme="dark"] .setting-page .setting-input::placeholder {
    color: #B7A397 !important;
}

body[data-theme="dark"] .setting-page select.setting-input option {
    background-color: #382820 !important;
    color: #F5EDE6 !important;
}

/* Tombol pilih file */
body[data-theme="dark"] .setting-page input[type="file"]::file-selector-button {
    background-color: #B77B4B;
    color: #FFFFFF;
    border: none;
    border-radius: 5px;
    padding: 7px 12px;
    margin-right: 10px;
    cursor: pointer;
}

/* Checkbox */
body[data-theme="dark"] .setting-page input[type="checkbox"] {
    accent-color: #B77B4B;
}
</style>

<div class="setting-page">
    <div class="setting-container">

        <h1 class="setting-title">Pajak & Biaya Tambahan</h1>
        <p class="setting-subtitle">
            Atur pajak dan biaya layanan yang diterapkan pada transaksi RUANG SEDUH.
        </p>

        <form action="{{ route('pos-settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- PAJAK --}}
            <div class="setting-card">

                <div class="setting-card-header">
                    <div>
                        <h3>Pengaturan Pajak</h3>
                        <p>Atur pajak yang dikenakan pada transaksi.</p>
                    </div>
                </div>

                <div class="setting-card-body">

                    <div class="setting-field">
                        <label class="setting-toggle">
                            <input type="hidden" name="tax_enabled" value="0">

                            <input
                                type="checkbox"
                                name="tax_enabled"
                                value="1"
                                {{ old('tax_enabled', $settings->tax_enabled) ? 'checked' : '' }}
                            >

                            <span>Aktifkan Pajak</span>
                        </label>
                    </div>

                    <div class="setting-grid">

                        <div class="setting-field">
                            <label class="setting-label">Jenis Pajak</label>

                            <select name="tax_type" class="setting-input">
                                <option value="percentage"
                                    {{ old('tax_type', $settings->tax_type) === 'percentage' ? 'selected' : '' }}>
                                    Persentase (%)
                                </option>

                                <option value="fixed"
                                    {{ old('tax_type', $settings->tax_type) === 'fixed' ? 'selected' : '' }}>
                                    Nominal Tetap (Rp)
                                </option>
                            </select>

                            @error('tax_type')
                                <div class="setting-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="setting-field">
                            <label class="setting-label">Nilai Pajak</label>

                            <input
                                type="number"
                                name="tax_value"
                                class="setting-input"
                                min="0"
                                step="0.01"
                                value="{{ old('tax_value', $settings->tax_value) }}"
                                required
                            >

                            <div class="setting-help">
                                Isi persentase atau nominal Rupiah sesuai jenis pajak.
                            </div>

                            @error('tax_value')
                                <div class="setting-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- BIAYA LAYANAN --}}
            <div class="setting-card">

                <div class="setting-card-header">
                    <div>
                        <h3>Biaya Layanan</h3>
                        <p>Atur biaya tambahan layanan pada setiap transaksi.</p>
                    </div>
                </div>

                <div class="setting-card-body">

                    <div class="setting-field">
                        <label class="setting-toggle">
                            <input type="hidden" name="service_fee_enabled" value="0">

                            <input
                                type="checkbox"
                                name="service_fee_enabled"
                                value="1"
                                {{ old('service_fee_enabled', $settings->service_fee_enabled) ? 'checked' : '' }}
                            >

                            <span>Aktifkan Biaya Layanan</span>
                        </label>
                    </div>

                    <div class="setting-grid">

                        <div class="setting-field">
                            <label class="setting-label">Jenis Biaya Layanan</label>

                            <select name="service_fee_type" class="setting-input">
                                <option value="percentage"
                                    {{ old('service_fee_type', $settings->service_fee_type) === 'percentage' ? 'selected' : '' }}>
                                    Persentase (%)
                                </option>

                                <option value="fixed"
                                    {{ old('service_fee_type', $settings->service_fee_type) === 'fixed' ? 'selected' : '' }}>
                                    Nominal Tetap (Rp)
                                </option>
                            </select>

                            @error('service_fee_type')
                                <div class="setting-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="setting-field">
                            <label class="setting-label">Nilai Biaya Layanan</label>

                            <input
                                type="number"
                                name="service_fee_value"
                                class="setting-input"
                                min="0"
                                step="0.01"
                                value="{{ old('service_fee_value', $settings->service_fee_value) }}"
                                required
                            >

                            <div class="setting-help">
                                Isi persentase atau nominal Rupiah sesuai jenis biaya layanan.
                            </div>

                            @error('service_fee_value')
                                <div class="setting-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <div class="setting-footer">
                <button type="submit" class="btn-save-setting">
                    Simpan Pengaturan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection