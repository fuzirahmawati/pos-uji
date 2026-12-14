@extends('layouts.app')

@section('content')

<style>
    /* ==============================
       RUANG SEDUH - DATA PRODUK
    ============================== */

    .products-page {
        min-height: calc(100vh - 70px);
        background: #F7F1E8;
        padding: 28px 25px;
        color: #352820;
    }

    .products-container {
        width: 100%;
        max-width: none;
        margin: 0 auto;
    }

    /* HEADER */

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        gap: 20px;
    }

    .page-title {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
        color: #38251D;
    }

    .page-subtitle {
        margin-top: 7px;
        color: #8B776B;
        font-size: 13px;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* SEARCH */

    .search-box {
        width: 300px;
        height: 43px;
        border: 1px solid #E8DCCF;
        border-radius: 9px;
        background: white;
        padding: 0 14px;
        font-size: 12px;
        color: #352820;
        outline: none;
        transition: .2s;
    }

    .search-box::placeholder {
        color: #B09A8C;
    }

    .search-box:focus {
        border-color: #B77B4B;
        box-shadow: 0 0 0 3px rgba(183, 123, 75, .12);
    }

    /* ADD BUTTON */

    .add-button {
        height: 43px;
        padding: 0 19px;
        border: none;
        border-radius: 9px;
        background: #684332;
        color: white;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        transition: .2s;
        box-shadow: 0 4px 10px rgba(56, 37, 29, .12);
    }

    .add-button:hover {
        background: #38251D;
        color: white;
        transform: translateY(-1px);
    }

    /* TABLE CARD */

    .table-card {
        width: 100%;
        background: white;
        border: 1px solid #E8DCCF;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(56, 37, 29, .05);
    }

    .table-header {
        min-height: 64px;
        padding: 0 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #E8DCCF;
    }

    .table-title {
        font-size: 16px;
        font-weight: 800;
        color: #38251D;
    }

    .product-count {
        color: #8B776B;
        font-size: 12px;
        background: #F7F1E8;
        padding: 7px 13px;
        border-radius: 20px;
    }

    /* TABLE */

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .product-table th,
    .product-table td {
        border-bottom: 1px solid #F0E8E1;
        vertical-align: middle;
        white-space: nowrap;
        padding: 0 12px;
    }

    .product-table th {
        height: 52px;
        background: #FBF8F4;
        color: #806653;
        font-size: 12px;
        font-weight: 800;
        text-align: left;
    }

    .product-table td {
        height: 65px;
        color: #352820;
        font-size: 12px;
    }

    .product-table tbody tr {
        transition: background .2s;
    }

    .product-table tbody tr:hover {
        background: #FBF8F4;
    }

    .product-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* COLUMN WIDTH */

    .col-no {
        width: 4%;
        text-align: center !important;
    }

    .col-image {
        width: 9%;
        text-align: center !important;
    }

    .col-sku {
        width: 10%;
    }

    .col-name {
        width: 20%;
    }

    .col-category {
        width: 12%;
    }

    .col-price {
        width: 14%;
        text-align: left !important;
    }

    .col-stock {
        width: 7%;
        text-align: center !important;
    }

    .col-action {
        width: 24%;
        text-align: center !important;
    }

    /* SKU */

    .sku-badge {
        display: inline-block;
        background: #FBEDE3;
        color: #9A5632;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    /* PRODUCT IMAGE */

    .product-image {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #E8DCCF;
        background: #F7F1E8;
        display: block;
        margin: 0 auto;
    }

    .product-image-placeholder {
        width: 48px;
        height: 48px;
        box-sizing: border-box;
        border-radius: 8px;
        border: 1px dashed #D6C2B2;
        background: #FBF8F4;
        color: #A18A7A;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        text-align: center;
        margin: 0 auto;
        white-space: normal;
        line-height: 1.2;
    }

    /* PRODUCT NAME */

    .product-name {
        font-weight: 700;
        color: #38251D;
    }

    /* CATEGORY */

    .category-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .category-food {
        background: #FBEDE3;
        color: #A45B36;
    }

    .category-drink {
        background: #EAF2ED;
        color: #477D65;
    }

    .category-other {
        background: #F3EDE7;
        color: #806653;
    }

    /* PRICE & STOCK */

    .price {
        font-weight: 700;
        color: #684332;
    }

    .stock {
        font-weight: 800;
        color: #477D65;
    }

    /* ACTION BUTTON */

    .action-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        width: 100%;
        box-sizing: border-box;
    }

    .edit-button,
    .delete-button {
        min-width: 58px;
        height: 34px;
        padding: 0 13px;
        border-radius: 7px;
        border: none;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        transition: .2s;
    }

    .edit-button {
        background: #F5E5C9;
        color: #93601E;
    }

    .edit-button:hover {
        background: #EBD3A7;
        color: #704510;
    }

    .delete-button {
        background: #FCE7E5;
        color: #C3443D;
    }

    .delete-button:hover {
        background: #F8D2CF;
        color: #A92F29;
    }

    /* EMPTY DATA */

    .empty-data {
        text-align: center;
        padding: 55px !important;
        color: #A18A7A !important;
        font-size: 13px !important;
    }

    /* PAGINATION */

    .pagination-wrapper {
        padding: 17px 22px;
        border-top: 1px solid #F0E8E1;
    }

    .pagination-list {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .pagination-link {
        min-width: 34px;
        height: 34px;
        padding: 0 12px;
        box-sizing: border-box;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #E8DCCF;
        border-radius: 8px;
        background: white;
        color: #684332;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .pagination-link:hover {
        background: #F7F1E8;
        border-color: #B77B4B;
        color: #38251D;
    }

    .pagination-link.active {
        background: #684332;
        border-color: #684332;
        color: white;
    }

    .pagination-link.disabled {
        background: white;
        border-color: #F0E8E1;
        color: #CBB8AA;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* MODAL KONFIRMASI HAPUS */

    .delete-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(41, 33, 29, 0.45) !important;
        pointer-events: auto;
    }

    .delete-modal-overlay.show {
        display: flex;
    }

    .delete-modal {
        width: 100%;
        max-width: 380px;
        padding: 28px;
        box-sizing: border-box;
        background: white;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 15px 40px rgba(0, 0, 0, .15);
        animation: modalAppear .2s ease;
    }

    .delete-modal-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #FCE7E5;
        color: #C3443D;
        font-size: 27px;
    }

    .delete-modal h3 {
        margin: 0 0 8px;
        color: #38251D;
        font-size: 19px;
    }

    .delete-modal p {
        margin: 0;
        color: #806F63;
        font-size: 13px;
        line-height: 1.6;
    }

    .delete-modal-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 24px;
    }

    .delete-modal-actions button {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .cancel-delete {
        background: #F3EDE7;
        color: #684332;
    }

    .cancel-delete:hover {
        background: #E8DCCF;
    }

    .confirm-delete {
        background: #C3443D;
        color: white;
    }

    .confirm-delete:hover {
        background: #A92F29;
    }

    @keyframes modalAppear {
        from {
            opacity: 0;
            transform: scale(.95);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* RESPONSIVE */

    @media (max-width: 1100px) {

        .products-page {
            padding: 25px 18px;
        }

        .product-table {
            min-width: 1100px;
        }

        .action-buttons {
            gap: 6px;
        }

        .edit-button,
        .delete-button {
            padding: 0 9px;
        }
    }

    @media (max-width: 900px) {

        .products-page {
            padding: 22px 15px;
        }

        .page-header {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
        }

        .header-right {
            width: 100%;
        }

        .header-right form {
            flex: 1;
        }

        .search-box {
            width: 100%;
        }

        .add-button {
            flex-shrink: 0;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .product-table {
            min-width: 1100px;
        }
    }

    @media (max-width: 500px) {

        .page-title {
            font-size: 24px;
        }

        .header-right {
            flex-direction: column;
            align-items: stretch;
        }

        .add-button {
            width: 100%;
        }

        .table-header {
            padding: 0 15px;
        }

        .pagination-list {
            gap: 5px;
        }

        .pagination-link {
            padding: 0 10px;
        }

        .delete-modal {
            padding: 24px 18px;
        }
    }

    /* =====================================
   DARK COFFEE - DATA PRODUK
===================================== */

body[data-theme="dark"] .products-page {
    background: #1C1917 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .products-page .page-title,
body[data-theme="dark"] .products-page .table-title,
body[data-theme="dark"] .products-page .product-name {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .products-page .page-subtitle {
    color: #B7A397 !important;
}

body[data-theme="dark"] .products-page .search-box {
    background: #29211D !important;
    color: #F5EDE6 !important;
    border-color: #594438 !important;
}

body[data-theme="dark"] .products-page .search-box::placeholder {
    color: #A18A7A !important;
}

body[data-theme="dark"] .products-page .search-box:focus {
    border-color: #B77B4B !important;
    box-shadow: 0 0 0 3px rgba(183,123,75,.15) !important;
}

body[data-theme="dark"] .products-page .add-button {
    background: #9A6746 !important;
    color: #FFFFFF !important;
}

body[data-theme="dark"] .products-page .add-button:hover {
    background: #B77B4B !important;
}

body[data-theme="dark"] .products-page .table-card {
    background: #29211D !important;
    border-color: #594438 !important;
}

body[data-theme="dark"] .products-page .table-header {
    border-color: #594438 !important;
}

body[data-theme="dark"] .products-page .product-count {
    background: #3A2B23 !important;
    color: #D6BDAA !important;
}

body[data-theme="dark"] .products-page .product-table th {
    background: #382820 !important;
    color: #D6BDAA !important;
    border-color: #594438 !important;
}

body[data-theme="dark"] .products-page .product-table td {
    color: #EADFD5 !important;
    border-color: #49382E !important;
}

body[data-theme="dark"] .products-page .product-table tbody tr:hover {
    background: #352820 !important;
}

body[data-theme="dark"] .products-page .sku-badge {
    background: #493326 !important;
    color: #E5B58D !important;
}

body[data-theme="dark"] .products-page .product-image {
    border-color: #594438 !important;
    background: #382820 !important;
}

body[data-theme="dark"] .products-page .product-image-placeholder {
    background: #382820 !important;
    border-color: #765943 !important;
    color: #B7A397 !important;
}

body[data-theme="dark"] .products-page .category-food {
    background: #513426 !important;
    color: #F0B58E !important;
}

body[data-theme="dark"] .products-page .category-drink {
    background: #354638 !important;
    color: #B5D5B9 !important;
}

body[data-theme="dark"] .products-page .category-other {
    background: #44372D !important;
    color: #D6BDAA !important;
}

body[data-theme="dark"] .products-page .price {
    color: #E5B58D !important;
}

body[data-theme="dark"] .products-page .stock {
    color: #A8C99A !important;
}

body[data-theme="dark"] .products-page .edit-button {
    background: #59412F !important;
    color: #F0C99F !important;
}

body[data-theme="dark"] .products-page .edit-button:hover {
    background: #765039 !important;
}

body[data-theme="dark"] .products-page .delete-button {
    background: #542D29 !important;
    color: #F3AAA3 !important;
}

body[data-theme="dark"] .products-page .delete-button:hover {
    background: #713A34 !important;
}

body[data-theme="dark"] .products-page .empty-data {
    color: #B7A397 !important;
}

body[data-theme="dark"] .products-page .pagination-wrapper {
    border-color: #594438 !important;
}

body[data-theme="dark"] .products-page .pagination-link {
    background: #382820 !important;
    border-color: #594438 !important;
    color: #E5C8AF !important;
}

body[data-theme="dark"] .products-page .pagination-link:hover {
    background: #59402F !important;
    border-color: #B77B4B !important;
    color: #FFFFFF !important;
}

body[data-theme="dark"] .products-page .pagination-link.active {
    background: #9A6746 !important;
    border-color: #9A6746 !important;
    color: #FFFFFF !important;
}

body[data-theme="dark"] .products-page .pagination-link.disabled {
    background: #29211D !important;
    border-color: #49382E !important;
    color: #806F63 !important;
}

/* MODAL HAPUS */
body[data-theme="dark"] main > .delete-modal-overlay {
    background: rgba(41, 33, 29, 0.45) !important;
}

body[data-theme="dark"] .delete-modal {
    background: #29211D !important;
    border: 1px solid #594438 !important;
}

body[data-theme="dark"] .delete-modal h3 {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .delete-modal p {
    color: #B7A397 !important;
}

body[data-theme="dark"] .delete-modal-icon {
    background: #542D29 !important;
    color: #F3AAA3 !important;
}

body[data-theme="dark"] .cancel-delete {
    background: #49382E !important;
    color: #E5C8AF !important;
}

body[data-theme="dark"] .cancel-delete:hover {
    background: #594438 !important;
}

body[data-theme="dark"] .confirm-delete {
    background: #A9433B !important;
    color: #FFFFFF !important;
}
</style>


<div class="products-page">

    <div class="products-container">

        {{-- HEADER --}}

        <div class="page-header">

            <div>
                <h1 class="page-title">
                    Data Produk
                </h1>

                <div class="page-subtitle">
                    Kelola data produk, stok, harga, dan kategori produk.
                </div>
            </div>

            <div class="header-right">

                <form action="{{ route('products.index') }}" method="GET">

                    <input
                        type="text"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Cari nama produk atau SKU..."
                        class="search-box"
                    >

                </form>

                <a
                    href="{{ route('products.create') }}"
                    class="add-button"
                >
                    + Tambah Produk
                </a>

            </div>

        </div>


        {{-- TABLE --}}

        <div class="table-card">

            <div class="table-header">

                <div class="table-title">
                    Daftar Produk
                </div>

                <div class="product-count">
                    {{ $products->total() }} produk
                </div>

            </div>


            <div class="table-responsive">

                <table class="product-table">

                    <colgroup>
                        <col class="col-no">
                        <col class="col-image">
                        <col class="col-sku">
                        <col class="col-name">
                        <col class="col-category">
                        <col class="col-price">
                        <col class="col-stock">
                        <col class="col-action">
                    </colgroup>


                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th class="col-image">Foto</th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th class="col-price">Harga</th>
                            <th class="col-stock">Stok</th>
                            <th class="col-action">Aksi</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse($products as $product)

                            <tr>

                                <td class="col-no">
                                    {{ $products->firstItem() + $loop->index }}
                                </td>

                                <td class="col-image">
                                    @if ($product->image_path)
                                        <img
                                            src="{{ asset('storage/' . $product->image_path) }}"
                                            alt="Foto {{ $product->name }}"
                                            class="product-image"
                                            loading="lazy">
                                    @else
                                        <div class="product-image-placeholder">
                                            Tanpa foto
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <span class="sku-badge">
                                        {{ $product->sku }}
                                    </span>
                                </td>

                                <td>
                                    <span class="product-name">
                                        {{ $product->name }}
                                    </span>
                                </td>

                                <td>

                                    @php
                                        $categoryName = $product->category->name ?? '-';
                                    @endphp

                                    @if($categoryName === 'Makanan')

                                        <span class="category-badge category-food">
                                            {{ $categoryName }}
                                        </span>

                                    @elseif($categoryName === 'Minuman')

                                        <span class="category-badge category-drink">
                                            {{ $categoryName }}
                                        </span>

                                    @else

                                        <span class="category-badge category-other">
                                            {{ $categoryName }}
                                        </span>

                                    @endif

                                </td>

                                <td class="col-price">
                                    <span class="price">
                                        Rp {{ number_format($product->sell_price, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td class="col-stock">
                                    <span class="stock">
                                        {{ $product->stock }}
                                    </span>
                                </td>

                                <td class="col-action">

                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('products.variants.index', $product->id) }}"
                                            class="edit-button"
                                        >
                                            Atur Varian
                                        </a>

                                        <a
                                            href="{{ route('products.edit', $product->id) }}"
                                            class="edit-button"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('products.destroy', $product->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="delete-button"
                                                onclick="return showDeleteModal(this.form)"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty-data">
                                    Belum ada data produk.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}

            @if ($products->hasPages())

                <div class="pagination-wrapper">

                    <div class="pagination-list">

                        {{-- SEBELUMNYA --}}

                        @if ($products->onFirstPage())

                            <span class="pagination-link disabled">
                                Sebelumnya
                            </span>

                        @else

                            <a
                                href="{{ $products->appends(request()->query())->previousPageUrl() }}"
                                class="pagination-link"
                            >
                                Sebelumnya
                            </a>

                        @endif


                        {{-- NOMOR HALAMAN --}}

                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)

                            @if ($page == $products->currentPage())

                                <span class="pagination-link active">
                                    {{ $page }}
                                </span>

                            @else

                                <a
                                    href="{{ $products->appends(request()->query())->url($page) }}"
                                    class="pagination-link"
                                >
                                    {{ $page }}
                                </a>

                            @endif

                        @endforeach


                        {{-- SELANJUTNYA --}}

                        @if ($products->hasMorePages())

                            <a
                                href="{{ $products->appends(request()->query())->nextPageUrl() }}"
                                class="pagination-link"
                            >
                                Selanjutnya
                            </a>

                        @else

                            <span class="pagination-link disabled">
                                Selanjutnya
                            </span>

                        @endif

                    </div>

                </div>

            @endif

        </div>

    </div>

</div>


{{-- MODAL KONFIRMASI HAPUS PRODUK --}}

<div
    id="deleteModal"
    class="delete-modal-overlay"
    role="dialog"
    aria-modal="true"
    aria-labelledby="deleteModalTitle"
>

    <div class="delete-modal">

        <div class="delete-modal-icon">
            🗑️
        </div>

        <h3 id="deleteModalTitle">
            Hapus Produk?
        </h3>

        <p>
            Apakah kamu yakin ingin menghapus produk ini?
            Data yang sudah dihapus tidak dapat dikembalikan.
        </p>

        <div class="delete-modal-actions">

            <button
                type="button"
                class="cancel-delete"
                onclick="closeDeleteModal()"
            >
                Batal
            </button>

            <button
                type="button"
                class="confirm-delete"
                onclick="submitDeleteForm()"
            >
                Ya, Hapus
            </button>

        </div>

    </div>

</div>


<script>
    let deleteForm = null;

    function showDeleteModal(form) {
        deleteForm = form;

        document.getElementById('deleteModal')
            .classList.add('show');

        return false;
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal')
            .classList.remove('show');

        deleteForm = null;
    }

    function submitDeleteForm() {
        if (deleteForm) {
            deleteForm.submit();
        }
    }

    document.getElementById('deleteModal')
        .addEventListener('click', function(event) {
            if (event.target === this) {
                closeDeleteModal();
            }
        });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDeleteModal();
        }
    });
</script>

@endsection