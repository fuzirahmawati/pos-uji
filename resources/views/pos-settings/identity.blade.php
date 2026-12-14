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
        margin: 8px 0 28px;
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
        padding: 28px;
    }

    .identity-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px 25px;
        align-items: start;
    }

    .setting-field {
        min-width: 0;
        margin-bottom: 20px;
    }

    .setting-label {
        display: block;
        margin-bottom: 9px;
        color: #594438;
        font-size: 14px;
        font-weight: 600;
    }

    .required-star {
        color: #dc3545;
        font-weight: 700;
    }

    .setting-input {
        display: block;
        box-sizing: border-box;
        width: 100%;
        min-height: 45px;
        padding: 10px 13px;
        border: 1px solid #e5d8cd;
        border-radius: 9px;
        background: #fff;
        color: #352820;
        outline: none;
        font-size: 14px;
        transition: .2s;
    }

    .setting-input:focus {
        border-color: #b77b4b;
        box-shadow: 0 0 0 3px rgba(183, 123, 75, .12);
    }

    .setting-input[type="file"] {
        padding: 8px;
    }

    .setting-field textarea {
        min-height: 130px;
        resize: vertical;
    }

    .setting-help {
        margin-top: 7px;
        color: #92796d;
        font-size: 12px;
        line-height: 1.5;
    }

    .setting-error {
        margin-top: 7px;
        color: #dc3545;
        font-size: 12px;
    }

    /* LOGO PREVIEW */
    .setting-logo-preview {
        display: flex;
        align-items: center;
        margin-bottom: 14px;
    }

    .setting-logo-preview img {
        display: block;
        width: 150px;
        height: 120px;
        object-fit: contain;
        padding: 5px;
        border-radius: 9px;
        background: #fff;
        border: 1px solid #e5d8cd;
    }

    .setting-logo-preview[hidden] {
        display: none !important;
    }

    /* CHECKBOX */
    .setting-toggle {
        display: flex;
        align-items: center;
        gap: 9px;
        cursor: pointer;
        margin: 12px 0;
    }

    .setting-toggle input {
        width: 18px;
        height: 18px;
        accent-color: #B77B4B;
        cursor: pointer;
    }

    .setting-toggle span {
        color: #594438;
        font-size: 13px;
        font-weight: 600;
    }

    /* ALERT */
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

    /* FOOTER */
    .setting-footer {
        display: flex;
        justify-content: flex-end;
        padding-top: 10px;
        border-top: 1px solid #f0e8e2;
        margin-top: 5px;
    }

    .btn-save-setting {
        min-height: 46px;
        padding: 0 28px;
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

    /* DARK THEME */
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

    body[data-theme="dark"] .setting-page input[type="file"]::file-selector-button {
        background-color: #B77B4B;
        color: #FFFFFF;
        border: none;
        border-radius: 5px;
        padding: 7px 12px;
        margin-right: 10px;
        cursor: pointer;
    }

    body[data-theme="dark"] .setting-page input[type="checkbox"] {
        accent-color: #B77B4B;
    }

    body[data-theme="dark"] .setting-logo-preview img {
        background: #fff;
        border-color: #594438;
    }

    body[data-theme="dark"] .setting-footer {
        border-top-color: #594438;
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

    /* RESPONSIVE */
    @media(max-width: 768px) {
        .setting-page {
            padding: 25px 15px;
        }

        .identity-form-grid {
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
</style>

<div class="setting-page">
    <div class="setting-container">

        <h1 class="setting-title">Identitas Toko</h1>

        <p class="setting-subtitle">
            Kelola informasi RUANG SEDUH yang ditampilkan pada struk dan laporan.
        </p>

        <form action="{{ route('pos-settings.identity.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="setting-card">

                <div class="setting-card-header">
                    <h3>Informasi Bisnis</h3>
                    <p>Atur nama dan informasi kontak toko.</p>
                </div>

                <div class="setting-card-body">

                    <div class="identity-form-grid">

                        {{-- NAMA TOKO --}}
                        <div class="setting-field">
                            <label class="setting-label">
                                Nama Toko <span class="required-star">*</span>
                            </label>

                            <input type="text"
                                   name="store_name"
                                   id="storeName"
                                   class="setting-input"
                                   value="{{ old('store_name', $settings->store_name) }}"
                                   maxlength="100"
                                   required>

                            @error('store_name')
                                <div class="setting-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- LOGO TOKO --}}
                        <div class="setting-field">
                            <label class="setting-label">
                                Logo Toko <span class="required-star">*</span>
                            </label>

                            <div class="setting-logo-preview"
                                 id="logoPreviewContainer"
                                 @if(!$settings->store_logo) hidden @endif>

                                <img id="logoPreviewImage"
                                     src="{{ $settings->store_logo ? asset('storage/' . $settings->store_logo) : '' }}"
                                     alt="Logo Toko">
                            </div>

                            @if($settings->store_logo)
                                <label class="setting-toggle">
                                    <input type="hidden" name="remove_logo" value="0">

                                    <input type="checkbox"
                                           name="remove_logo"
                                           id="removeLogo"
                                           value="1">

                                    <span>Hapus logo saat disimpan</span>
                                </label>
                            @endif

                            <input type="file"
                                   name="store_logo"
                                   id="storeLogoInput"
                                   class="setting-input"
                                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                   @if(!$settings->store_logo) required @endif>

                            <div class="setting-help">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </div>

                            @error('store_logo')
                                <div class="setting-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ALAMAT TOKO --}}
                        <div class="setting-field">
                            <label class="setting-label">
                                Alamat Toko <span class="required-star">*</span>
                            </label>

                            <textarea name="store_address"
                                      class="setting-input"
                                      rows="4"
                                      maxlength="2000"
                                      placeholder="Masukkan alamat lengkap toko"
                                      required>{{ old('store_address', $settings->store_address) }}</textarea>

                            @error('store_address')
                                <div class="setting-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- INFORMASI TAMBAHAN --}}
                        <div class="setting-field">
                            <label class="setting-label">
                                Informasi Tambahan <span class="required-star">*</span>
                            </label>

                            <textarea name="store_description"
                                      id="storeDescription"
                                      class="setting-input"
                                      rows="4"
                                      maxlength="2000"
                                      placeholder="Contoh: Coffee - Drinks - Bites"
                                      required>{{ old('store_description', $settings->store_description) }}</textarea>

                            @error('store_description')
                                <div class="setting-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NOMOR TELEPON --}}
                        <div class="setting-field">
                            <label class="setting-label">
                                Nomor Telepon <span class="required-star">*</span>
                            </label>

                            <input type="text"
                                   name="store_phone"
                                   class="setting-input"
                                   value="{{ old('store_phone', $settings->store_phone) }}"
                                   maxlength="30"
                                   placeholder="Contoh: 081234567890"
                                   required>

                            @error('store_phone')
                                <div class="setting-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- EMAIL TOKO --}}
                        <div class="setting-field">
                            <label class="setting-label">
                                Email Toko <span class="required-star">*</span>
                            </label>

                            <input type="email"
                                   name="store_email"
                                   class="setting-input"
                                   value="{{ old('store_email', $settings->store_email) }}"
                                   maxlength="255"
                                   placeholder="Contoh: info@ruangseduh.com"
                                   required>

                            @error('store_email')
                                <div class="setting-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="setting-footer">
                        <button type="submit" class="btn-save-setting">
                            Simpan Identitas Toko
                        </button>
                    </div>

                </div>
            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('storeName');
    const descriptionInput = document.getElementById('storeDescription');

    const fileInput = document.getElementById('storeLogoInput');
    const previewContainer = document.getElementById('logoPreviewContainer');
    const previewImage = document.getElementById('logoPreviewImage');
    const removeLogo = document.getElementById('removeLogo');

    let previewUrl = null;

    // NAMA TOKO: hanya huruf dan tanda baca yang diizinkan
    if (nameInput) {
        nameInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^\p{L}\s&.'-]/gu, '');
        });
    }

    // INFORMASI TAMBAHAN: tidak boleh mengandung angka
    if (descriptionInput) {
        descriptionInput.addEventListener('input', function () {
            this.value = this.value.replace(/[0-9]/g, '');
        });
    }

    // PREVIEW LOGO SAAT FILE DIPILIH
    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2 MB.');
                this.value = '';
                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);

            previewImage.src = previewUrl;
            previewContainer.hidden = false;

            if (removeLogo) {
                removeLogo.checked = false;
            }
        });
    }

    // HAPUS LOGO
    if (removeLogo) {
        removeLogo.addEventListener('change', function () {
            if (this.checked && (!fileInput || !fileInput.files.length)) {
                previewContainer.hidden = true;
            } else {
                previewContainer.hidden = false;
            }
        });
    }
});
</script>

@endsection