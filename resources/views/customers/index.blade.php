@extends('layouts.app')

@section('content')

<style>
    .customer-page {
        min-height: calc(100vh - 70px);
        background: #f8f5f1;
        padding: 35px 45px;
    }

    .customer-container {
        max-width: 1350px;
        margin: 0 auto;
    }

    .customer-header {
        margin-bottom: 28px;
    }

    .customer-title {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        color: #71351f;
    }

    .customer-subtitle {
        margin-top: 8px;
        color: #927d70;
        font-size: 15px;
    }

    .customer-header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .customer-add-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 18px;
        background: #71351f;
        color: white;
        border-radius: 9px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: background .2s;
    }

    .customer-add-button:hover {
        background: #542715;
    }

    .customer-card {
        background: white;
        border-radius: 15px;
        border: 1px solid #eee4dc;
        box-shadow: 0 5px 18px rgba(92, 54, 35, .05);
        overflow: hidden;
    }

    .customer-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 22px 26px;
        border-bottom: 1px solid #f0e8e2;
    }

    .customer-card-title {
        margin: 0;
        font-size: 19px;
        font-weight: 700;
        color: #71351f;
    }

    .customer-count {
        color: #927d70;
        font-size: 14px;
    }

    .customer-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .customer-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .customer-table th {
        background: #faf7f3;
        color: #79513e;
        font-size: 13px;
        font-weight: 700;
        padding: 17px 18px;
        border-bottom: 1px solid #eee4dc;
        text-align: left;
        white-space: nowrap;
    }

    .customer-table td {
        padding: 17px 18px;
        border-bottom: 1px solid #f0e8e2;
        color: #493326;
        font-size: 14px;
        vertical-align: middle;
    }

    .customer-table tbody tr:last-child td {
        border-bottom: none;
    }

    .customer-table tbody tr:hover {
        background: #fdfaf7;
    }

    .col-no {
        width: 65px;
        text-align: center !important;
    }

    .col-name {
        min-width: 170px;
    }

    .col-phone {
        min-width: 140px;
    }

    .col-member {
        min-width: 140px;
    }

    .col-status {
        width: 120px;
        text-align: center !important;
    }

    .col-points {
        width: 110px;
        text-align: center !important;
    }

    .number-badge {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #fff0e8;
        color: #bd542f;
        font-weight: 700;
    }

    .customer-name {
        font-weight: 600;
        color: #71351f;
    }

    .customer-phone,
    .customer-member-number {
        color: #795f50;
    }

    .status-badge {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-member {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .status-regular {
        background: #f3eee9;
        color: #79513e;
    }

    .customer-points {
        font-weight: 700;
        color: #a45b13;
    }

    .col-action {
        min-width: 170px;
        text-align: center !important;
    }

    .customer-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 7px;
    }

    .customer-edit-button,
    .customer-delete-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 8px 11px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .customer-edit-button {
        background: #fff0e8;
        color: #a34d2c;
    }

    .customer-edit-button:hover {
        background: #f8dfd1;
    }

    .customer-delete-button {
        background: #fee8e5;
        color: #c43e32;
    }

    .customer-delete-button:hover {
        background: #fbd2cd;
    }

    .empty-customer {
        text-align: center !important;
        padding: 55px 20px !important;
        color: #a18d80 !important;
    }

    .customer-pagination {
        padding: 18px 24px;
        border-top: 1px solid #f0e8e2;
    }

    @media (max-width: 768px) {
        .customer-page {
            padding: 25px 15px;
        }

        .customer-header {
            margin-bottom: 20px;
        }

        .customer-card-header {
            padding: 18px;
        }
    }

    /* DARK THEME */

    body[data-theme="dark"] .customer-page {
        background: #1C1917 !important;
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .customer-title,
    body[data-theme="dark"] .customer-card-title,
    body[data-theme="dark"] .customer-name {
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .customer-subtitle,
    body[data-theme="dark"] .customer-count,
    body[data-theme="dark"] .customer-phone,
    body[data-theme="dark"] .customer-member-number {
        color: #C2ADA0 !important;
    }

    body[data-theme="dark"] .customer-card {
        background: #29211D !important;
        border-color: #4B3A30 !important;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .18) !important;
    }

    body[data-theme="dark"] .customer-card-header {
        border-bottom-color: #4B3A30 !important;
    }

    body[data-theme="dark"] .customer-table th {
        background: #342922 !important;
        color: #D6A16E !important;
        border-bottom-color: #4B3A30 !important;
    }

    body[data-theme="dark"] .customer-table td {
        color: #F5EDE6 !important;
        border-bottom-color: #4B3A30 !important;
    }

    body[data-theme="dark"] .customer-table tbody tr:hover {
        background: #3A2D25 !important;
    }

    body[data-theme="dark"] .number-badge {
        background: #49352A !important;
        color: #D6A16E !important;
    }

    body[data-theme="dark"] .customer-points {
        color: #D6A16E !important;
    }

    body[data-theme="dark"] .status-member {
        background: #244A35 !important;
        color: #A7E0B5 !important;
    }

    body[data-theme="dark"] .status-regular {
        background: #49352A !important;
        color: #D6C0AE !important;
    }

    body[data-theme="dark"] .customer-add-button {
        background: #B77B4B !important;
        color: #FFFFFF !important;
    }

    body[data-theme="dark"] .customer-add-button:hover {
        background: #98623D !important;
    }

    body[data-theme="dark"] .customer-edit-button {
        background: #49352A !important;
        color: #E8C3A3 !important;
    }

    body[data-theme="dark"] .customer-edit-button:hover {
        background: #5A4030 !important;
    }

    body[data-theme="dark"] .customer-delete-button {
        background: #542D29 !important;
        color: #F5B8AE !important;
    }

    body[data-theme="dark"] .customer-delete-button:hover {
        background: #713B35 !important;
    }

    body[data-theme="dark"] .customer-edit-button[style] {
        background: #49352A !important;
        color: #E8C3A3 !important;
    }

    body[data-theme="dark"] .empty-customer {
        color: #C2ADA0 !important;
    }

    body[data-theme="dark"] .customer-pagination {
        border-top-color: #4B3A30 !important;
    }

    body[data-theme="dark"] .customer-pagination nav a,
    body[data-theme="dark"] .customer-pagination nav span {
        background: #342922 !important;
        color: #F5EDE6 !important;
        border-color: #684332 !important;
    }

    body[data-theme="dark"] .customer-pagination nav [aria-current="page"] span {
        background: #B77B4B !important;
        color: #FFFFFF !important;
    }

    /* SWEETALERT DARK THEME */

    body[data-theme="dark"] .swal2-popup {
        background: #29211D !important;
        color: #F5EDE6 !important;
        border: 1px solid #4B3A30 !important;
        border-radius: 14px !important;
        box-shadow: 0 15px 45px rgba(0, 0, 0, .4) !important;
    }

    body[data-theme="dark"] .swal2-title {
        color: #F5EDE6 !important;
        font-size: 23px !important;
        font-weight: 700 !important;
    }

    body[data-theme="dark"] .swal2-html-container {
        color: #C2ADA0 !important;
        font-size: 14px !important;
        line-height: 1.6 !important;
    }

    body[data-theme="dark"] .swal2-icon.swal2-warning {
        color: #D6A16E !important;
        border-color: #D6A16E !important;
    }

    body[data-theme="dark"] .swal2-icon.swal2-question {
        color: #D6A16E !important;
        border-color: #D6A16E !important;
    }

    body[data-theme="dark"] .swal2-actions button {
        border-radius: 8px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        padding: 10px 20px !important;
        box-shadow: none !important;
    }

    body[data-theme="dark"] .swal2-styled.swal2-confirm {
        background: #B77B4B !important;
        color: #FFFFFF !important;
    }

    body[data-theme="dark"] .swal2-styled.swal2-confirm:hover {
        background: #98623D !important;
    }

    body[data-theme="dark"] .swal2-styled.swal2-cancel {
        background: #49352A !important;
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .swal2-styled.swal2-cancel:hover {
        background: #5A4030 !important;
    }

    body[data-theme="dark"] .swal2-backdrop-show {
        background: rgba(0, 0, 0, .72) !important;
    }
</style>

<div class="customer-page">
    <div class="customer-container">

        <div class="customer-header">
            <div class="customer-header-actions">
                <div>
                    <h1 class="customer-title">Data Pelanggan</h1>

                    <p class="customer-subtitle">
                        Kelola data pelanggan dan keanggotaan RUANG SEDUH.
                    </p>
                </div>

                <a href="{{ route('customers.create') }}" class="customer-add-button">
                    <span>+</span>
                    Tambah Pelanggan
                </a>
            </div>
        </div>

        <div class="customer-card">

            <div class="customer-card-header">
                <h2 class="customer-card-title">
                    Daftar Pelanggan
                </h2>

                <span class="customer-count">
                    {{ $customers->total() }} pelanggan
                </span>
            </div>

            <div class="customer-table-wrapper">
                <table class="customer-table">

                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th class="col-name">Nama Pelanggan</th>
                            <th class="col-phone">Nomor Telepon</th>
                            <th class="col-member">Nomor Member</th>
                            <th class="col-status">Status</th>
                            <th class="col-points">Saldo Poin</th>
                            <th class="col-action">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td class="col-no">
                                    <span class="number-badge">
                                        {{ $customers->firstItem() + $loop->index }}
                                    </span>
                                </td>

                                <td>
                                    <span class="customer-name">
                                        {{ $customer->name }}
                                    </span>
                                </td>

                                <td>
                                    <span class="customer-phone">
                                        {{ $customer->phone ?: '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="customer-member-number">
                                        {{ $customer->member_number ?: '-' }}
                                    </span>
                                </td>

                                <td class="col-status">
                                    @if ($customer->is_member)
                                        <span class="status-badge status-member">
                                            Member
                                        </span>
                                    @else
                                        <span class="status-badge status-regular">
                                            Reguler
                                        </span>
                                    @endif
                                </td>

                                <td class="col-points">
                                    <span class="customer-points">
                                        {{ number_format($customer->points_balance, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td class="col-action">
                                    <div class="customer-actions">

                                        @if ($customer->is_member)
                                            <a href="{{ route('customers.show', $customer->id) }}"
                                                class="customer-edit-button">
                                                Riwayat Poin
                                            </a>
                                        @endif

                                        <a href="{{ route('customers.edit', $customer->id) }}"
                                            class="customer-edit-button">
                                            Edit
                                        </a>

                                        @if (!$customer->is_member)
                                            <form action="{{ route('customers.activate-member', $customer->id) }}"
                                                method="POST"
                                                class="activate-member-form"
                                                data-customer="{{ $customer->name }}">
                                                @csrf

                                                <button type="submit"
                                                    class="customer-edit-button"
                                                    style="border: none; cursor: pointer; background: #e8f5e9; color: #2e7d32;">
                                                    Aktivasi Member
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('customers.destroy', $customer->id) }}"
                                            method="POST"
                                            class="delete-customer-form"
                                            data-customer="{{ $customer->name }}">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="customer-delete-button">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-customer">
                                    Belum ada data pelanggan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if ($customers->hasPages())
                <div class="customer-pagination">
                    {{ $customers->links() }}
                </div>
            @endif

        </div>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // KONFIRMASI AKTIVASI MEMBER
    document.querySelectorAll('.activate-member-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                alert('SweetAlert2 belum berhasil dimuat.');
                return;
            }

            Swal.fire({
                title: 'Aktivasi Member?',
                text: 'Apakah Anda yakin ingin mengaktifkan pelanggan ini menjadi Member RUANG SEDUH?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Aktifkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#B77B4B',
                cancelButtonColor: '#49352A',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // KONFIRMASI HAPUS PELANGGAN
    document.querySelectorAll('.delete-customer-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const customerName = form.dataset.customer || 'pelanggan ini';

            if (typeof Swal === 'undefined') {
                alert('SweetAlert2 belum berhasil dimuat.');
                return;
            }

            Swal.fire({
                title: 'Hapus Pelanggan?',
                text: 'Data pelanggan "' + customerName + '" akan dihapus. Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#B77B4B',
                cancelButtonColor: '#49352A',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

});
</script>
@endpush

@endsection