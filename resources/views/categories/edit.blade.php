@extends('layouts.app')

@section('content')

<style>
    /* HALAMAN EDIT KATEGORI */

    .edit-category-page {
        min-height: calc(100vh - 70px);
        background: #faf6f1;
        padding: 40px 45px;
        box-sizing: border-box;
    }

    .edit-category-container {
        max-width: 900px;
        margin: 0 auto;
        width: 100%;
    }

    /* HEADER */

    .edit-category-header {
        margin-bottom: 28px;
    }

    .edit-category-header h1 {
        margin: 0;
        font-size: 30px;
        font-weight: 800;
        color: #713b25;
        letter-spacing: -0.5px;
    }

    .edit-category-header p {
        margin-top: 8px;
        margin-bottom: 0;
        color: #927866;
        font-size: 14px;
    }

    /* CARD */

    .edit-category-card {
        background: #ffffff;
        border: 1px solid #eee2d6;
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 8px 25px rgba(112, 60, 35, .07);
    }

    .edit-category-card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-bottom: 24px;
        margin-bottom: 28px;
        border-bottom: 1px solid #f0e7df;
    }

    .edit-category-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #fff0e7;
        color: #bd542d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        flex-shrink: 0;
    }

    .edit-category-title {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #713b25;
    }

    .edit-category-description {
        margin-top: 5px;
        color: #9b8170;
        font-size: 13px;
    }

    /* FORM */

    .category-form-group {
        margin-bottom: 23px;
    }

    .category-form-group label {
        display: block;
        margin-bottom: 9px;
        font-size: 14px;
        font-weight: 600;
        color: #67432f;
    }

    .category-input {
        width: 100%;
        height: 48px;
        padding: 0 14px;
        border: 1px solid #e5d7ca;
        border-radius: 10px;
        background: #fffdfb;
        color: #493326;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
        transition: all .2s ease;
    }

    .category-input::placeholder {
        color: #b9a99c;
    }

    .category-input:focus {
        border-color: #c45a32;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(196, 90, 50, .12);
    }

    /* ERROR */

    .category-error {
        margin-top: 7px;
        font-size: 12px;
        color: #dc2626;
    }

    .category-input.is-invalid {
        border-color: #dc2626;
    }

    /* BUTTON */

    .category-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #f0e7df;
    }

    .category-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 125px;
        height: 46px;
        padding: 0 22px;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .2s ease;
    }

    .category-btn-update {
        background: linear-gradient(135deg, #b94e2b, #d16a3c);
        color: white;
        box-shadow: 0 4px 12px rgba(185, 78, 43, .20);
    }

    .category-btn-update:hover {
        background: linear-gradient(135deg, #a94325, #bd572f);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(185, 78, 43, .25);
    }

    .category-btn-back {
        background: #fff8f2;
        color: #89583e;
        border: 1px solid #ead8c9;
    }

    .category-btn-back:hover {
        background: #f8eadf;
        color: #89583e;
    }

    /* ==============================
       DARK COFFEE - EDIT KATEGORI
    ============================== */

    body[data-theme="dark"] .edit-category-page {
        background: #1C1917;
    }

    body[data-theme="dark"] .edit-category-header h1,
    body[data-theme="dark"] .edit-category-title {
        color: #F5EDE6;
    }

    body[data-theme="dark"] .edit-category-header p,
    body[data-theme="dark"] .edit-category-description {
        color: #B7A397;
    }

    body[data-theme="dark"] .edit-category-card {
        background: #29211D;
        border-color: #594438;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .2);
    }

    body[data-theme="dark"] .edit-category-card-header {
        border-bottom-color: #594438;
    }

    body[data-theme="dark"] .edit-category-icon {
        background: #594438;
        color: #E5C8AF;
    }

    body[data-theme="dark"] .category-form-group label {
        color: #E5C8AF;
    }

    /* WARNA INPUT DARK MODE */

    body[data-theme="dark"] .category-input {
        background: #382820 !important;
        background-color: #382820 !important;
        border: 1px solid #594438 !important;
        color: #F5EDE6 !important;
        -webkit-text-fill-color: #F5EDE6 !important;
        caret-color: #F5EDE6;
    }

    body[data-theme="dark"] .category-input::placeholder {
        color: #A99486 !important;
        -webkit-text-fill-color: #A99486 !important;
    }

    body[data-theme="dark"] .category-input:focus {
        background: #382820 !important;
        background-color: #382820 !important;
        border-color: #B77B4B !important;
        box-shadow: 0 0 0 3px rgba(183, 123, 75, .18);
    }

    /* MENCEGAH AUTOFILL CHROME BERWARNA BIRU */

    body[data-theme="dark"] .category-input:-webkit-autofill,
    body[data-theme="dark"] .category-input:-webkit-autofill:hover,
    body[data-theme="dark"] .category-input:-webkit-autofill:focus,
    body[data-theme="dark"] .category-input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 1000px #382820 inset !important;
        box-shadow: 0 0 0 1000px #382820 inset !important;
        -webkit-text-fill-color: #F5EDE6 !important;
        caret-color: #F5EDE6 !important;
        border-color: #594438 !important;
    }

    body[data-theme="dark"] .category-error {
        color: #FF9B91;
    }

    body[data-theme="dark"] .category-input.is-invalid {
        border-color: #FF756A !important;
    }

    body[data-theme="dark"] .category-actions {
        border-top-color: #594438;
    }

    body[data-theme="dark"] .category-btn-update {
        background: linear-gradient(135deg, #805337, #A8734C);
        color: #FFF;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
    }

    body[data-theme="dark"] .category-btn-update:hover {
        background: #A8734C;
        color: #FFF;
    }

    body[data-theme="dark"] .category-btn-back {
        background: #382820;
        color: #E5C8AF;
        border-color: #594438;
    }

    body[data-theme="dark"] .category-btn-back:hover {
        background: #594438;
        color: #FFF;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {

        .edit-category-page {
            padding: 25px 15px;
        }

        .edit-category-card {
            padding: 22px;
        }

        .edit-category-header h1 {
            font-size: 25px;
        }

        .category-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .category-btn {
            width: 100%;
        }
    }
</style>


<div class="edit-category-page">

    <div class="edit-category-container">

        {{-- HEADER --}}
        <div class="edit-category-header">

            <h1>
                Edit Kategori
            </h1>

            <p>
                Ubah nama kategori produk yang sudah tersedia.
            </p>

        </div>


        {{-- CARD --}}
        <div class="edit-category-card">

            {{-- CARD HEADER --}}
            <div class="edit-category-card-header">

                <div class="edit-category-icon">
                    🏷️
                </div>

                <div>

                    <h2 class="edit-category-title">
                        Informasi Kategori
                    </h2>

                    <div class="edit-category-description">
                        Perbarui informasi kategori produk.
                    </div>

                </div>

            </div>


            {{-- FORM --}}
            <form
                action="{{ route('categories.update', $category->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')


                {{-- NAMA KATEGORI --}}
                <div class="category-form-group">

                    <label for="name">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $category->name) }}"
                        class="category-input @error('name') is-invalid @enderror"
                        placeholder="Masukkan nama kategori"
                        autocomplete="off"
                        required
                        autofocus
                    >

                    @error('name')
                        <div class="category-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- BUTTON --}}
                <div class="category-actions">

                    <a
                        href="{{ route('categories.index') }}"
                        class="category-btn category-btn-back"
                    >
                        ← Kembali
                    </a>

                    <button
                        type="submit"
                        class="category-btn category-btn-update"
                    >
                        ✓ Update
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- VALIDASI INPUT NAMA KATEGORI --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputNamaKategori = document.getElementById('name');

    if (inputNamaKategori) {

        inputNamaKategori.addEventListener('input', function () {
            this.value = this.value.replace(/[^\p{L}\s]/gu, '');
        });

    }

});

document.addEventListener('DOMContentLoaded', function () {

    const inputNamaKategori = document.getElementById('name');

    if (inputNamaKategori) {
        inputNamaKategori.addEventListener('input', function () {
            this.value = this.value.replace(/[^\p{L}\s]/gu, '');
        });
    }

});
</script>

@endsection