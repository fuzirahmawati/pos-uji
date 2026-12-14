@extends('layouts.app')

@section('content')

<style>
    /* PASTIKAN HALAMAN BISA DI-SCROLL UTUH */
    html,
    body {
        min-height: 100%;
        height: auto;
        overflow-y: auto;
    }

    #app,
    .min-h-screen {
        height: auto !important;
        min-height: 100vh;
        overflow: visible !important;
    }

    .edit-page {
        height: auto;
        min-height: calc(100vh - 70px);
        background: #faf6f0;
        padding: 28px 30px;
        font-family: 'Poppins', sans-serif;
        overflow: visible;
    }

    .edit-container {
        width: 100%;
        max-width: none;
        margin: 0 auto;
    }

    /* HEADER */
    .edit-header {
        margin-bottom: 22px;
    }

    .edit-header h1 {
        margin: 0;
        font-size: 25px;
        font-weight: 800;
        color: #65402f;
    }

    .edit-header p {
        margin-top: 5px;
        margin-bottom: 0;
        color: #9b8172;
        font-size: 13px;
    }

    /* LAYOUT UTAMA */
    .edit-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 22px;
        align-items: start;
        height: auto;
        min-height: 0;
        overflow: visible;
    }

    /* CARD */
    .edit-card,
    .summary-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #f0e1d5;
        box-shadow: 0 5px 20px rgba(100, 64, 47, 0.05);
    }

    /*
     * CARD INFORMASI PRODUK
     * Tinggi card mengikuti seluruh isi form.
     * Scroll dilakukan oleh halaman browser.
     */
    .edit-card {
        padding: 27px;
        height: auto;
        min-height: 0;
        max-height: none;
        overflow: visible;
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
        padding-bottom: 18px;
        border-bottom: 1px solid #f0e5dc;
    }

    .heading-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #fff0e8;
        color: #b84e2b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .card-heading h2 {
        margin: 0;
        color: #65402f;
        font-size: 17px;
        font-weight: 800;
    }

    .card-heading p {
        margin: 4px 0 0;
        color: #a28e80;
        font-size: 11px;
    }

    /* FORM GRID */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px 22px;
    }

    .form-group {
        margin-bottom: 0;
        min-width: 0;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #654b3c;
    }

    .required {
        color: #c65b35;
    }

    .form-control {
        width: 100%;
        height: 45px;
        padding: 0 13px;
        border: 1px solid #eadbd0;
        border-radius: 9px;
        background: #fffdfb;
        color: #49372d;
        font-family: inherit;
        font-size: 12px;
        box-sizing: border-box;
        outline: none;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: #c65b35;
        box-shadow: 0 0 0 3px rgba(198, 91, 53, 0.10);
    }

    .form-control::placeholder {
        color: #b9a79b;
    }

    select.form-control {
        cursor: pointer;
    }

    .form-control[type="file"] {
        height: auto;
        min-height: 45px;
        padding: 10px 13px;
    }

    .image-help {
        display: block;
        margin-top: 7px;
        color: #9b8172;
        font-size: 11px;
        line-height: 1.6;
    }

    /* PREVIEW FOTO PRODUK */
    .image-preview-container {
        margin-bottom: 12px;
    }

    .current-image {
        display: block;
        width: 180px;
        height: 180px;
        margin-bottom: 0;
        object-fit: cover;
        border: 1px solid #eadbd0;
        border-radius: 10px;
        background: #faf6f0;
    }

    .image-preview-placeholder {
        width: 180px;
        height: 180px;
        border: 1px dashed #d6c2b2;
        border-radius: 10px;
        background: #faf6f0;
        color: #9b8172;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-size: 12px;
        box-sizing: border-box;
    }

    /* ERROR */
    .error-message {
        margin-top: 6px;
        font-size: 11px;
        color: #dc2626;
    }

    /* TOMBOL */
    .form-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 27px;
        padding-top: 20px;
        border-top: 1px solid #f0e5dc;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 135px;
        height: 42px;
        padding: 0 20px;
        border: none;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .btn-update {
        background: #b84e2b;
        color: white;
    }

    .btn-update:hover {
        background: #963d20;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(184, 78, 43, 0.20);
    }

    .btn-back {
        background: #f4eee8;
        color: #725b4d;
    }

    .btn-back:hover {
        background: #eadfd5;
    }

    /* RINGKASAN */
    .summary-card {
        overflow: hidden;
    }

    .summary-header {
        background: linear-gradient(135deg, #a94727, #d46a35);
        padding: 25px 22px;
        color: white;
    }

    .summary-logo {
        width: 48px;
        height: 48px;
        background: rgba(255,255,255,0.18);
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin-bottom: 17px;
    }

    .summary-header h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
    }

    .summary-header p {
        margin: 5px 0 0;
        font-size: 11px;
        color: #ffeadf;
    }

    .summary-body {
        padding: 22px;
    }

    .summary-label {
        color: #a28e80;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 7px;
    }

    .summary-product-name {
        color: #65402f;
        font-size: 17px;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
        margin-bottom: 21px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #f3ebe5;
        font-size: 11px;
    }

    .summary-item:last-child {
        border-bottom: none;
    }

    .summary-item span:first-child {
        color: #a28e80;
    }

    .summary-item strong {
        color: #65402f;
        font-weight: 700;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .summary-price {
        margin-top: 17px;
        padding: 17px;
        background: #fff5ef;
        border: 1px solid #f6e2d5;
        border-radius: 12px;
    }

    .summary-price span {
        display: block;
        color: #a28e80;
        font-size: 10px;
        margin-bottom: 7px;
    }

    .summary-price strong {
        color: #b84e2b;
        font-size: 21px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .summary-note {
        margin-top: 17px;
        padding: 12px;
        border-radius: 9px;
        background: #faf6f0;
        color: #8d7668;
        font-size: 10px;
        line-height: 1.7;
    }

    /* RESPONSIVE */
    @media (max-width: 1050px) {
        .edit-layout {
            grid-template-columns: minmax(0, 1fr) 270px;
            gap: 15px;
        }

        .edit-card {
            padding: 20px;
        }
    }

    @media (max-width: 768px) {
        .edit-page {
            padding: 20px 14px;
        }

        .edit-layout {
            grid-template-columns: 1fr;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full-width {
            grid-column: auto;
        }

        .edit-card {
            padding: 18px;
            height: auto;
            max-height: none;
            overflow: visible;
        }

        .form-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn {
            width: 100%;
        }
    }

    /* =====================================
   DARK COFFEE - EDIT PRODUK
===================================== */

body[data-theme="dark"] .edit-page {
    background: #1C1917 !important;
}

body[data-theme="dark"] .edit-header h1,
body[data-theme="dark"] .card-heading h2 {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .edit-header p,
body[data-theme="dark"] .card-heading p,
body[data-theme="dark"] .image-help {
    color: #B7A397 !important;
}

body[data-theme="dark"] .edit-card,
body[data-theme="dark"] .summary-card {
    background: #29211D !important;
    border-color: #594438 !important;
    box-shadow: 0 5px 20px rgba(0,0,0,.18) !important;
}

body[data-theme="dark"] .card-heading {
    border-color: #594438 !important;
}

body[data-theme="dark"] .heading-icon {
    background: #493326 !important;
    color: #E5B58D !important;
}

body[data-theme="dark"] .form-group label {
    color: #E5C8AF !important;
}

body[data-theme="dark"] .form-control {
    background: #382820 !important;
    color: #F5EDE6 !important;
    border-color: #594438 !important;
}

body[data-theme="dark"] .form-control::placeholder {
    color: #A18A7A !important;
}

body[data-theme="dark"] .form-control:focus {
    background: #382820 !important;
    border-color: #B77B4B !important;
    box-shadow: 0 0 0 3px rgba(183,123,75,.15) !important;
}

body[data-theme="dark"] select.form-control option {
    background: #382820 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .current-image {
    background: #382820 !important;
    border-color: #594438 !important;
}

body[data-theme="dark"] .image-preview-placeholder {
    background: #382820 !important;
    border-color: #765943 !important;
    color: #B7A397 !important;
}

body[data-theme="dark"] .form-actions {
    border-color: #594438 !important;
}

body[data-theme="dark"] .btn-update {
    background: #9A6746 !important;
    color: #FFFFFF !important;
}

body[data-theme="dark"] .btn-update:hover {
    background: #B77B4B !important;
}

body[data-theme="dark"] .btn-back {
    background: #382820 !important;
    color: #E5C8AF !important;
    border: 1px solid #594438 !important;
}

body[data-theme="dark"] .btn-back:hover {
    background: #49382E !important;
}

body[data-theme="dark"] .required,
body[data-theme="dark"] .error-message {
    color: #F3AAA3 !important;
}

/* RINGKASAN PRODUK */

body[data-theme="dark"] .summary-header {
    background: linear-gradient(135deg, #493326, #805337) !important;
}

body[data-theme="dark"] .summary-body {
    background: #29211D !important;
}

body[data-theme="dark"] .summary-label,
body[data-theme="dark"] .summary-item span:first-child {
    color: #B7A397 !important;
}

body[data-theme="dark"] .summary-product-name,
body[data-theme="dark"] .summary-item strong {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .summary-item {
    border-color: #49382E !important;
}

body[data-theme="dark"] .summary-price {
    background: #382820 !important;
    border-color: #594438 !important;
}

body[data-theme="dark"] .summary-price span {
    color: #B7A397 !important;
}

body[data-theme="dark"] .summary-price strong {
    color: #E5B58D !important;
}

body[data-theme="dark"] .summary-note {
    background: #382820 !important;
    color: #B7A397 !important;
}
</style>

<div class="edit-page">
    <div class="edit-container">

        {{-- HEADER --}}
        <div class="edit-header">
            <h1>Edit Produk</h1>
            <p>Perbarui informasi produk RUANG SEDUH dengan mudah dan praktis.</p>
        </div>

        <div class="edit-layout">

            {{-- FORM EDIT --}}
            <div class="edit-card">

                <div class="card-heading">
                    <div class="heading-icon">✎</div>
                    <div>
                        <h2>Informasi Produk</h2>
                        <p>Pastikan informasi produk sudah benar.</p>
                    </div>
                </div>

                <form action="{{ route('products.update', $product->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="form-grid">

                        {{-- KATEGORI --}}
                        <div class="form-group full-width">
                            <label for="category_id">
                                Kategori <span class="required">*</span>
                            </label>

                            <select
                                name="category_id"
                                id="category_id"
                                class="form-control"
                                required>

                                <option value="">-- Pilih Kategori --</option>

                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('category_id')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SKU --}}
                        <div class="form-group">
                            <label for="sku">
                                SKU <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="sku"
                                id="sku"
                                value="{{ old('sku', $product->sku) }}"
                                class="form-control"
                                placeholder="Contoh: SKU-001"
                                required>

                            @error('sku')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NAMA --}}
                        <div class="form-group">
                            <label for="name">
                                Nama Produk <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $product->name) }}"
                                class="form-control"
                                placeholder="Masukkan nama produk"
                                required>

                            @error('name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- FOTO PRODUK --}}
                        <div class="form-group full-width">
                            <label for="image">Foto Produk</label>

                            <div class="image-preview-container">
                                <img
                                    src="{{ $product->image_path ? asset('storage/' . $product->image_path) : '' }}"
                                    alt="Preview foto {{ $product->name }}"
                                    id="image-preview"
                                    class="current-image"
                                    style="{{ $product->image_path ? '' : 'display: none;' }}">

                                <div
                                    id="image-preview-placeholder"
                                    class="image-preview-placeholder"
                                    style="{{ $product->image_path ? 'display: none;' : '' }}">
                                    Preview foto akan tampil di sini
                                </div>
                            </div>

                            <input
                                type="file"
                                name="image"
                                id="image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp">

                            <small class="image-help">
                                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                                Kosongkan jika tidak ingin mengganti foto.
                            </small>

                            @error('image')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- HARGA MODAL --}}
                        <div class="form-group">
                            <label for="purchase_price">
                                Harga Modal <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="purchase_price"
                                name="purchase_price"
                                value="{{ old('purchase_price', $product->purchase_price) }}"
                                class="form-control"
                                placeholder="Contoh: 8.000"
                                inputmode="numeric"
                                autocomplete="off"
                                required>

                            @error('purchase_price')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- HARGA JUAL --}}
                        <div class="form-group">
                            <label for="sell_price">
                                Harga Jual <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="sell_price"
                                name="sell_price"
                                value="{{ old('sell_price', $product->sell_price) }}"
                                class="form-control"
                                placeholder="Contoh: 350.000"
                                inputmode="numeric"
                                autocomplete="off"
                                required>

                            @error('sell_price')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- STOK --}}
                        <div class="form-group">
                            <label for="stock">
                                Stok <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="stock"
                                id="stock"
                                value="{{ old('stock', $product->stock) }}"
                                class="form-control"
                                placeholder="Masukkan jumlah stok"
                                inputmode="numeric"
                                pattern="[0-9]+"
                                autocomplete="off"
                                required>

                            @error('stock')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- STOK MINIMUM --}}
                        <div class="form-group">
                            <label for="minimum_stock">
                                Stok Minimum <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                name="minimum_stock"
                                id="minimum_stock"
                                value="{{ old('minimum_stock', $product->minimum_stock ?? 10) }}"
                                class="form-control"
                                min="0"
                                required>

                            <small class="image-help">
                                Notifikasi muncul saat stok mencapai atau kurang dari batas ini.
                            </small>

                            @error('minimum_stock')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SATUAN --}}
                        <div class="form-group">
                            <label for="unit">
                                Satuan <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="unit"
                                id="unit"
                                value="{{ old('unit', $product->unit) }}"
                                class="form-control"
                                placeholder="Contoh: cup atau porsi"
                                required>

                            @error('unit')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- TOMBOL --}}
                    <div class="form-actions">
                        <button type="submit" class="btn btn-update">
                            ✓ Update Produk
                        </button>

                        <a href="{{ route('products.index') }}"
                           class="btn btn-back">
                            ← Kembali
                        </a>
                    </div>

                </form>
            </div>

            {{-- RINGKASAN PRODUK --}}
            <div class="summary-card">

                <div class="summary-header">
                    <div class="summary-logo">
                        <svg width="26" height="26" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 8h13v8a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V8z"/>
                            <path d="M17 10h1a3 3 0 1 1 0 6h-2"/>
                            <path d="M8 4c-1 1 1 2 0 3"/>
                            <path d="M12 4c-1 1 1 2 0 3"/>
                        </svg>
                    </div>

                    <h3>RUANG SEDUH</h3>
                    <p>Ringkasan Informasi Produk</p>
                </div>

                <div class="summary-body">
                    <div class="summary-label">Nama Produk</div>

                    <div class="summary-product-name" id="preview_name">
                        {{ old('name', $product->name) ?: 'Nama Produk' }}
                    </div>

                    <div class="summary-item">
                        <span>SKU</span>
                        <strong id="preview_sku">{{ old('sku', $product->sku) ?: '-' }}</strong>
                    </div>

                    <div class="summary-item">
                        <span>Kategori</span>
                        <strong id="preview_category">{{ $categories->firstWhere('id', old('category_id', $product->category_id))?->name ?? '-' }}</strong>
                    </div>

                    <div class="summary-item">
                        <span>Stok</span>
                        <strong id="preview_stock">{{ old('stock', $product->stock) }} unit</strong>
                    </div>

                    <div class="summary-price">
                        <span>Harga Jual</span>
                        <strong id="preview_price">Rp {{ number_format((float) old('sell_price', $product->sell_price), 0, ',', '.') }}</strong>
                    </div>

                    <div class="summary-note">
                        Ringkasan ini akan mengikuti perubahan informasi yang kamu masukkan pada formulir.
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputHargaModal = document.getElementById('purchase_price');
    const inputHarga = document.getElementById('sell_price');
    const inputStok = document.getElementById('stock');
    const inputNama = document.getElementById('name');
    const inputSku = document.getElementById('sku');
    const inputKategori = document.getElementById('category_id');

    const previewNama = document.getElementById('preview_name');
    const previewSku = document.getElementById('preview_sku');
    const previewKategori = document.getElementById('preview_category');
    const previewStok = document.getElementById('preview_stock');
    const previewHarga = document.getElementById('preview_price');

    const inputImage = document.getElementById('image');
    const previewImage = document.getElementById('image-preview');
    const previewImagePlaceholder = document.getElementById('image-preview-placeholder');

    // PREVIEW FOTO PRODUK
    if (inputImage && previewImage) {
        inputImage.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                previewImage.src = event.target.result;
                previewImage.style.display = 'block';

                if (previewImagePlaceholder) {
                    previewImagePlaceholder.style.display = 'none';
                }
            };

            reader.readAsDataURL(file);
        });
    }

    // FORMAT HARGA
    function formatRupiah(angka) {
        angka = String(angka).replace(/\D/g, '');
        return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function updatePreviewHarga() {
        const angka = inputHarga.value.replace(/\D/g, '');
        previewHarga.textContent = 'Rp ' + (angka ? formatRupiah(angka) : '0');
    }

    const form = inputHarga ? inputHarga.closest('form') : null;

    // FORMAT HARGA MODAL DAN HARGA JUAL
    [inputHargaModal, inputHarga].forEach(function (input) {
        if (input) {
            input.value = formatRupiah(Math.round(Number(input.value) || 0));

            input.addEventListener('input', function () {
                this.value = formatRupiah(this.value);

                if (input === inputHarga) {
                    updatePreviewHarga();
                }
            });
        }
    });

    updatePreviewHarga();

    // HILANGKAN TITIK SEBELUM DIKIRIM
    if (form) {
        form.addEventListener('submit', function () {
            [inputHargaModal, inputHarga].forEach(function (input) {
                if (input) {
                    input.value = input.value.replace(/\./g, '');
                }
            });
        });
    }

    // NAMA PRODUK
    if (inputNama) {
        inputNama.addEventListener('input', function () {
            previewNama.textContent = this.value.trim() || 'Nama Produk';
        });
    }

    // SKU
    if (inputSku) {
        inputSku.addEventListener('input', function () {
            previewSku.textContent = this.value.trim() || '-';
        });
    }

    // KATEGORI
    if (inputKategori) {
        inputKategori.addEventListener('change', function () {
            previewKategori.textContent =
                this.options[this.selectedIndex].text.trim() || '-';
        });
    }

    // STOK
    if (inputStok) {
        inputStok.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '');
            previewStok.textContent = (this.value || '0') + ' unit';
        });

        inputStok.addEventListener('wheel', function (event) {
            event.preventDefault();
        }, { passive: false });
    }
});
</script>
@endpush

@endsection