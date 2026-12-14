@extends('layouts.app')

@section('content')

<style>
    .expense-page {
        min-height: calc(100vh - 70px);
        background: #faf6f1;
        padding: 35px 45px;
    }

    .expense-container {
        max-width: 1250px;
        margin: 0 auto;
    }

    .expense-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
    }

    .expense-title {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        color: #6b3828;
    }

    .expense-subtitle {
        margin-top: 8px;
        color: #92796d;
        font-size: 15px;
    }

    .btn-add-expense {
        min-height: 46px;
        padding: 0 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #e87845;
        color: #fff;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-add-expense:hover {
        background: #d96332;
        transform: translateY(-1px);
    }

    .expense-card {
        background: #fff;
        border-radius: 15px;
        border: 1px solid #eee4dc;
        box-shadow: 0 5px 18px rgba(92, 54, 35, .05);
        overflow: hidden;
    }

    .expense-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 22px 26px;
        border-bottom: 1px solid #f0e8e2;
    }

    .expense-card-title {
        margin: 0;
        font-size: 19px;
        font-weight: 700;
        color: #71351f;
    }

    .expense-count {
        color: #927d70;
        font-size: 14px;
        white-space: nowrap;
    }

    .expense-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .expense-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .expense-table th {
        background: #faf7f3;
        color: #79513e;
        font-size: 13px;
        font-weight: 700;
        padding: 16px 18px;
        border-bottom: 1px solid #eee4dc;
        text-align: left;
        white-space: nowrap;
    }

    .expense-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f0e8e2;
        color: #493326;
        font-size: 13px;
        vertical-align: middle;
    }

    .expense-table tbody tr:last-child td {
        border-bottom: none;
    }

    .expense-table tbody tr:hover {
        background: #fdfaf7;
    }

    .col-no {
        width: 60px;
        text-align: center !important;
    }

    .col-date {
        width: 125px;
        white-space: nowrap;
    }

    .col-category {
        width: 160px;
    }

    .col-description {
        min-width: 200px;
    }

    .col-amount {
        width: 150px;
        text-align: right !important;
        white-space: nowrap;
    }

    .col-user {
        width: 140px;
    }

    .col-action {
        width: 150px;
        text-align: center !important;
    }

    .expense-number {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #fff0e8;
        color: #bd542f;
        font-weight: 700;
    }

    .category-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        background: #f5ede6;
        color: #79513e;
        font-size: 12px;
        font-weight: 600;
    }

    .expense-description {
        font-weight: 600;
        color: #71351f;
    }

    .expense-notes {
        display: block;
        margin-top: 5px;
        color: #a18d80;
        font-size: 12px;
    }

    .expense-amount {
        font-weight: 700;
        color: #71351f;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }

    .btn-edit,
    .btn-delete {
        height: 35px;
        padding: 0 13px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-edit {
        background: #fff0d9;
        color: #a45b13;
    }

    .btn-delete {
        background: #fee8e5;
        color: #c43e32;
    }

    .empty-expense {
        text-align: center !important;
        padding: 50px 20px !important;
        color: #a18d80 !important;
    }

    .expense-pagination {
        padding: 18px 24px;
        border-top: 1px solid #f0e8e2;
    }

    .delete-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(41, 37, 36, .55);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .delete-modal {
        width: 100%;
        max-width: 420px;
        background: #fff;
        border-radius: 16px;
        padding: 28px;
        text-align: center;
        box-shadow: 0 15px 45px rgba(0, 0, 0, .18);
    }

    .delete-modal-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #fee8e5;
        color: #c43e32;
        font-size: 30px;
        font-weight: 700;
    }

    .delete-modal-title {
        margin: 0 0 10px;
        color: #71351f;
        font-size: 21px;
        font-weight: 700;
    }

    .delete-modal-text {
        color: #927d70;
        font-size: 14px;
        line-height: 1.6;
    }

    .delete-modal-text strong {
        color: #71351f;
    }

    .delete-modal-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-cancel-delete,
    .btn-confirm-delete {
        height: 42px;
        padding: 0 20px;
        border-radius: 8px;
        border: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-cancel-delete {
        background: #f3eee9;
        color: #79513e;
    }

    .btn-confirm-delete {
        background: #bd542f;
        color: white;
    }

    @media (max-width: 768px) {
        .expense-page {
            padding: 25px 15px;
        }

        .expense-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .expense-title {
            font-size: 25px;
        }

        .expense-card-header {
            padding: 18px;
        }

        .delete-modal {
            padding: 24px 20px;
        }
    }

    /* ==============================
   DARK COFFEE - DAFTAR PENGELUARAN
============================== */

body[data-theme="dark"] .expense-page {
    background: #1C1917;
}

body[data-theme="dark"] .expense-title,
body[data-theme="dark"] .expense-card-title,
body[data-theme="dark"] .expense-description,
body[data-theme="dark"] .expense-amount {
    color: #F5EDE6;
}

body[data-theme="dark"] .expense-subtitle,
body[data-theme="dark"] .expense-count,
body[data-theme="dark"] .expense-notes {
    color: #B7A397;
}

body[data-theme="dark"] .btn-add-expense {
    background: linear-gradient(135deg, #805337, #A8734C);
    color: #FFF;
}

body[data-theme="dark"] .btn-add-expense:hover {
    background: #A8734C;
}

body[data-theme="dark"] .expense-card {
    background: #29211D;
    border-color: #594438;
    box-shadow: 0 5px 18px rgba(0, 0, 0, .2);
}

body[data-theme="dark"] .expense-card-header {
    border-bottom-color: #594438;
}

body[data-theme="dark"] .expense-table th {
    background: #382820;
    color: #E5C8AF;
    border-bottom-color: #594438;
}

body[data-theme="dark"] .expense-table td {
    color: #F5EDE6;
    border-bottom-color: #594438;
}

body[data-theme="dark"] .expense-table tbody tr:hover {
    background: #382820;
}

body[data-theme="dark"] .expense-number {
    background: #594438;
    color: #E5C8AF;
}

body[data-theme="dark"] .category-badge {
    background: #594438;
    color: #E5C8AF;
}

body[data-theme="dark"] .btn-edit {
    background: #594438;
    color: #F0C99F;
}

body[data-theme="dark"] .btn-delete {
    background: #56302B;
    color: #FFB4A9;
}

body[data-theme="dark"] .empty-expense {
    color: #B7A397 !important;
}

body[data-theme="dark"] .expense-pagination {
    border-top-color: #594438;
}

/* Pagination */
body[data-theme="dark"] .expense-pagination nav span,
body[data-theme="dark"] .expense-pagination nav a {
    background: #382820;
    border-color: #594438;
    color: #E5C8AF;
}

body[data-theme="dark"] .expense-pagination nav span[aria-current="page"] span {
    background: #805337;
    border-color: #805337;
    color: #FFF;
}

/* Notifikasi */
body[data-theme="dark"] .expense-page div[style*="background: #e8f5e9"] {
    background: #26382C !important;
    color: #A8D5B0 !important;
}

body[data-theme="dark"] .expense-page div[style*="background: #fee8e5"] {
    background: #56302B !important;
    color: #FFB4A9 !important;
}

/* Modal hapus */
body[data-theme="dark"] main > .delete-modal-overlay {
    background: rgba(41, 33, 29, 0.45) !important;
}

body[data-theme="dark"] .delete-modal {
    background: #29211D;
    border: 1px solid #594438;
    box-shadow: 0 15px 45px rgba(0, 0, 0, .4);
}

body[data-theme="dark"] .delete-modal-icon {
    background: #56302B;
    color: #FFB4A9;
}

body[data-theme="dark"] .delete-modal-title,
body[data-theme="dark"] .delete-modal-text strong {
    color: #F5EDE6;
}

body[data-theme="dark"] .delete-modal-text {
    color: #B7A397;
}

body[data-theme="dark"] .btn-cancel-delete {
    background: #382820;
    color: #E5C8AF;
}

body[data-theme="dark"] .btn-confirm-delete {
    background: #805337;
    color: #FFF;
}
</style>

<div class="expense-page">
    <div class="expense-container">

        <div class="expense-header">
            <div>
                <h1 class="expense-title">Data Pengeluaran</h1>
                <p class="expense-subtitle">
                    Kelola dan pantau pengeluaran RUANG SEDUH.
                </p>
            </div>

            <a href="{{ route('expenses.create') }}" class="btn-add-expense">
                + Tambah Pengeluaran
            </a>
        </div>

        <div class="expense-card">

            <div class="expense-card-header">
                <h2 class="expense-card-title">Daftar Pengeluaran</h2>

                <span class="expense-count">
                    {{ $expenses->total() }} pengeluaran
                </span>
            </div>

            <div class="expense-table-wrapper">
                <table class="expense-table">
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th class="col-date">Tanggal</th>
                            <th class="col-category">Kategori</th>
                            <th class="col-description">Deskripsi</th>
                            <th class="col-amount">Nominal</th>
                            <th class="col-user">Dicatat Oleh</th>
                            <th class="col-action">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr>
                                <td class="col-no">
                                    <span class="expense-number">
                                        {{ $expenses->firstItem() + $loop->index }}
                                    </span>
                                </td>

                                <td class="col-date">
                                    {{ $expense->expense_date->format('d/m/Y') }}
                                </td>

                                <td class="col-category">
                                    <span class="category-badge">
                                        {{ $expense->category }}
                                    </span>
                                </td>

                                <td class="col-description">
                                    <span class="expense-description">
                                        {{ $expense->description }}
                                    </span>

                                    @if ($expense->notes)
                                        <span class="expense-notes">
                                            {{ $expense->notes }}
                                        </span>
                                    @endif
                                </td>

                                <td class="col-amount">
                                    <span class="expense-amount">
                                        Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td class="col-user">
                                    {{ $expense->user?->name ?? '-' }}
                                </td>

                                <td class="col-action">
                                    <div class="action-buttons">
                                        <a
                                            href="{{ route('expenses.edit', $expense) }}"
                                            class="btn-edit"
                                        >
                                            Edit
                                        </a>

                                        <button
                                            type="button"
                                            class="btn-delete"
                                            onclick="openExpenseDeleteModal(this)"
                                            data-delete-url="{{ route('expenses.destroy', $expense) }}"
                                            data-expense-description="{{ $expense->description }}"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-expense">
                                    Belum ada data pengeluaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="expense-pagination">
                {{ $expenses->links() }}
            </div>

        </div>
    </div>
</div>

<div
    id="expenseDeleteModal"
    class="delete-modal-overlay"
    role="dialog"
    aria-modal="true"
    aria-labelledby="expenseDeleteTitle"
>
    <div class="delete-modal">

        <div class="delete-modal-icon">!</div>

        <h2 class="delete-modal-title" id="expenseDeleteTitle">
            Hapus Pengeluaran?
        </h2>

        <p class="delete-modal-text">
            Apakah Anda yakin ingin menghapus pengeluaran
            <strong id="deleteExpenseDescription"></strong>?
        </p>

        <div class="delete-modal-actions">
            <button
                type="button"
                class="btn-cancel-delete"
                onclick="closeExpenseDeleteModal()"
            >
                Batal
            </button>

            <form id="deleteExpenseForm" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn-confirm-delete">
                    Ya, Hapus
                </button>
            </form>
        </div>

    </div>
</div>

<script>
    function openExpenseDeleteModal(button) {
        const modal = document.getElementById('expenseDeleteModal');
        const form = document.getElementById('deleteExpenseForm');
        const description = document.getElementById('deleteExpenseDescription');

        form.action = button.dataset.deleteUrl;
        description.textContent = button.dataset.expenseDescription;

        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeExpenseDeleteModal() {
        document.getElementById('expenseDeleteModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    document.getElementById('expenseDeleteModal').addEventListener('click', function (event) {
        if (event.target === this) {
            closeExpenseDeleteModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeExpenseDeleteModal();
        }
    });
</script>

@endsection