@extends('layouts.app')

@section('content')

<style>
    .variant-page {
        min-height: calc(100vh - 70px);
        padding: 30px;
        background: #F7F1E8;
        color: #352820;
    }

    .variant-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .variant-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .variant-title h2 {
        margin: 0 0 7px;
        color: #38251D;
        font-size: 25px;
        font-weight: 700;
    }

    .variant-title p {
        margin: 0;
        color: #849078;
        font-size: 14px;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 9px;
        background: #38251D;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .back-button:hover {
        background: #684332;
        color: #fff;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 23px;
        margin-bottom: 25px;
        background: #fff;
        border: 1px solid #E8DCCF;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(56, 37, 29, .04);
    }

    .product-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: #F7F1E8;
        color: #B77B4B;
        font-size: 25px;
    }

    .product-info small {
        display: block;
        margin-bottom: 5px;
        color: #849078;
        font-size: 12px;
    }

    .product-info h3 {
        margin: 0;
        color: #38251D;
        font-size: 19px;
        font-weight: 700;
    }

    .section-heading {
        margin-bottom: 17px;
    }

    .section-heading h3 {
        margin: 0 0 5px;
        color: #38251D;
        font-size: 18px;
        font-weight: 700;
    }

    .section-heading p {
        margin: 0;
        color: #849078;
        font-size: 13px;
    }

    .variant-card {
        padding: 22px;
        margin-bottom: 17px;
        background: #fff;
        border: 1px solid #E8DCCF;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(56, 37, 29, .04);
    }

    .variant-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding-bottom: 16px;
        border-bottom: 1px solid #F0E8DF;
    }

    .variant-card-header h4 {
        margin: 0;
        color: #38251D;
        font-size: 16px;
        font-weight: 700;
    }

    .variant-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-active {
        background: #E8F0E5;
        color: #526D4B;
    }

    .status-inactive {
        background: #FBE9E5;
        color: #B65C48;
    }

    .variant-details {
        display: flex;
        gap: 25px;
        padding: 15px 0;
        color: #684332;
        font-size: 13px;
    }

    .variant-options-title {
        margin-bottom: 10px;
        color: #38251D;
        font-size: 13px;
        font-weight: 700;
    }

    .variant-option {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 12px 14px;
        margin-top: 8px;
        background: #FAF7F2;
        border: 1px solid #F0E8DF;
        border-radius: 8px;
        font-size: 13px;
    }

    .option-name {
        color: #38251D;
        font-weight: 600;
    }

    .option-price {
        color: #B77B4B;
        font-weight: 700;
        white-space: nowrap;
    }

    .option-inactive {
        color: #999;
        font-size: 11px;
        font-weight: 500;
    }

    .empty-state {
        padding: 55px 20px;
        text-align: center;
        background: #fff;
        border: 1px dashed #C9B8A8;
        border-radius: 14px;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 50%;
        background: #F7F1E8;
        color: #B77B4B;
        font-size: 28px;
    }

    .empty-state h4 {
        margin: 0 0 8px;
        color: #38251D;
        font-size: 17px;
        font-weight: 700;
    }

    .empty-state p {
        max-width: 400px;
        margin: 0 auto;
        color: #849078;
        font-size: 13px;
        line-height: 1.7;
    }

    /* MODAL KONFIRMASI HAPUS */

    .delete-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(41, 37, 36, .55);
        z-index: 99999;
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

    @media (max-width: 768px) {
        .variant-page {
            padding: 20px 14px;
        }

        .variant-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .product-info {
            padding: 17px;
        }

        .variant-card {
            padding: 17px;
        }

        .variant-details {
            flex-direction: column;
            gap: 8px;
        }
    }

    /* =====================================
   DARK COFFEE - VARIAN PRODUK
===================================== */

