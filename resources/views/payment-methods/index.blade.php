@extends('layouts.app')

@section('content')

<style>
    /* =========================
       HALAMAN METODE PEMBAYARAN
    ========================= */

    .payment-page {
        min-height: calc(100vh - 70px);
        background: #F7F1E8;
        padding: 35px 45px;
        box-sizing: border-box;
    }

    .payment-container {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
    }

    /* HEADER */

    .payment-header {
        margin-bottom: 28px;
    }

    .payment-title {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        color: #352820;
    }

    .payment-subtitle {
        margin-top: 8px;
        color: #927D70;
        font-size: 14px;
    }

    /* CARD */

    .payment-card {
        background: #FFFFFF;
        border-radius: 15px;
        border: 1px solid #E8DCCF;
        box-shadow: 0 5px 18px rgba(56, 37, 29, .06);
        overflow: hidden;
        margin-bottom: 25px;
    }

    .payment-card-header {
        padding: 21px 25px;
        border-bottom: 1px solid #E8DCCF;
    }

    .payment-card-title {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #352820;
    }

    /* FORM TAMBAH */

    .payment-form {
        padding: 25px;
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 18px;
        align-items: end;
    }

    .form-group label {
        display: block;
        margin-bottom: 9px;
        color: #684332;
        font-size: 13px;
        font-weight: 600;
    }

    .form-control {
        display: block;
        width: 100%;
        height: 44px;
        padding: 0 13px;
        border: 1px solid #E8DCCF;
        border-radius: 8px;
        outline: none;
        color: #352820;
        background: #FFFFFF;
        font-family: inherit;
        font-size: 13px;
        box-sizing: border-box;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #B77B4B;
        box-shadow: 0 0 0 3px rgba(183, 123, 75, .13);
    }

    .form-control::placeholder {
        color: #B5A298;
    }

    /* TOMBOL TAMBAH */

    .btn-add {
        height: 44px;
        padding: 0 21px;
        background: #B77B4B;
        color: #FFFFFF;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-add:hover {
        background: #94613B;
        transform: translateY(-1px);
    }

    /* TABEL */

    .payment-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .payment-table {
        width: 100%;
        border-collapse: collapse;
    }

    .payment-table th {
        background: #F7F1E8;
        color: #684332;
        font-size: 13px;
        font-weight: 700;
        padding: 16px 20px;
        text-align: left;
        border-bottom: 1px solid #E8DCCF;
        white-space: nowrap;
    }

    .payment-table td {
        padding: 17px 20px;
        border-bottom: 1px solid #F0E7DF;
        color: #49352C;
        font-size: 13px;
        vertical-align: middle;
    }

    .payment-table tbody tr {
        transition: background .2s;
    }

    .payment-table tbody tr:hover {
        background: #FCF9F5;
    }

    .payment-table tbody tr:last-child td {
        border-bottom: none;
    }

    .payment-name {
        font-weight: 700;
        color: #352820;
    }

    .payment-code {
        color: #927D70;
        font-family: monospace;
        font-size: 13px;
    }

    /* STATUS */

    .status-badge {
        display: inline-block;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-active {
        background: #E5F5E8;
        color: #347A43;
    }

    .status-inactive {
        background: #FEE8E5;
        color: #C43E32;
    }

    /* FORM EDIT */

    .payment-edit-form {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
        min-width: 180px;
    }

    .payment-edit-form .form-control {
        height: 38px;
        font-size: 12px;
    }

    /* AKSI */

    .payment-actions {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 180px;
        max-width: 210px;
    }

    .btn-save,
    .btn-disable {
        width: 100%;
        min-height: 36px;
        padding: 8px 12px;
        border: none;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-save {
        background: #E8DCCF;
        color: #684332;
    }

    .btn-save:hover {
        background: #D9C5B3;
    }

    .btn-disable {
        background: #FEE8E5;
        color: #C43E32;
    }

    .btn-disable:hover {
        background: #FBD4CF;
    }

    .btn-enable {
        background: #E5F5E8;
        color: #347A43;
    }

    .btn-enable:hover {
        background: #CDEBD3;
    }

    /* DATA KOSONG */

    .empty-payment {
        text-align: center;
        padding: 40px !important;
        color: #927D70 !important;
    }

    /* ALERT */

    .alert-success,
    .alert-error {
        padding: 14px 18px;
        margin-bottom: 20px;
        border-radius: 9px;
        font-size: 13px;
    }

    .alert-success {
        background: #E5F5E8;
        color: #347A43;
    }

    .alert-error {
        background: #FEE8E5;
        color: #C43E32;
    }

    /* CATATAN */

    .payment-note {
        margin-top: 18px;
        color: #927D70;
        font-size: 13px;
        line-height: 1.6;
    }

    /* PAGINATION */

    .pagination-wrapper {
        padding: 18px 24px;
        border-top: 1px solid #E8DCCF;
    }

    /* =========================
       DARK COFFEE
    ========================= */

    body[data-theme="dark"] .payment-page {
        background: #1C1917;
    }

    body[data-theme="dark"] .payment-title,
    body[data-theme="dark"] .payment-card-title,
    body[data-theme="dark"] .payment-name {
        color: #F5EDE6;
    }

    body[data-theme="dark"] .payment-subtitle,
    body[data-theme="dark"] .payment-note {
        color: #B7A397;
    }

    body[data-theme="dark"] .payment-card {
        background: #29211D;
        border-color: #594438;
        box-shadow: 0 5px 18px rgba(0, 0, 0, .18);
    }

    body[data-theme="dark"] .payment-card-header {
        border-bottom-color: #594438;
    }

    body[data-theme="dark"] .form-group label {
        color: #E5C8AF;
    }

    /* INPUT DARK */

    body[data-theme="dark"] .form-control {
        background: #382820 !important;
        color: #F5EDE6 !important;
        border-color: #594438;
        color-scheme: dark;
    }

    body[data-theme="dark"] .form-control::placeholder {
        color: #A99588;
    }

    body[data-theme="dark"] .form-control:focus {
        background: #382820 !important;
        color: #F5EDE6 !important;
        border-color: #B77B4B;
        box-shadow: 0 0 0 3px rgba(183, 123, 75, .16);
    }

    /* MENCEGAH WARNA BIRU AUTOFILL CHROME */

    body[data-theme="dark"] .form-control:-webkit-autofill,
    body[data-theme="dark"] .form-control:-webkit-autofill:hover,
    body[data-theme="dark"] .form-control:-webkit-autofill:focus {
        -webkit-text-fill-color: #F5EDE6 !important;
        -webkit-box-shadow: 0 0 0 1000px #382820 inset !important;
        box-shadow: 0 0 0 1000px #382820 inset !important;
        caret-color: #F5EDE6;
        border-color: #594438;
    }

    /* TOMBOL DARK */

    body[data-theme="dark"] .btn-add {
        background: #805337;
        color: #FFFFFF;
    }

    body[data-theme="dark"] .btn-add:hover {
        background: #A8734C;
    }

    /* TABEL DARK */

    body[data-theme="dark"] .payment-table th {
        background: #382820;
        color: #E5C8AF;
        border-bottom-color: #594438;
    }

    body[data-theme="dark"] .payment-table td {
        color: #F5EDE6;
        border-bottom-color: #594438;
    }

    body[data-theme="dark"] .payment-table tbody tr:hover {
        background: #382820;
    }

    body[data-theme="dark"] .payment-code {
        color: #B7A397;
    }

    /* STATUS DARK */

    body[data-theme="dark"] .status-active {
        background: #294333;
        color: #A9D5B2;
    }

    body[data-theme="dark"] .status-inactive {
        background: #4A2926;
        color: #F0AAA2;
    }

    /* TOMBOL AKSI DARK */

    body[data-theme="dark"] .btn-save {
        background: #59412C;
        color: #E5C8AF;
    }

    body[data-theme="dark"] .btn-save:hover {
        background: #705239;
    }

    body[data-theme="dark"] .btn-disable {
        background: #4A2926;
        color: #F0AAA2;
    }

    body[data-theme="dark"] .btn-disable:hover {
        background: #63342F;
    }

    body[data-theme="dark"] .btn-enable {
        background: #294333;
        color: #A9D5B2;
    }

    body[data-theme="dark"] .btn-enable:hover {
        background: #355840;
    }

    body[data-theme="dark"] .empty-payment {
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

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 900px) {
        .payment-page {
            padding: 25px 20px;
        }

        .payment-form {
            grid-template-columns: 1fr 1fr;
        }

        .payment-form .btn-add {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 600px) {
        .payment-page {
            padding: 22px 14px;
        }

        .payment-title {
            font-size: 24px;
        }

        .payment-form {
            grid-template-columns: 1fr;
            padding: 20px;
        }

        .payment-form .btn-add {
            grid-column: auto;
            width: 100%;
        }

        .payment-card-header {
            padding: 18px 20px;
        }

        .payment-table {
            min-width: 850px;
        }
    }
</style>


<div class="payment-page">

    <div class="payment-container">

        {{-- HEADER --}}

        <div class="payment-header">

            <h1 class="payment-title">
                Metode Pembayaran
            </h1>

            <p class="payment-subtitle">
                Kelola pilihan metode pembayaran untuk transaksi RUANG SEDUH.
            </p>

        </div>

        {{-- FORM TAMBAH --}}

        <div class="payment-card">

            <div class="payment-card-header">

                <h2 class="payment-card-title">
                    Tambah Metode Pembayaran
                </h2>

            </div>

            <form
                method="POST"
                action="{{ route('payment-methods.store') }}"
                class="payment-form"
            >

                @csrf

                <div class="form-group">

                    <label>
                        Nama Metode
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Contoh: QRIS"
                        value="{{ old('name') }}"
                        maxlength="100"
                        autocomplete="off"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>
                        Kode Metode
                    </label>

                    <input
                        type="text"
                        name="code"
                        class="form-control"
                        placeholder="Contoh: qris"
                        value="{{ old('code') }}"
                        maxlength="100"
                        pattern="[A-Za-z_-]+"
                        autocomplete="off"
                        required
                    >

                </div>

                <button type="submit" class="btn-add">
                    + Tambah Metode
                </button>

            </form>

        </div>


        {{-- DAFTAR METODE --}}

        <div class="payment-card">

            <div class="payment-card-header">

                <h2 class="payment-card-title">
                    Daftar Metode Pembayaran
                </h2>

            </div>

            <div class="payment-table-wrapper">

                <table class="payment-table">

                    <thead>

                        <tr>
                            <th style="width: 65px;">No</th>
                            <th>Nama Metode</th>
                            <th>Kode</th>
                            <th>Status</th>
                            <th style="width: 240px;">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($paymentMethods as $method)

                            <tr>

                                <td>
                                    {{ $paymentMethods->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="payment-name">
                                        {{ $method->name }}
                                    </span>
                                </td>

                                <td>
                                    <span class="payment-code">
                                        {{ $method->code }}
                                    </span>
                                </td>

                                <td>

                                    @if($method->is_active)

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

                                    <div class="payment-actions">

                                        {{-- EDIT --}}

                                        <form
                                            method="POST"
                                            action="{{ route('payment-methods.update', $method->id) }}"
                                            class="payment-edit-form"
                                        >

                                            @csrf
                                            @method('PUT')

                                            <input
                                                type="text"
                                                name="name"
                                                class="form-control"
                                                value="{{ $method->name }}"
                                                maxlength="100"
                                                required
                                            >

                                            <input
                                                type="text"
                                                name="code"
                                                class="form-control"
                                                value="{{ $method->code }}"
                                                maxlength="100"
                                                pattern="[A-Za-z0-9_-]+"
                                                required
                                            >

                                            <input
                                                type="hidden"
                                                name="is_active"
                                                value="{{ $method->is_active ? 1 : 0 }}"
                                            >

                                            <button type="submit" class="btn-save">
                                                Simpan Perubahan
                                            </button>

                                        </form>


                                        {{-- AKTIF / NONAKTIF --}}

                                        <form
                                            method="POST"
                                            action="{{ route('payment-methods.update', $method->id) }}"
                                        >

                                            @csrf
                                            @method('PUT')

                                            <input
                                                type="hidden"
                                                name="name"
                                                value="{{ $method->name }}"
                                            >

                                            <input
                                                type="hidden"
                                                name="code"
                                                value="{{ $method->code }}"
                                            >

                                            <input
                                                type="hidden"
                                                name="is_active"
                                                value="{{ $method->is_active ? 0 : 1 }}"
                                            >

                                            @if($method->is_active)

                                                <button type="submit" class="btn-disable">
                                                    Nonaktifkan
                                                </button>

                                            @else

                                                <button type="submit" class="btn-save btn-enable">
                                                    Aktifkan
                                                </button>

                                            @endif

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="empty-payment">
                                    Belum ada metode pembayaran.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="pagination-wrapper">
                {{ $paymentMethods->links() }}
            </div>

        </div>


        {{-- CATATAN --}}

        <p class="payment-note">
            Catatan: Metode yang dinonaktifkan tidak akan tersedia untuk
            transaksi baru. Riwayat transaksi sebelumnya tetap tersimpan.
        </p>

    </div>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Nama metode hanya boleh huruf dan spasi
    document.querySelectorAll('input[name="name"]').forEach(function (input) {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^\p{L}\s]/gu, '');
        });
    });

    // Kode metode hanya boleh huruf, underscore, dan tanda hubung
    document.querySelectorAll('input[name="code"]').forEach(function (input) {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^A-Za-z_-]/g, '');
        });
    });

});
</script>
@endsection