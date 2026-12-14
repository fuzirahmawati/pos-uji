@extends('layouts.app')

@section('content')

<style>
    .promotion-page {
        min-height: calc(100vh - 70px);
        background: #f8f5f1;
        padding: 35px 45px;
    }

    .promotion-container {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
    }

    .promotion-header {
        margin-bottom: 28px;
    }

    .promotion-title {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        color: #71351f;
    }

    .promotion-subtitle {
        margin-top: 8px;
        color: #927d70;
        font-size: 14px;
    }

    .promotion-card {
        background: #fff;
        border: 1px solid #eee4dc;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(92, 54, 35, .05);
        overflow: hidden;
        margin-bottom: 25px;
    }

    .promotion-card-header {
        padding: 21px 25px;
        border-bottom: 1px solid #f0e8e2;
    }

    .promotion-card-title {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #71351f;
    }

    .promotion-form {
        padding: 25px;
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr auto;
        gap: 16px;
        align-items: end;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #79513e;
        font-size: 13px;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        height: 44px;
        padding: 0 13px;
        border: 1px solid #e5d8ce;
        border-radius: 8px;
        outline: none;
        color: #493326;
        background: #fffdfb;
        font-size: 13px;
        box-sizing: border-box;
        transition: .2s ease;
    }

    .form-control:focus {
        border-color: #bd542f;
        box-shadow: 0 0 0 3px rgba(189, 84, 47, .10);
    }

    .form-control::placeholder {
        color: #b9a99c;
    }

    /* HILANGKAN SPINNER INPUT ANGKA */
    .promotion-number-input::-webkit-inner-spin-button,
    .promotion-number-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .promotion-number-input {
        -moz-appearance: textfield;
        appearance: textfield;
    }

    .btn-add,
    .btn-save,
    .btn-disable,
    .btn-enable {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 0 15px;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-add {
        height: 44px;
        padding: 0 20px;
        background: #bd542f;
        color: white;
        font-size: 13px;
        white-space: nowrap;
    }

    .btn-add:hover {
        background: #a84425;
        transform: translateY(-1px);
    }

    .promotion-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .promotion-table {
        width: 100%;
        border-collapse: collapse;
    }

    .promotion-table th {
        background: #faf7f3;
        color: #79513e;
        font-size: 13px;
        font-weight: 700;
        padding: 16px 18px;
        text-align: left;
        border-bottom: 1px solid #eee4dc;
        white-space: nowrap;
    }

    .promotion-table td {
        padding: 17px 18px;
        border-bottom: 1px solid #f0e8e2;
        color: #493326;
        font-size: 13px;
        vertical-align: middle;
    }

    .promotion-table tbody tr:last-child td {
        border-bottom: none;
    }

    .promotion-table tbody tr:hover {
        background: #fdfaf7;
    }

    .promotion-name {
        font-weight: 600;
        color: #71351f;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-active {
        background: #e5f5e8;
        color: #347a43;
    }

    .status-inactive {
        background: #fee8e5;
        color: #c43e32;
    }

    .btn-save {
        background: #fff0d9;
        color: #a45b13;
    }

    .btn-save:hover {
        background: #f8dfb8;
    }

    .btn-disable {
        background: #fee8e5;
        color: #c43e32;
    }

    .btn-disable:hover {
        background: #fbd5d0;
    }

    .btn-enable {
        background: #e5f5e8;
        color: #347a43;
    }

    .btn-enable:hover {
        background: #d0ebd5;
    }

    .promotion-edit-form,
    .promotion-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 180px;
    }

    .promotion-edit-form .form-control {
        height: 38px;
        font-size: 12px;
    }

    .promotion-actions form {
        width: 100%;
    }

    .promotion-actions button {
        width: 100%;
    }

    .empty-promotion {
        text-align: center;
        padding: 40px !important;
        color: #a18d80 !important;
    }

    .alert-success,
    .alert-error {
        padding: 14px 18px;
        margin-bottom: 20px;
        border-radius: 9px;
        font-size: 13px;
    }

    .alert-success {
        background: #e5f5e8;
        color: #347a43;
    }

    .alert-error {
        background: #fee8e5;
        color: #c43e32;
    }

    .pagination-wrapper {
        padding: 18px 24px;
        border-top: 1px solid #f0e8e2;
    }

    .promotion-note {
        margin-top: 18px;
        color: #927d70;
        font-size: 13px;
        line-height: 1.6;
    }

    /* DARK COFFEE */
    body[data-theme="dark"] .promotion-page {
        background: #1C1917;
    }

    body[data-theme="dark"] .promotion-title,
    body[data-theme="dark"] .promotion-card-title,
    body[data-theme="dark"] .promotion-name {
        color: #F5EDE6;
    }

    body[data-theme="dark"] .promotion-subtitle,
    body[data-theme="dark"] .promotion-note {
        color: #B7A397;
    }

    body[data-theme="dark"] .promotion-card {
        background: #29211D;
        border-color: #594438;
        box-shadow: 0 5px 18px rgba(0, 0, 0, .18);
    }

    body[data-theme="dark"] .promotion-card-header {
        border-bottom-color: #594438;
    }

    body[data-theme="dark"] .form-group label {
        color: #E5C8AF;
    }

    body[data-theme="dark"] .form-control {
        background: #382820;
        color: #F5EDE6;
        border-color: #594438;
    }

    body[data-theme="dark"] .form-control::placeholder {
        color: #A99588;
    }

    body[data-theme="dark"] .form-control:focus {
        border-color: #B77B4B;
        background: #382820;
        box-shadow: 0 0 0 3px rgba(183, 123, 75, .16);
    }

    body[data-theme="dark"] .form-control option {
        background: #382820;
        color: #F5EDE6;
    }

    body[data-theme="dark"] .btn-add {
        background: #805337;
        color: #fff;
    }

    body[data-theme="dark"] .btn-add:hover {
        background: #A8734C;
    }

    body[data-theme="dark"] .promotion-table th {
        background: #382820;
        color: #E5C8AF;
        border-bottom-color: #594438;
    }

    body[data-theme="dark"] .promotion-table td {
        color: #F5EDE6;
        border-bottom-color: #594438;
    }

    body[data-theme="dark"] .promotion-table tbody tr:hover {
        background: #332720;
    }

    body[data-theme="dark"] .status-active,
    body[data-theme="dark"] .btn-enable {
        background: #294333;
        color: #A9D5B2;
    }

    body[data-theme="dark"] .status-inactive,
    body[data-theme="dark"] .btn-disable {
        background: #4A2926;
        color: #F0AAA2;
    }

    body[data-theme="dark"] .btn-save {
        background: #59412C;
        color: #E5C8AF;
    }

    body[data-theme="dark"] .btn-save:hover {
        background: #725337;
    }

    body[data-theme="dark"] .empty-promotion {
        color: #B7A397 !important;
    }

    body[data-theme="dark"] .alert-success {
        background: #294333;
        color: #A9D5B2;
    }

    body[data-theme="dark"] .alert-error {
        background: #4A2926;
        color: #F0AAA2;
    }

    body[data-theme="dark"] .pagination-wrapper {
        border-top-color: #594438;
    }

    /* PERBAIKI WARNA KOLOM INPUT PADA TEMA DARK */
    body[data-theme="dark"] .promotion-page input.form-control,
    body[data-theme="dark"] .promotion-page select.form-control {
        background-color: #382820 !important;
        color: #F5EDE6 !important;
        border: 1px solid #594438 !important;
    }

    body[data-theme="dark"] .promotion-page input.form-control:focus,
    body[data-theme="dark"] .promotion-page select.form-control:focus {
        background-color: #382820 !important;
        border-color: #B77B4B !important;
        box-shadow: 0 0 0 3px rgba(183, 123, 75, .18) !important;
    }

    body[data-theme="dark"] .promotion-page input.form-control::placeholder {
        color: #B7A397 !important;
    }

    body[data-theme="dark"] .promotion-page select.form-control option {
        background-color: #382820;
        color: #F5EDE6;
    }

    /* HILANGKAN TOMBOL PANAH PADA INPUT ANGKA */
    .promotion-page input[type="number"]::-webkit-inner-spin-button,
    .promotion-page input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .promotion-page input[type="number"] {
        -moz-appearance: textfield;
        appearance: textfield;
    }

    /* RESPONSIVE */
    @media (max-width: 1000px) {
        .promotion-form {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 768px) {
        .promotion-page {
            padding: 25px 15px;
        }

        .promotion-form {
            grid-template-columns: 1fr;
        }

        .promotion-table {
            min-width: 850px;
        }
    }
</style>

<div class="promotion-page">
    <div class="promotion-container">

        <div class="promotion-header">
            <h1 class="promotion-title">Promosi dan Diskon</h1>
            <p class="promotion-subtitle">
                Kelola promosi yang tersedia untuk transaksi RUANG SEDUH.
            </p>
        </div>

        {{-- FORM TAMBAH PROMOSI --}}
        <div class="promotion-card">

            <div class="promotion-card-header">
                <h2 class="promotion-card-title">Tambah Promosi</h2>
            </div>

            <form method="POST"
                  action="{{ route('promotions.store') }}"
                  class="promotion-form">

                @csrf

                <div class="form-group">
                    <label for="promotion-name">Nama Promosi</label>

                    <input
                        id="promotion-name"
                        type="text"
                        name="name"
                        class="form-control promotion-name-input"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Diskon Akhir Pekan"
                        maxlength="100"
                        autocomplete="off"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="promotion-type">Jenis Diskon</label>

                    <select id="promotion-type"
                            name="discount_type"
                            class="form-control"
                            required>

                        <option value="nominal" @selected(old('discount_type') === 'nominal')>
                            Nominal (Rp)
                        </option>

                        <option value="percentage" @selected(old('discount_type') === 'percentage')>
                            Persentase (%)
                        </option>

                    </select>
                </div>

                <div class="form-group">
                    <label for="promotion-value">Nilai Diskon</label>

                    <input
                        id="promotion-value"
                        type="number"
                        name="discount_value"
                        class="form-control promotion-number-input"
                        value="{{ old('discount_value') }}"
                        min="0.01"
                        step="0.01"
                        placeholder="Contoh: 10000 atau 10"
                        required
                    >
                </div>

                <button type="submit" class="btn-add">
                    + Tambah Promosi
                </button>

            </form>
        </div>

        {{-- DAFTAR PROMOSI --}}
        <div class="promotion-card">

            <div class="promotion-card-header">
                <h2 class="promotion-card-title">Daftar Promosi</h2>
            </div>

            <div class="promotion-table-wrapper">

                <table class="promotion-table">

                    <thead>
                        <tr>
                            <th style="width: 65px;">No</th>
                            <th>Nama Promosi</th>
                            <th>Jenis Diskon</th>
                            <th>Nilai</th>
                            <th>Status</th>
                            <th style="width: 280px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($promotions as $promotion)

                            <tr>

                                <td>
                                    {{ $promotions->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="promotion-name">
                                        {{ $promotion->name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $promotion->discount_type === 'percentage' ? 'Persentase' : 'Nominal' }}
                                </td>

                                <td>
                                    @if($promotion->discount_type === 'percentage')
                                        {{ number_format((float) $promotion->discount_value, 2, ',', '.') }}%
                                    @else
                                        Rp{{ number_format((float) $promotion->discount_value, 0, ',', '.') }}
                                    @endif
                                </td>

                                <td>
                                    @if($promotion->is_active)
                                        <span class="status-badge status-active">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="status-badge status-inactive">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="promotion-actions">

                                        {{-- FORM EDIT --}}
                                        <form
                                            method="POST"
                                            action="{{ route('promotions.update', $promotion->id) }}"
                                            class="promotion-edit-form"
                                        >

                                            @csrf
                                            @method('PUT')

                                            <input
                                                type="text"
                                                name="name"
                                                class="form-control promotion-name-input"
                                                value="{{ $promotion->name }}"
                                                maxlength="100"
                                                autocomplete="off"
                                                required
                                            >

                                            <select
                                                name="discount_type"
                                                class="form-control"
                                                required
                                            >
                                                <option value="nominal" @selected($promotion->discount_type === 'nominal')>
                                                    Nominal (Rp)
                                                </option>

                                                <option value="percentage" @selected($promotion->discount_type === 'percentage')>
                                                    Persentase (%)
                                                </option>
                                            </select>

                                            <input
                                                type="number"
                                                name="discount_value"
                                                class="form-control promotion-number-input"
                                                value="{{ $promotion->discount_value }}"
                                                min="0.01"
                                                step="0.01"
                                                required
                                            >

                                            <input
                                                type="hidden"
                                                name="is_active"
                                                value="{{ $promotion->is_active ? 1 : 0 }}"
                                            >

                                            <button type="submit" class="btn-save">
                                                Simpan Perubahan
                                            </button>

                                        </form>

                                        {{-- FORM AKTIF / NONAKTIF --}}
                                        <form
                                            method="POST"
                                            action="{{ route('promotions.update', $promotion->id) }}"
                                        >

                                            @csrf
                                            @method('PUT')

                                            <input type="hidden" name="name" value="{{ $promotion->name }}">
                                            <input type="hidden" name="discount_type" value="{{ $promotion->discount_type }}">
                                            <input type="hidden" name="discount_value" value="{{ $promotion->discount_value }}">

                                            <input
                                                type="hidden"
                                                name="is_active"
                                                value="{{ $promotion->is_active ? 0 : 1 }}"
                                            >

                                            @if($promotion->is_active)
                                                <button type="submit" class="btn-disable">
                                                    Nonaktifkan
                                                </button>
                                            @else
                                                <button type="submit" class="btn-enable">
                                                    Aktifkan
                                                </button>
                                            @endif

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-promotion">
                                    Belum ada promosi.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="pagination-wrapper">
                {{ $promotions->links() }}
            </div>

        </div>

        <p class="promotion-note">
            Diskon persentase dibatasi maksimal 100%.
            Promosi nonaktif tidak tersedia untuk transaksi baru.
        </p>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // NAMA PROMOSI HANYA BOLEH HURUF DAN SPASI
    document.querySelectorAll('.promotion-name-input').forEach(function (input) {

        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^\p{L}\s]/gu, '');
        });

    });

    // CEGAH NILAI DISKON BERUBAH KARENA SCROLL MOUSE
    document.querySelectorAll('.promotion-number-input').forEach(function (input) {

        input.addEventListener('wheel', function (event) {
            event.preventDefault();
        }, { passive: false });

    });

});
</script>

@endsection