body[data-theme="dark"] .variant-page {
    background: #1C1917 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .variant-title h2,
body[data-theme="dark"] .section-heading h3,
body[data-theme="dark"] .product-info h3,
body[data-theme="dark"] .variant-card-header h4,
body[data-theme="dark"] .variant-options-title,
body[data-theme="dark"] .option-name,
body[data-theme="dark"] .empty-state h4 {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .variant-title p,
body[data-theme="dark"] .product-info small,
body[data-theme="dark"] .section-heading p,
body[data-theme="dark"] .empty-state p {
    color: #B7A397 !important;
}

body[data-theme="dark"] .product-info,
body[data-theme="dark"] .variant-card,
body[data-theme="dark"] #variantForm,
body[data-theme="dark"] #editVariantForm,
body[data-theme="dark"] #editOptionForm,
body[data-theme="dark"] .empty-state {
    background: #29211D !important;
    border-color: #594438 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .product-icon,
body[data-theme="dark"] .empty-icon {
    background: #493326 !important;
    color: #E5B58D !important;
}

body[data-theme="dark"] .variant-card-header {
    border-color: #594438 !important;
}

body[data-theme="dark"] .variant-details {
    color: #D6BDAA !important;
}

body[data-theme="dark"] .variant-option {
    background: #382820 !important;
    border-color: #594438 !important;
}

body[data-theme="dark"] .option-price {
    color: #D6A477 !important;
}

body[data-theme="dark"] .option-inactive {
    color: #B7A397 !important;
}

body[data-theme="dark"] .status-active {
    background: #354536 !important;
    color: #B9D4AE !important;
}

body[data-theme="dark"] .status-inactive {
    background: #51302B !important;
    color: #F0B0A5 !important;
}

body[data-theme="dark"] .variant-page input:not([type="checkbox"]) {
    background: #382820 !important;
    color: #F5EDE6 !important;
    border-color: #594438 !important;
}

body[data-theme="dark"] .variant-page input::placeholder {
    color: #A18A7A !important;
}

body[data-theme="dark"] .variant-page input:focus {
    outline: none;
    border-color: #B77B4B !important;
    box-shadow: 0 0 0 3px rgba(183,123,75,.15) !important;
}

body[data-theme="dark"] .variant-page label {
    color: #E5C8AF !important;
}

body[data-theme="dark"] .variant-page input[type="checkbox"] {
    accent-color: #B77B4B;
}

body[data-theme="dark"] .variant-page button {
    color: #F5EDE6;
}

body[data-theme="dark"] .variant-page button[style*="#B77B4B"] {
    background: #805337 !important;
    color: #FFFFFF !important;
}

body[data-theme="dark"] .variant-page button[style*="background:white"] {
    background: #382820 !important;
    color: #E5C8AF !important;
    border-color: #805D45 !important;
}

body[data-theme="dark"] .variant-page button[style*="#38251D"] {
    background: #805337 !important;
    color: #FFFFFF !important;
}

body[data-theme="dark"] .variant-page button[style*="#E8DCCF"] {
    background: #594438 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .variant-page button[style*="#A94442"],
body[data-theme="dark"] .variant-page button[style*="#bd542f"] {
    background: #8C4038 !important;
    color: #FFFFFF !important;
}

body[data-theme="dark"] .variant-page div[style*="background:#E8F0E5"] {
    background: #354536 !important;
    color: #C5DDBB !important;
}

body[data-theme="dark"] .variant-page div[style*="background:#FBE9E5"] {
    background: #51302B !important;
    color: #F0B0A5 !important;
}

/* MODAL HAPUS */
body[data-theme="dark"] main > .delete-modal-overlay {
    background: rgba(41, 33, 29, 0.45) !important;
}

body[data-theme="dark"] .delete-modal {
    background: #29211D !important;
    border: 1px solid #594438 !important;
}

body[data-theme="dark"] .delete-modal-title,
body[data-theme="dark"] .delete-modal-text strong {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .delete-modal-text {
    color: #B7A397 !important;
}

body[data-theme="dark"] .delete-modal-icon {
    background: #51302B !important;
    color: #F0A69A !important;
}

body[data-theme="dark"] .btn-cancel-delete {
    background: #594438 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .btn-confirm-delete {
    background: #8C4038 !important;
    color: #FFFFFF !important;
}
</style>

<div class="variant-page">
    <div class="variant-container">

        <div class="variant-header">
            <div class="variant-title">
                <h2>Pengaturan Varian Produk</h2>
                <p>Kelola ukuran, suhu, rasa, topping, dan pilihan lainnya.</p>
            </div>

            <a href="{{ route('products.index') }}" class="back-button">
                &larr; Kembali ke Produk
            </a>
        </div>

        <div class="product-info">
            <div class="product-icon">
                &#9749;
            </div>

            <div>
                <small>Produk yang sedang diatur</small>
                <h3>{{ $product->name }}</h3>
            </div>
        </div>

        <div class="section-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px;">
            <div>
                <h3>Daftar Kelompok Varian</h3>
                <p>Kelompok varian dan pilihan yang tersedia untuk produk ini.</p>
            </div>

            <button type="button"
                onclick="document.getElementById('variantForm').style.display='block'"
                style="border:0; border-radius:9px; padding:12px 18px; background:#B77B4B; color:white; font-weight:600; cursor:pointer;">
                + Tambah Varian
            </button>
        </div>

        <div id="variantForm" style="display:none; background:white; padding:25px; margin-bottom:25px; border:1px solid #E8DCCF; border-radius:13px;">

            <h3 style="margin:0 0 20px; color:#38251D;">Tambah Kelompok Varian</h3>

            <form action="{{ route('products.variants.store', $product->id) }}" method="POST">
                @csrf

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Nama Kelompok Varian</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Contoh: Ukuran, Suhu, Tingkat Gula"
                        required
                        style="width:100%; padding:12px; border:1px solid #C9B8A8; border-radius:8px; box-sizing:border-box;"
                    >
                </div>

                <label style="display:flex; align-items:center; gap:9px; margin-bottom:20px;">
                    <input type="checkbox" name="is_required" value="1">
                    Wajib dipilih saat transaksi
                </label>

                <div style="margin-bottom:12px; font-weight:700; color:#38251D;">
                    Pilihan Varian
                </div>

                <div id="variantOptions">
                    <div class="variant-option-input" style="display:flex; gap:10px; margin-bottom:10px;">
                        <input
                            type="text"
                            name="options[0][name]"
                            placeholder="Nama pilihan"
                            required
                            style="flex:2; min-width:0; padding:11px; border:1px solid #C9B8A8; border-radius:8px;"
                        >

                        <input
                            type="number"
                            name="options[0][additional_price]"
                            placeholder="Harga tambahan"
                            min="0"
                            step="100"
                            value="0"
                            required
                            style="flex:1; min-width:0; padding:11px; border:1px solid #C9B8A8; border-radius:8px;"
                        >
                    </div>
                </div>

                <button
                    type="button"
                    onclick="addVariantOption()"
                    style="border:1px solid #B77B4B; background:white; color:#B77B4B; padding:9px 14px; border-radius:8px; cursor:pointer; margin-bottom:22px;"
                >
                    + Tambah Pilihan
                </button>

                <div style="display:flex; justify-content:flex-end; gap:10px;">
                    <button
                        type="button"
                        onclick="document.getElementById('variantForm').style.display='none'"
                        style="padding:11px 18px; border:1px solid #C9B8A8; background:white; border-radius:8px; cursor:pointer;"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        style="padding:11px 18px; border:0; background:#38251D; color:white; border-radius:8px; cursor:pointer;"
                    >
                        Simpan Varian
                    </button>
                </div>
            </form>
        </div>

        <div id="editVariantForm" style="display:none; background:white; padding:25px; margin-bottom:25px; border:1px solid #E8DCCF; border-radius:13px;">

            <h3 style="margin:0 0 20px; color:#38251D;">Edit Kelompok Varian</h3>

            <form id="editVariantFormAction" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Nama Kelompok Varian</label>

                    <input
                        type="text"
                        id="editVariantName"
                        name="name"
                        required
                        style="width:100%; padding:12px; border:1px solid #C9B8A8; border-radius:8px; box-sizing:border-box;"
                    >
                </div>

                <label style="display:flex; align-items:center; gap:9px; margin-bottom:20px;">
                    <input type="checkbox" id="editVariantRequired" name="is_required" value="1">
                    Wajib dipilih saat transaksi
                </label>

                <button type="submit" style="padding:11px 20px; background:#38251D; color:white; border:0; border-radius:8px; cursor:pointer;">
                    Simpan Perubahan
                </button>

                <button type="button" onclick="document.getElementById('editVariantForm').style.display='none'" style="padding:11px 20px; background:#E8DCCF; color:#38251D; border:0; border-radius:8px; cursor:pointer;">
                    Batal
                </button>
            </form>
        </div>

        <div id="editOptionForm" style="display:none; background:white; padding:25px; margin-bottom:25px; border:1px solid #E8DCCF; border-radius:13px;">

            <h3 style="margin:0 0 20px; color:#38251D;">Edit Pilihan Varian</h3>

            <form id="editOptionFormAction" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:15px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Nama Pilihan</label>

                    <input type="text" id="editOptionName" name="name" required
                        style="width:100%; padding:12px; border:1px solid #C9B8A8; border-radius:8px; box-sizing:border-box;">
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Harga Tambahan</label>

                    <input type="number" id="editOptionPrice" name="additional_price" min="0" step="100" required
                        style="width:100%; padding:12px; border:1px solid #C9B8A8; border-radius:8px; box-sizing:border-box;">
                </div>

                <button type="submit" style="padding:11px 20px; background:#38251D; color:white; border:0; border-radius:8px; cursor:pointer;">
                    Simpan Perubahan
                </button>

                <button type="button" onclick="document.getElementById('editOptionForm').style.display='none'"
                    style="padding:11px 20px; background:#E8DCCF; color:#38251D; border:0; border-radius:8px; cursor:pointer;">
                    Batal
                </button>
            </form>
        </div>

        @forelse ($product->variants as $variant)

            <div class="variant-card">

                <div class="variant-card-header">
                    <div>
                        <h4>{{ $variant->name }}</h4>

                        <span class="variant-status {{ $variant->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $variant->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div style="display:flex; gap:8px;">
                        <button type="button"
                            onclick="editVariant({{ $variant->id }}, '{{ addslashes($variant->name) }}', {{ $variant->is_required ? 'true' : 'false' }})"
                            style="padding:8px 14px; border:0; border-radius:6px; background:#B77B4B; color:white; cursor:pointer;">
                            Edit
                        </button>

                        <form action="{{ route('products.variants.destroy', [$product->id, $variant->id]) }}"
                            method="POST"
                            class="delete-confirm-form"
                            data-confirm="Yakin ingin menghapus kelompok varian ini beserta semua pilihannya?">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                style="padding:8px 14px; border:0; border-radius:6px; background:#A94442; color:white; cursor:pointer;">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="variant-details">
                    <span>
                        {{ $variant->is_required ? 'Wajib dipilih' : 'Tidak wajib dipilih' }}
                    </span>

                    <span>
                        {{ $variant->options->count() }} pilihan
                    </span>
                </div>

                <div class="variant-options-title">
                    Pilihan Varian
                </div>

                @forelse ($variant->options as $option)

                    <div class="variant-option" style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">

                        <div style="display:flex; align-items:center; gap:15px; flex-wrap:wrap;">
                            <span class="option-name">
                                {{ $option->name }}

                                @if (!$option->is_active)
                                    <span class="option-inactive">(Nonaktif)</span>
                                @endif
                            </span>

                            <span class="option-price">
                                @if ($option->additional_price > 0)
                                    + Rp{{ number_format($option->additional_price, 0, ',', '.') }}
                                @else
                                    Gratis
                                @endif
                            </span>
                        </div>

                        <div style="display:flex; gap:7px;">
                            <button type="button"
                                onclick="editOption({{ $option->id }}, {{ $variant->id }}, '{{ addslashes($option->name) }}', {{ $option->additional_price }})"
                                style="padding:6px 12px; border:0; border-radius:6px; background:#B77B4B; color:white; cursor:pointer;">
                                Edit
                            </button>

                            <form action="{{ route('products.variants.options.destroy', [$product->id, $variant->id, $option->id]) }}"
                                method="POST"
                                class="delete-confirm-form"
                                data-confirm="Yakin ingin menghapus pilihan {{ $option->name }}?">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="padding:6px 12px; border:0; border-radius:6px; background:#A94442; color:white; cursor:pointer;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                @empty
                    <p style="color:#999; font-size:13px;">
                        Belum ada pilihan untuk kelompok varian ini.
                    </p>
                @endforelse

            </div>

        @empty

            <div class="empty-state">
                <div class="empty-icon">
                    &#9749;
                </div>

                <h4>Belum Ada Varian Produk</h4>

                <p>
                    Produk {{ $product->name }} belum memiliki kelompok varian.
                    Nantinya, kamu bisa menambahkan pilihan seperti ukuran,
                    suhu minuman, tingkat gula, dan topping.
                </p>
            </div>

        @endforelse

    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS --}}
<div
    id="deleteConfirmModal"
    class="delete-modal-overlay"
    style="display:none;"
    role="dialog"
    aria-modal="true"
    aria-labelledby="deleteConfirmTitle"
>
    <div class="delete-modal">
        <div class="delete-modal-icon">!</div>

        <h2 class="delete-modal-title" id="deleteConfirmTitle">
            Hapus Varian?
        </h2>

        <p class="delete-modal-text" id="deleteConfirmMessage">
            Yakin ingin menghapus data ini?
        </p>

        <div class="delete-modal-actions">
            <button
                type="button"
                id="deleteConfirmCancel"
                class="btn-cancel-delete"
            >
                Batal
            </button>

            <button
                type="button"
                id="deleteConfirmSubmit"
                class="btn-confirm-delete"
            >
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
    let variantOptionIndex = 1;

    function editVariant(id, name, isRequired) {
        const form = document.getElementById('editVariantForm');
        const formAction = document.getElementById('editVariantFormAction');

        formAction.action = `/products/{{ $product->id }}/variants/${id}`;

        document.getElementById('editVariantName').value = name;
        document.getElementById('editVariantRequired').checked = isRequired;

        form.style.display = 'block';

        form.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function editOption(id, variantId, name, additionalPrice) {
        const form = document.getElementById('editOptionForm');
        const formAction = document.getElementById('editOptionFormAction');

        formAction.action = `/products/{{ $product->id }}/variants/${variantId}/options/${id}`;

        document.getElementById('editOptionName').value = name;
        document.getElementById('editOptionPrice').value = additionalPrice;

        form.style.display = 'block';

        form.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function addVariantOption() {
        const container = document.getElementById('variantOptions');

        const row = document.createElement('div');
        row.className = 'variant-option-input';
        row.style.cssText = 'display:flex; gap:10px; margin-bottom:10px;';

        row.innerHTML = `
            <input
                type="text"
                name="options[${variantOptionIndex}][name]"
                placeholder="Nama pilihan"
                required
                style="flex:2; min-width:0; padding:11px; border:1px solid #C9B8A8; border-radius:8px;"
            >

            <input
                type="number"
                name="options[${variantOptionIndex}][additional_price]"
                placeholder="Harga tambahan"
                min="0"
                step="100"
                value="0"
                required
                style="flex:1; min-width:0; padding:11px; border:1px solid #C9B8A8; border-radius:8px;"
            >

            <button
                type="button"
                onclick="this.parentElement.remove()"
                style="border:0; background:#FBE9E5; color:#B65C48; padding:0 12px; border-radius:8px; cursor:pointer;"
            >
                Hapus
            </button>
        `;

        container.appendChild(row);
        variantOptionIndex++;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('deleteConfirmModal');
        const message = document.getElementById('deleteConfirmMessage');
        const cancelButton = document.getElementById('deleteConfirmCancel');
        const confirmButton = document.getElementById('deleteConfirmSubmit');

        let deleteFormToSubmit = null;

        document.querySelectorAll('.delete-confirm-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                deleteFormToSubmit = form;
                message.textContent = form.dataset.confirm || 'Yakin ingin menghapus data ini?';
                modal.style.display = 'flex';
            });
        });

        cancelButton.addEventListener('click', function () {
            modal.style.display = 'none';
            deleteFormToSubmit = null;
        });

        confirmButton.addEventListener('click', function () {
            if (deleteFormToSubmit) {
                deleteFormToSubmit.submit();
            }
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.style.display = 'none';
                deleteFormToSubmit = null;
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.style.display === 'flex') {
                modal.style.display = 'none';
                deleteFormToSubmit = null;
            }
        });
    });
</script>

@endsection