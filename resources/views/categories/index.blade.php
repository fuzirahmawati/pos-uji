@extends('layouts.app')

@section('content')

<style>
    /* ==============================
       HALAMAN KATEGORI - LOKA RASA
    ============================== */

    .category-page {
        min-height: calc(100vh - 70px);
        background: #f8f5f1;
        padding: 35px 45px;
    }

    .category-container {
        max-width: 1250px;
        margin: 0 auto;
    }

    /* HEADER */

    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }

    .category-title {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        color: #71351f;
    }

    .category-subtitle {
        margin-top: 8px;
        color: #927d70;
        font-size: 15px;
    }

    /* TOMBOL TAMBAH */

    .btn-add-category {
        height: 46px;
        padding: 0 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #bd542f;
        color: white;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        border: none;
        transition: .2s;
        box-shadow: 0 5px 12px rgba(189, 84, 47, .18);
    }

    .btn-add-category:hover {
        background: #a84425;
        transform: translateY(-1px);
    }

    /* CARD */

    .category-card {
        background: white;
        border-radius: 15px;
        border: 1px solid #eee4dc;
        box-shadow: 0 5px 18px rgba(92, 54, 35, .05);
        overflow: hidden;
    }

    .category-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 22px 26px;
        border-bottom: 1px solid #f0e8e2;
    }

    .category-card-title {
        margin: 0;
        font-size: 19px;
        font-weight: 700;
        color: #71351f;
    }

    .category-count {
        color: #927d70;
        font-size: 14px;
    }

    /* TABLE */

    .category-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .category-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .category-table th {
        background: #faf7f3;
        color: #79513e;
        font-size: 14px;
        font-weight: 700;
        padding: 17px 20px;
        border-bottom: 1px solid #eee4dc;
        text-align: left;
    }

    .category-table td {
        padding: 17px 20px;
        border-bottom: 1px solid #f0e8e2;
        color: #493326;
        font-size: 14px;
        vertical-align: middle;
    }

    .category-table tbody tr:last-child td {
        border-bottom: none;
    }

    .category-table tbody tr:hover {
        background: #fdfaf7;
    }

    /* LEBAR KOLOM */

    .col-no {
        width: 90px;
        text-align: center !important;
    }

    .col-name {
        width: auto;
    }

    .col-action {
        width: 250px;
        text-align: center !important;
    }

    /* NOMOR KATEGORI */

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

    /* NAMA KATEGORI */

    .category-name {
        font-weight: 600;
        color: #71351f;
    }

    /* TOMBOL AKSI */

    .action-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
    }

    .btn-edit,
    .btn-delete {
        height: 38px;
        padding: 0 16px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-edit {
        background: #fff0d9;
        color: #a45b13;
    }

    .btn-edit:hover {
        background: #ffe3b5;
    }

    .btn-delete {
        background: #fee8e5;
        color: #c43e32;
    }

    .btn-delete:hover {
        background: #fbd3ce;
    }

    /* DATA KOSONG */

    .empty-category {
        text-align: center !important;
        padding: 45px !important;
        color: #a18d80 !important;
    }

    /* PAGINATION */

    .category-pagination {
        padding: 18px 24px;
        border-top: 1px solid #f0e8e2;
    }

    /* MODAL KONFIRMASI HAPUS */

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
        animation: modalAppear .2s ease;
    }

    @keyframes modalAppear {
        from {
            opacity: 0;
            transform: translateY(12px) scale(.97);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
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
        margin: 0;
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

    .delete-modal-actions form {
        margin: 0;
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
        transition: .2s;
    }

    .btn-cancel-delete {
        background: #f3eee9;
        color: #79513e;
    }

    .btn-cancel-delete:hover {
        background: #e9dfd7;
    }

    .btn-confirm-delete {
        background: #bd542f;
        color: white;
    }

    .btn-confirm-delete:hover {
        background: #a84425;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {

        .category-page {
            padding: 25px 15px;
        }

        .category-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 18px;
        }

        .category-table {
            min-width: 600px;
        }

        .col-action {
            width: 200px;
        }

        .delete-modal {
            padding: 24px 20px;
        }
    }

/* ==============================
   DARK COFFEE - HALAMAN KATEGORI
============================== */

body[data-theme="dark"] .category-page {
    background: #1C1917;
}

body[data-theme="dark"] .category-title,
body[data-theme="dark"] .category-card-title,
body[data-theme="dark"] .category-name {
    color: #F5EDE6;
}

body[data-theme="dark"] .category-subtitle,
body[data-theme="dark"] .category-count {
    color: #B7A397;
}

body[data-theme="dark"] .btn-add-category {
    background: linear-gradient(135deg, #805337, #A8734C);
    color: #FFF;
    box-shadow: 0 5px 12px rgba(0, 0, 0, .2);
}

body[data-theme="dark"] .btn-add-category:hover {
    background: #A8734C;
}

body[data-theme="dark"] .category-card {
    background: #29211D;
    border-color: #594438;
    box-shadow: 0 5px 18px rgba(0, 0, 0, .2);
}

body[data-theme="dark"] .category-card-header {
    border-bottom-color: #594438;
}

body[data-theme="dark"] .category-table th {
    background: #382820;
    color: #E5C8AF;
    border-bottom-color: #594438;
}

body[data-theme="dark"] .category-table td {
    color: #F5EDE6;
    border-bottom-color: #594438;
}

body[data-theme="dark"] .category-table tbody tr:hover {
    background: #382820;
}

body[data-theme="dark"] .number-badge {
    background: #594438;
    color: #E5C8AF;
}

body[data-theme="dark"] .btn-edit {
    background: #594438;
    color: #F0C99F;
}

body[data-theme="dark"] .btn-edit:hover {
    background: #70543F;
}

body[data-theme="dark"] .btn-delete {
    background: #56302B;
    color: #FFB4A9;
}

body[data-theme="dark"] .btn-delete:hover {
    background: #704039;
}

body[data-theme="dark"] .empty-category {
    color: #B7A397 !important;
}

body[data-theme="dark"] .category-pagination {
    border-top-color: #594438;
}

/* Pagination */
body[data-theme="dark"] .category-pagination nav span,
body[data-theme="dark"] .category-pagination nav a {
    background: #382820;
    border-color: #594438;
    color: #E5C8AF;
}

body[data-theme="dark"] .category-pagination nav span[aria-current="page"] span {
    background: #805337;
    border-color: #805337;
    color: #FFF;
}

/* Notifikasi */
body[data-theme="dark"] .category-page div[style*="background: #e8f5e9"] {
    background: #26382C !important;
    color: #A8D5B0 !important;
}

body[data-theme="dark"] .category-page div[style*="background: #fee8e5"] {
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

body[data-theme="dark"] .btn-cancel-delete:hover {
    background: #594438;
}

body[data-theme="dark"] .btn-confirm-delete {
    background: #805337;
    color: #FFF;
}

body[data-theme="dark"] .btn-confirm-delete:hover {
    background: #A8734C;
}
</style>


<div class="category-page">

    <div class="category-container">

        {{-- HEADER --}}

        <div class="category-header">

            <div>

                <h1 class="category-title">
                    Data Kategori
                </h1>

                <p class="category-subtitle">
                    Kelola kategori produk dengan mudah dan teratur.
                </p>

            </div>

            <a href="{{ route('categories.create') }}"
               class="btn-add-category">

                + Tambah Kategori

            </a>

        </div>

        {{-- CARD KATEGORI --}}

        <div class="category-card">

            <div class="category-card-header">

                <h2 class="category-card-title">
                    Daftar Kategori
                </h2>

                <span class="category-count">
                    {{ $categories->count() }} kategori
                </span>

            </div>


            {{-- TABLE --}}

            <div class="category-table-wrapper">

                <table class="category-table">

                    <thead>

                        <tr>

                            <th class="col-no">
                                No
                            </th>

                            <th class="col-name">
                                Nama Kategori
                            </th>

                            <th class="col-action">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($categories as $category)

                            <tr>

                                {{-- NOMOR --}}

                                <td class="col-no">

                                    <span class="number-badge">
                                        {{ $categories->firstItem() + $loop->index }}
                                    </span>

                                </td>


                                {{-- NAMA --}}

                                <td class="col-name">

                                    <span class="category-name">
                                        {{ $category->name }}
                                    </span>

                                </td>


                                {{-- AKSI --}}

                                <td class="col-action">

                                    <div class="action-buttons">

                                        {{-- EDIT --}}

                                        <a href="{{ route('categories.edit', $category->id) }}"
                                           class="btn-edit">

                                            Edit

                                        </a>


                                        {{-- HAPUS --}}

                                        <button
                                            type="button"
                                            class="btn-delete"
                                            onclick="openCategoryDeleteModal(this)"
                                            data-delete-url="{{ route('categories.destroy', $category->id) }}"
                                            data-category-name="{{ $category->name }}"
                                        >
                                            Hapus
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="empty-category">
                                    Belum ada data kategori.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}

            <div class="category-pagination">

                {{ $categories->links() }}

            </div>

        </div>

    </div>

</div>


{{-- MODAL KONFIRMASI HAPUS KATEGORI --}}

<div
    id="categoryDeleteModal"
    class="delete-modal-overlay"
    role="dialog"
    aria-modal="true"
    aria-labelledby="deleteModalTitle"
>

    <div class="delete-modal">

        <div class="delete-modal-icon">
            !
        </div>

        <h2 class="delete-modal-title" id="deleteModalTitle">
            Hapus Kategori?
        </h2>

        <p class="delete-modal-text">
            Apakah Anda yakin ingin menghapus kategori
            <strong id="deleteCategoryName"></strong>?
        </p>

        <div class="delete-modal-actions">

            <button
                type="button"
                class="btn-cancel-delete"
                onclick="closeCategoryDeleteModal()"
            >
                Batal
            </button>

            <form id="deleteCategoryForm" method="POST">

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

    function openCategoryDeleteModal(button) {

        const modal = document.getElementById('categoryDeleteModal');
        const form = document.getElementById('deleteCategoryForm');
        const categoryName = document.getElementById('deleteCategoryName');

        form.action = button.dataset.deleteUrl;
        categoryName.textContent = button.dataset.categoryName;

        modal.style.display = 'flex';

        document.body.style.overflow = 'hidden';

    }


    function closeCategoryDeleteModal() {

        const modal = document.getElementById('categoryDeleteModal');

        modal.style.display = 'none';

        document.body.style.overflow = '';

    }


    // Tutup modal jika pengguna menekan tombol Escape

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            closeCategoryDeleteModal();
        }

    });


    // Tutup modal jika pengguna mengeklik area luar modal

    document.getElementById('categoryDeleteModal').addEventListener('click', function(event) {

        if (event.target === this) {
            closeCategoryDeleteModal();
        }

    });

</script>

@endsection