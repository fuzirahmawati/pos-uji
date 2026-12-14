@extends('layouts.app')

@section('content')

<style>
    /* HALAMAN TAMBAH PRODUK */
    .create-page {
        min-height: calc(100vh - 70px);
        background: #faf7f2;
        padding: 40px 45px;
    }

    .create-container {
        width: 100%;
        max-width: none;
        margin: 0;
    }

    /* HEADER */
    .create-header {
        margin-bottom: 28px;
    }

    .create-title {
        margin: 0;
        font-size: 30px;
        font-weight: 800;
        color: #713b25;
        letter-spacing: -0.5px;
    }

    .create-subtitle {
        margin-top: 8px;
        color: #927866;
        font-size: 14px;
    }

    /* CARD */
    .form-card {
        background: #ffffff;
        border: 1px solid #eee2d6;
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 8px 25px rgba(112, 60, 35, .07);
    }

    .form-card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-bottom: 24px;
        margin-bottom: 28px;
        border-bottom: 1px solid #f0e7df;
    }

    .form-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #fff0e7;
        color: #bd542d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .form-heading {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #713b25;
    }

    .form-description {
        margin-top: 5px;
        color: #9b8170;
        font-size: 13px;
    }

    /* FORM */
    .form-group {
        margin-bottom: 23px;
    }

    .form-label {
        display: block;
        margin-bottom: 9px;
        font-size: 14px;
        font-weight: 600;
        color: #67432f;
    }

    .required {
        color: #dc4c35;
    }

    .form-input,
    .form-select {
        width: 100%;
        height: 48px;
        box-sizing: border-box;
        border: 1px solid #e5d7ca;
        border-radius: 10px;
        background: #fffdfb;
        padding: 0 14px;
        font-size: 14px;
        color: #493326;
        outline: none;
        transition: all .2s ease;
    }

    /* HILANGKAN SPINNER STOK MINIMUM */
    #minimum_stock::-webkit-inner-spin-button,
    #minimum_stock::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    #minimum_stock {
        -moz-appearance: textfield;
    }

    .form-input:focus,
    .form-select:focus {
        border-color: #c45a32;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(196, 90, 50, .12);
    }

    .form-input::placeholder {
        color: #b9a99c;
    }

    /* INPUT FILE FOTO */
    .form-input-file {
        width: 100%;
        min-height: 48px;
        box-sizing: border-box;
        border: 1px solid #e5d7ca;
        border-radius: 10px;
        background: #fffdfb;
        padding: 10px 14px;
        font-size: 14px;
        color: #493326;
    }

    .form-input-file:focus {
        border-color: #c45a32;
        outline: none;
        box-shadow: 0 0 0 3px rgba(196, 90, 50, .12);
    }

    .form-help {
        display: block;
        margin-top: 7px;
        color: #927866;
        font-size: 12px;
    }

    /* GRID */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    /* INPUT ICON */
    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 16px;
    }

    .input-with-icon {
        padding-left: 43px;
    }

    /* BUTTON */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        padding-top: 20px;
        margin-top: 8px;
        border-top: 1px solid #f0e7df;
    }

    .btn {
        height: 46px;
        padding: 0 22px;
        border-radius: 10px;
        border: none;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all .2s ease;
    }

    .btn-save {
        background: linear-gradient(135deg, #b94e2b, #d16a3c);
        color: white;
        min-width: 145px;
        box-shadow: 0 4px 12px rgba(185, 78, 43, .20);
    }

    .btn-save:hover {
        background: linear-gradient(135deg, #a94325, #bd572f);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(185, 78, 43, .25);
    }

    .btn-back {
        background: #fff8f2;
        color: #89583e;
        border: 1px solid #ead8c9;
    }

    .btn-back:hover {
        background: #f8eadf;
    }

    /* ERROR */
    .error-message {
        margin-top: 7px;
        color: #dc2626;
        font-size: 12px;
    }

    /* RESPONSIVE */
    @media (max-width: 700px) {
        .create-page {
            padding: 25px 15px;
        }

        .form-card {
            padding: 20px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .create-title {
            font-size: 25px;
        }

        .form-actions {
            justify-content: stretch;
        }

        .btn {
            flex: 1;
            padding: 0 12px;
        }
    }

    /* =====================================
   DARK COFFEE - FORM TAMBAH PRODUK
===================================== */

body[data-theme="dark"] .create-page {
    background: #1C1917 !important;
}

body[data-theme="dark"] .create-title,
body[data-theme="dark"] .form-heading {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .create-subtitle,
body[data-theme="dark"] .form-description,
body[data-theme="dark"] .form-help {
    color: #B7A397 !important;
}

body[data-theme="dark"] .form-card {
    background: #29211D !important;
    border-color: #594438 !important;
    box-shadow: 0 8px 25px rgba(0,0,0,.18) !important;
}

body[data-theme="dark"] .form-card-header,
body[data-theme="dark"] .form-actions {
    border-color: #594438 !important;
}

body[data-theme="dark"] .form-icon {
    background: #493326 !important;
    color: #E5B58D !important;
}

body[data-theme="dark"] .form-label {
    color: #E5C8AF !important;
}

body[data-theme="dark"] .form-input,
body[data-theme="dark"] .form-select,
body[data-theme="dark"] .form-input-file {
    background: #382820 !important;
    color: #F5EDE6 !important;
    border-color: #594438 !important;
}

body[data-theme="dark"] .form-input::placeholder {
    color: #A18A7A !important;
}

body[data-theme="dark"] .form-input:focus,
body[data-theme="dark"] .form-select:focus,
body[data-theme="dark"] .form-input-file:focus {
    background: #382820 !important;
    border-color: #B77B4B !important;
    box-shadow: 0 0 0 3px rgba(183,123,75,.15) !important;
}

body[data-theme="dark"] .form-select option {
    background: #382820;
    color: #F5EDE6;
}

body[data-theme="dark"] .input-icon {
    color: #D6BDAA !important;
}

body[data-theme="dark"] .btn-save {
    background: linear-gradient(135deg, #805337, #A8734C) !important;
    color: #FFFFFF !important;
}

body[data-theme="dark"] .btn-save:hover {
    background: linear-gradient(135deg, #94613E, #B77B4B) !important;
}

body[data-theme="dark"] .btn-back {
    background: #382820 !important;
    color: #E5C8AF !important;
    border-color: #594438 !important;
}

body[data-theme="dark"] .btn-back:hover {
    background: #49382E !important;
}

body[data-theme="dark"] .error-message {
    color: #F3AAA3 !important;
}

body[data-theme="dark"] .required {
    color: #F18B7E !important;
}
</style>

<div class="create-page">

    <div class="create-container">

        {{-- HEADER --}}
        <div class="create-header">
            <h1 class="create-title">
                Tambah Produk
            </h1>

            <div class="create-subtitle">
                Tambahkan produk baru ke dalam daftar produk.
            </div>
        </div>

        {{-- FORM CARD --}}
        <div class="form-card">

            {{-- CARD HEADER --}}
            <div class="form-card-header">

                <div class="form-icon">
                    🛍️
                </div>

                <div>
                    <h2 class="form-heading">
                        Informasi Produk
                    </h2>

                    <div class="form-description">
                        Isi informasi produk dengan lengkap dan benar.
                    </div>
                </div>

            </div>

            {{-- FORM --}}
            <form
                action="{{ route('products.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                {{-- KATEGORI --}}
                <div class="form-group">

                    <label class="form-label" for="category_id">
                        Kategori <span class="required">*</span>
                    </label>

                    <select
                        name="category_id"
                        id="category_id"
                        class="form-select"
                        required
                    >
                        <option value="">
                            -- Pilih Kategori --
                        </option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- SKU & NAMA --}}
                <div class="form-row">

                    {{-- SKU --}}
                    <div class="form-group">

                        <label class="form-label" for="sku">
                            SKU <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                🏷️
                            </span>

                            <input
                                type="text"
                                name="sku"
                                id="sku"
                                value="{{ old('sku') }}"
                                placeholder="Contoh: SKU-0013"
                                class="form-input input-with-icon"
                                required
                            >

                        </div>

                        @error('sku')
                            <div class="error-message">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- NAMA PRODUK --}}
                    <div class="form-group">

                        <label class="form-label" for="name">
                            Nama Produk <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                📦
                            </span>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Indomie Goreng"
                                class="form-input input-with-icon"
                                required
                            >

                        </div>

                        @error('name')
                            <div class="error-message">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                {{-- FOTO PRODUK --}}
                <div class="form-group">

                    <label class="form-label" for="image">
                        Foto Produk
                    </label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        class="form-input-file"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small class="form-help">
                        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('image')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- HARGA & STOK --}}
                <div class="form-row">

                    {{-- HARGA MODAL --}}
                    <div class="form-group">

                        <label class="form-label" for="purchase_price">
                            Harga Modal <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">Rp</span>

                            <input
                                type="text"
                                id="purchase_price"
                                name="purchase_price"
                                value="{{ old('purchase_price') }}"
                                placeholder="Contoh: 8.000"
                                inputmode="numeric"
                                class="form-input input-with-icon"
                                autocomplete="off"
                                required
                            >

                        </div>

                        @error('purchase_price')
                            <div class="error-message">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- HARGA JUAL --}}
                    <div class="form-group">

                        <label class="form-label" for="sell_price">
                            Harga Jual <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                💰
                            </span>

                            <input
                                type="text"
                                id="sell_price"
                                name="sell_price"
                                value="{{ old('sell_price') }}"
                                placeholder="Contoh: 12.909"
                                inputmode="numeric"
                                class="form-input input-with-icon"
                                autocomplete="off"
                                required
                            >

                        </div>

                        @error('sell_price')
                            <div class="error-message">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- STOK --}}
                    <div class="form-group">

                        <label class="form-label" for="stock">
                            Stok <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                📊
                            </span>

                            <input
                                type="text"
                                name="stock"
                                id="stock"
                                value="{{ old('stock') }}"
                                placeholder="Contoh: 50"
                                inputmode="numeric"
                                pattern="[0-9]+"
                                autocomplete="off"
                                class="form-input input-with-icon"
                                required
                            >

                        </div>

                        @error('stock')
                            <div class="error-message">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- STOK MINIMUM --}}
                    <div class="form-group">

                        <label class="form-label" for="minimum_stock">
                            Stok Minimum <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">

                            <input
                                type="number"
                                name="minimum_stock"
                                id="minimum_stock"
                                value="{{ old('minimum_stock', 10) }}"
                                min="0"
                                class="form-input"
                                required
                            >

                        </div>

                        <small class="form-help">
                            Admin akan mendapat notifikasi saat stok mencapai atau kurang dari batas ini.
                        </small>

                        @error('minimum_stock')
                            <div class="error-message">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- SATUAN --}}
                    <div class="form-group">

                        <label class="form-label" for="unit">
                            Satuan <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">
                            <input
                                type="text"
                                id="unit"
                                name="unit"
                                value="{{ old('unit') }}"
                                placeholder="Contoh: cup atau porsi"
                                class="form-input"
                                required
                            >
                        </div>

                        @error('unit')
                            <div class="error-message">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                {{-- BUTTON --}}
                <div class="form-actions">

                    <a
                        href="{{ route('products.index') }}"
                        class="btn btn-back"
                    >
                        ← Kembali
                    </a>

                    <button
                        type="submit"
                        class="btn btn-save"
                    >
                        ✓ Simpan Produk
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputHargaModal = document.getElementById('purchase_price');
    const inputHargaJual = document.getElementById('sell_price');
    const inputStok = document.getElementById('stock');
    const inputStokMinimum = document.getElementById('minimum_stock');
    const inputNamaProduk = document.getElementById('name');

    // Nama produk hanya boleh berisi huruf dan spasi
    if (inputNamaProduk) {
        inputNamaProduk.addEventListener('input', function () {
            this.value = this.value.replace(/[^\p{L}\s]/gu, '');
        });
    }

    // FORMAT PEMISAH RIBUAN
    function formatRupiah(angka) {
        angka = String(angka).replace(/\D/g, '');
        return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // FORMAT HARGA DAN STOK
    [inputHargaModal, inputHargaJual, inputStok].forEach(function (input) {

        if (input) {
            input.value = formatRupiah(input.value);

            input.addEventListener('input', function () {
                this.value = formatRupiah(this.value);
            });
        }

    });

    // HILANGKAN TITIK SEBELUM DIKIRIM KE SERVER
    const form = inputHargaJual?.closest('form');

    if (form) {
        form.addEventListener('submit', function () {

            [
                inputHargaModal,
                inputHargaJual,
                inputStok
            ].forEach(function (input) {

                if (input) {
                    input.value = input.value.replace(/\./g, '');
                }

            });

        });
    }

    // CEGAH STOK MINIMUM BERUBAH KARENA SCROLL MOUSE
    if (inputStokMinimum) {
        inputStokMinimum.addEventListener('wheel', function (event) {
            event.preventDefault();
        }, { passive: false });
    }

});
</script>

@endpush

@endsection