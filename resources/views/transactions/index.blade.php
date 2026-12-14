@extends('layouts.app')
@section('content')

<style>

    [x-cloak] {
        display: none !important;
    }

    /* =================================
       HALAMAN TRANSAKSI
    ================================= */

    .transaction-page {
        padding: 30px;
        background: #F7F1E8;
        min-height: calc(100vh - 70px);
    }

    .transaction-header {
        margin-bottom: 25px;
    }

    .transaction-title {
        font-size: 28px;
        font-weight: 800;
        color: #38251D;
        margin: 0;
    }

    .transaction-subtitle {
        color: #78716c;
        font-size: 14px;
        margin-top: 6px;
    }

    /* =================================
       LAYOUT
    ================================= */

    .transaction-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 390px;
        gap: 22px;
        align-items: start;
    }

    /* =================================
       PRODUK
    ================================= */

    .product-section {
        background: white;
        border-radius: 16px;
        padding: 22px;
        border: 1px solid #E8DCCF;
        box-shadow: 0 5px 20px rgba(154, 52, 18, 0.06);
    }

    .search-area {
        display: grid;
        grid-template-columns: 1fr 230px;
        gap: 14px;
        margin-bottom: 22px;
    }

    .input-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #4b5563;
        margin-bottom: 7px;
    }

    .input-group input,
    .input-group select {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #d5dae4;
        border-radius: 10px;
        outline: none;
        font-size: 13px;
        background: white;
        transition: .2s;
    }

    .input-group input:focus,
    .input-group select:focus {
        border-color: #B77B4B;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, .10);
    }

    /* =================================
       HEADER DAFTAR PRODUK
    ================================= */

    .product-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .product-title {
        font-size: 17px;
        font-weight: 750;
        color: #292524;
        margin: 0;
    }

    .product-count {
        background: #fff0e6;
        color: #684332;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    /* =================================
       GRID PRODUK
    ================================= */

    .product-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .product-card {
        background: #fffaf7;
        border: 1px solid #f3e4da;
        border-radius: 14px;
        padding: 16px;
        transition: .2s ease;
    }

        .product-card-image {
        width: 100%;
        height: 145px;
        object-fit: cover;
        display: block;
        margin-bottom: 12px;
        border-radius: 10px;
        background: #F7F1E8;
    }

    .product-card-image-placeholder {
        width: 100%;
        height: 145px;
        margin-bottom: 12px;
        border: 1px dashed #D6C2B2;
        border-radius: 10px;
        background: #F7F1E8;
        color: #A18A7A;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .product-card:hover {
        transform: translateY(-3px);
        border-color: #B77B4B;
        box-shadow: 0 7px 18px rgba(234, 88, 12, .10);
    }

    .product-name {
        font-size: 14px;
        font-weight: 700;
        color: #292524;
    }

    .product-sku {
        font-size: 11px;
        color: #8b94a5;
        margin-top: 4px;
    }

    .product-category {
        font-size: 11px;
        color: #78716c;
        margin-top: 3px;
    }

    .product-price {
        font-size: 17px;
        font-weight: 800;
        color: #B77B4B;
        margin-top: 13px;
    }

    .stock-badge {
        display: inline-block;
        margin-top: 8px;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .stock-available {
        background: #dcfce7;
        color: #15803d;
    }

    .stock-empty {
        background: #fee2e2;
        color: #b91c1c;
    }

    .add-product {
        width: 100%;
        border: none;
        margin-top: 13px;
        padding: 10px;
        border-radius: 9px;
        background: #B77B4B;
        color: white;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .add-product:hover {
        background: #684332;
    }

    .add-product:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
    }

    /* =================================
       PAGINATION
    ================================= */

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 22px;
        flex-wrap: wrap;
    }

    .pagination-wrapper button {
        padding: 9px 14px;
        border-radius: 8px;
        border: 1px solid #E8DCCF;
        background: white;
        color: #38251D;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .pagination-wrapper button:hover:not(:disabled) {
        background: #fff0e6;
    }

    .pagination-wrapper button.active {
        background: #B77B4B;
        border-color: #B77B4B;
        color: white;
    }

    .pagination-wrapper button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    /* =================================
       KERANJANG
    ================================= */

    .cart-section {
        background: white;
        border-radius: 16px;
        padding: 22px;
        border: 1px solid #E8DCCF;
        box-shadow: 0 5px 20px rgba(154, 52, 18, .06);
        position: sticky;
        top: 20px;
    }

    .cart-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .cart-title {
        font-size: 18px;
        font-weight: 750;
        color: #292524;
        margin: 0;
    }

    .cart-count {
        font-size: 12px;
        color: #78716c;
        margin-top: 3px;
    }

    .cart-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #fff0e6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    /* =================================
       KERANJANG KOSONG
    ================================= */

    .empty-cart {
        padding: 35px 15px;
        text-align: center;
        border: 1px dashed #E8DCCF;
        border-radius: 13px;
        background: #fffbf8;
    }

    .empty-cart-icon {
        font-size: 36px;
        margin-bottom: 10px;
    }

    .empty-cart-title {
        font-size: 13px;
        font-weight: 700;
        color: #57534e;
    }

    .empty-cart-text {
        font-size: 11px;
        color: #a8a29e;
        margin-top: 5px;
    }

    /* =================================
       ITEM KERANJANG
    ================================= */

   .cart-items {
    display: flex;
    flex-direction: column;
    gap: 10px;

    /* SCROLL KERANJANG */
    max-height: 350px;
    overflow-y: auto;
    overflow-x: hidden;
    padding-right: 6px;
    }

    /* Tampilan scrollbar */
    .cart-items::-webkit-scrollbar {
        width: 6px;
    }

    .cart-items::-webkit-scrollbar-track {
        background: #fff0e6;
        border-radius: 10px;
    }

    .cart-items::-webkit-scrollbar-thumb {
        background: #fdba74;
        border-radius: 10px;
    }

    .cart-items::-webkit-scrollbar-thumb:hover {
        background: #684332;
    }

    .cart-item {
        padding: 13px;
        border: 1px solid #f3e4da;
        border-radius: 12px;
        background: #fffaf7;
    }

    .cart-item-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .cart-item-name {
        font-size: 13px;
        font-weight: 700;
        color: #292524;
    }

    .cart-item-price {
        font-size: 11px;
        color: #78716c;
        margin-top: 3px;
    }

    .remove-item {
        border: none;
        background: transparent;
        color: #ef4444;
        font-weight: 700;
        cursor: pointer;
        font-size: 15px;
    }

    .cart-item-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
        gap: 8px;
    }

    /* =================================
   KONTROL JUMLAH PRODUK
================================= */

.quantity-control {
    display: inline-flex;
    align-items: center;
    height: 36px;
    width: 125px;
    border: 1px solid #E8DCCF;
    border-radius: 9px;
    overflow: hidden;
    background: #ffffff;
    box-sizing: border-box;
}

.quantity-control button {
    width: 36px;
    height: 100%;
    flex-shrink: 0;
    border: none;
    background: #fffaf7;
    color: #38251D;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.quantity-control button:hover {
    background: #ffedd5;
}

.quantity-number {
    flex: 1;
    min-width: 0;
    height: 100%;
    padding: 0;
    border: none;
    border-left: 1px solid #f3e4da;
    border-right: 1px solid #f3e4da;
    border-radius: 0;
    outline: none;
    font-size: 13px;
    font-weight: 700;
    text-align: center;
    color: #292524;
    background: #ffffff;
    box-sizing: border-box;
    appearance: textfield;
    -moz-appearance: textfield;
}

.quantity-number::-webkit-inner-spin-button,
.quantity-number::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

    .cart-subtotal {
        font-size: 13px;
        font-weight: 700;
        color: #292524;
    }

    /* =================================
       TOTAL
    ================================= */

    .cart-total {
        margin-top: 18px;
        padding-top: 17px;
        border-top: 1px solid #f3e4da;
    }

    .subtotal-row {
        display: flex;
        justify-content: space-between;
        color: #78716c;
        font-size: 12px;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
    }

    .total-label {
        font-size: 16px;
        font-weight: 750;
        color: #292524;
    }

    .total-value {
        font-size: 19px;
        font-weight: 800;
        color: #B77B4B;
    }

    /* =================================
       PEMBAYARAN
    ================================= */

    .payment-area {
        margin-top: 18px;
    }

    .payment-area label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #57534e;
        margin-bottom: 7px;
    }

    .payment-area select {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    border: 1px solid #e7c9b5;
    border-radius: 10px;
    outline: none;
    font-size: 13px;
    font-weight: 600;
    color: #44403c;
    background-color: #fffaf5;
    cursor: pointer;
    transition: all .2s ease;
    margin-bottom: 15px;
    }

    .payment-area select:focus {
        border-color: #684332;
        box-shadow: 0 0 0 3px rgba(194, 65, 12, .10);
    }

    .payment-area select:hover {
        border-color: #684332;
    }

    .payment-area input {
        width: 100%;
        box-sizing: border-box;
        padding: 11px;
        border: 1px solid #d5dae4;
        border-radius: 9px;
        outline: none;
        font-size: 14px;
        color: #292524;
        background: white;
        transition: .2s;
    }

    .payment-area input:focus {
        border-color: #B77B4B;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, .10);
    }

    /* =================================
       KEMBALIAN
    ================================= */

    .change-box {
        display: flex;
        justify-content: space-between;
        margin-top: 12px;
        padding: 11px;
        border-radius: 9px;
        background: #ecfdf5;
        color: #15803d;
        font-size: 12px;
    }

    /* =================================
       CHECKOUT
    ================================= */

    .checkout-button {
        width: 100%;
        border: none;
        margin-top: 14px;
        padding: 12px;
        border-radius: 10px;
        background: #16a34a;
        color: white;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 5px 12px rgba(22, 163, 74, .20);
        transition: .2s;
    }

    .checkout-button:hover {
        background: #15803d;
        transform: translateY(-1px);
    }

    /* =================================
       PRODUK TIDAK DITEMUKAN
    ================================= */

    .no-product {
        grid-column: 1 / -1;
        text-align: center;
        padding: 35px;
        color: #a8a29e;
        border: 1px dashed #E8DCCF;
        border-radius: 12px;
        background: #fffbf8;
    }

    /* =================================
       PESAN ERROR
    ================================= */

    .transaction-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 15px 20px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        margin-bottom: 20px;
        font-weight: 600;
    }

    /* =================================
   NOTIFIKASI STOK DARI APLIKASI
================================= */

.stock-notification {
    position: fixed;
    top: 20px;
    right: 25px;
    z-index: 9999;
    width: min(360px, calc(100% - 40px));
    padding: 16px 18px;
    background: #fff1f2;
    border: 1px solid #fecdd3;
    border-left: 5px solid #e11d48;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(190, 18, 60, .12);
    color: #9f1239;
}

.stock-notification-title {
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 5px;
}

.stock-notification-message {
    font-size: 13px;
    line-height: 1.5;
}

.stock-notification-close {
    float: right;
    border: none;
    background: transparent;
    color: #9f1239;
    font-size: 17px;
    font-weight: 700;
    cursor: pointer;
}

.stock-notification-enter {
    transition: all .25s ease;
}

.stock-notification-enter-start {
    opacity: 0;
    transform: translateY(-10px);
}

.stock-notification-enter-end {
    opacity: 1;
    transform: translateY(0);
}

    /* =================================
       RESPONSIVE
    ================================= */

    @media (max-width: 1100px) {

        .transaction-layout {
            grid-template-columns: 1fr;
        }

        .cart-section {
            position: static;
        }

        .product-grid {
            grid-template-columns: repeat(3, 1fr);
        }

    }

    @media (max-width: 800px) {

        .transaction-page {
            padding: 18px;
        }

        .search-area {
            grid-template-columns: 1fr;
        }

        .product-grid {
            grid-template-columns: repeat(2, 1fr);
        }

    }

    @media (max-width: 500px) {

        .product-grid {
            grid-template-columns: 1fr;
        }

        .transaction-title {
            font-size: 24px;
        }

        .product-section,
        .cart-section {
            padding: 16px;
        }

        .cart-item-bottom {
            flex-wrap: wrap;
        }

    }

    .variant-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(41, 37, 36, .55);
}

.variant-modal {
    width: min(480px, 100%);
    max-height: 85vh;
    overflow-y: auto;
    padding: 24px;
    border-radius: 16px;
    background: #fffaf7;
    box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
}

.variant-modal-title {
    margin: 0;
    color: #38251D;
    font-size: 21px;
    font-weight: 800;
}

.variant-modal-product {
    margin: 7px 0 20px;
    color: #78716c;
    font-size: 14px;
}

.variant-modal-options {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.variant-option-label {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 7px;
    color: #38251D;
    font-size: 13px;
    font-weight: 700;
}

.variant-required {
    color: #b91c1c;
    font-size: 11px;
}

.variant-option-select {
    width: 100%;
    box-sizing: border-box;
    padding: 11px 12px;
    border: 1px solid #E8DCCF;
    border-radius: 9px;
    background: white;
    color: #38251D;
}

.variant-no-options,
.variant-modal-error {
    margin-top: 7px;
    color: #b91c1c;
    font-size: 12px;
}

.variant-modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 24px;
}

.variant-cancel-button,
.variant-confirm-button {
    padding: 11px 15px;
    border: none;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.variant-cancel-button {
    background: #f3e4da;
    color: #38251D;
}

.variant-confirm-button {
    background: #B77B4B;
    color: white;
}

.variant-confirm-button:hover {
    background: #684332;
}

/* =================================
   DARK COFFEE - HALAMAN KASIR
================================= */

body[data-theme="dark"] .transaction-page {
    background: #1C1917 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .transaction-title,
body[data-theme="dark"] .product-title,
body[data-theme="dark"] .cart-title,
body[data-theme="dark"] .cart-item-name,
body[data-theme="dark"] .cart-subtotal,
body[data-theme="dark"] .total-label,
body[data-theme="dark"] .input-group label,
body[data-theme="dark"] .payment-area label {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .transaction-subtitle,
body[data-theme="dark"] .product-sku,
body[data-theme="dark"] .product-category,
body[data-theme="dark"] .cart-count,
body[data-theme="dark"] .cart-item-price,
body[data-theme="dark"] .subtotal-row {
    color: #C2ADA0 !important;
}

body[data-theme="dark"] .product-section,
body[data-theme="dark"] .cart-section {
    background: #29211D !important;
    border-color: #4B3A30 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .product-card,
body[data-theme="dark"] .cart-item,
body[data-theme="dark"] .empty-cart,
body[data-theme="dark"] .no-product {
    background: #342922 !important;
    border-color: #4B3A30 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .product-name,
body[data-theme="dark"] .empty-cart-title {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .product-card-image-placeholder {
    background: #49352A !important;
    border-color: #684332 !important;
    color: #C2ADA0 !important;
}

body[data-theme="dark"] .input-group input,
body[data-theme="dark"] .input-group select,
body[data-theme="dark"] .payment-area input,
body[data-theme="dark"] .payment-area select,
body[data-theme="dark"] .quantity-control,
body[data-theme="dark"] .quantity-control button,
body[data-theme="dark"] .quantity-number {
    background: #342922 !important;
    color: #F5EDE6 !important;
    border-color: #684332 !important;
}

body[data-theme="dark"] .quantity-number {
    border-left-color: #684332 !important;
    border-right-color: #684332 !important;
}

body[data-theme="dark"] .quantity-control button:hover {
    background: #49352A !important;
}

body[data-theme="dark"] .product-count,
body[data-theme="dark"] .cart-icon {
    background: #49352A !important;
    color: #D6A16E !important;
}

body[data-theme="dark"] .product-price,
body[data-theme="dark"] .total-value {
    color: #D6A16E !important;
}

body[data-theme="dark"] .cart-total {
    border-top-color: #4B3A30 !important;
}

body[data-theme="dark"] .cart-items::-webkit-scrollbar-track {
    background: #342922 !important;
}

body[data-theme="dark"] .cart-items::-webkit-scrollbar-thumb {
    background: #8B6045 !important;
}

body[data-theme="dark"] .pagination-wrapper button {
    background: #342922 !important;
    color: #F5EDE6 !important;
    border-color: #684332 !important;
}

body[data-theme="dark"] .pagination-wrapper button.active {
    background: #B77B4B !important;
    color: white !important;
}

body[data-theme="dark"] .pagination-wrapper button:hover:not(:disabled) {
    background: #49352A !important;
}

body[data-theme="dark"] .add-product {
    background: #B77B4B !important;
    color: white !important;
}

body[data-theme="dark"] .add-product:hover {
    background: #8F5B3B !important;
}

body[data-theme="dark"] .add-product:disabled {
    background: #57504A !important;
    color: #C2ADA0 !important;
}

body[data-theme="dark"] .empty-cart-text {
    color: #C2ADA0 !important;
}



    /* =================================
       SCROLL INDEPENDEN PRODUK & KERANJANG
       Berlaku untuk tampilan desktop
    ================================= */

    @media (min-width: 1101px) {
        .transaction-page {
            height: calc(100vh - 70px);
            min-height: 0;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .transaction-header {
            flex: 0 0 auto;
        }

        .transaction-layout {
            /* Kompensasi body zoom: 0.75 pada layouts.app */
            flex: 0 0 auto;
            height: calc((100vh - 90px) / 0.75);
            min-height: 760px;
            min-width: 0;
            align-items: stretch;
            grid-template-rows: minmax(0, 1fr);
        }

        .product-section {
            min-height: 0;
            height: 100%;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .product-grid {
            flex: 1 1 auto;
            min-height: 0;
            align-content: start;
            align-items: start;
            grid-auto-rows: max-content;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 2px 7px 8px 2px;
        }

        /* Kartu produk mempertahankan tinggi normal, tidak dipaksa mengecil */
        .product-card {
            height: auto;
            min-height: 0;
            align-self: start;
        }

        .product-grid::-webkit-scrollbar,
        .cart-section::-webkit-scrollbar {
            width: 7px;
        }

        .product-grid::-webkit-scrollbar-track,
        .cart-section::-webkit-scrollbar-track,
        .cart-items::-webkit-scrollbar-track {
            background: #F7F1E8;
            border-radius: 10px;
        }

        .product-grid::-webkit-scrollbar-thumb,
        .cart-section::-webkit-scrollbar-thumb,
        .cart-items::-webkit-scrollbar-thumb {
            background: #B99A82;
            border-radius: 10px;
        }

        .product-grid::-webkit-scrollbar-thumb:hover,
        .cart-section::-webkit-scrollbar-thumb:hover,
        .cart-items::-webkit-scrollbar-thumb:hover {
            background: #684332;
        }

        .cart-section {
            height: 100%;
            max-height: 100%;
            min-height: 0;
            box-sizing: border-box;
            position: static;
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Scroll pertama: daftar item yang sudah masuk keranjang */
        .cart-items {
            max-height: 230px;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 6px;
            overscroll-behavior: contain;
        }

        /* Scroll kedua: total, pelanggan, pembayaran, dan checkout */
        .cart-section {
            overscroll-behavior: contain;
        }
    }

    /* Catatan produk: ganti latar biru menjadi warna kopi */
    .cart-item-note {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 10px;
        border: 1px solid #D6C2B2;
        border-radius: 8px;
        background: #F7F1E8 !important;
        color: #352820 !important;
        font-family: inherit;
        font-size: 13px;
        line-height: 1.45;
        resize: vertical;
        outline: none;
    }

    .cart-item-note::placeholder {
        color: #927B6A;
        opacity: 1;
    }

    .cart-item-note:focus {
        border-color: #B77B4B;
        box-shadow: 0 0 0 3px rgba(183, 123, 75, .14);
    }

    body[data-theme="dark"] .cart-item-note {
        background: #342922 !important;
        color: #F5EDE6 !important;
        border-color: #684332 !important;
    }

    body[data-theme="dark"] .cart-item-note::placeholder {
        color: #C2ADA0;
    }

    body[data-theme="dark"] .cart-items::-webkit-scrollbar-track {
        background: #342922 !important;
    }

    body[data-theme="dark"] .cart-items::-webkit-scrollbar-thumb {
        background: #8B6045 !important;
    }

    body[data-theme="dark"] .product-grid::-webkit-scrollbar-track,
    body[data-theme="dark"] .cart-section::-webkit-scrollbar-track,
    body[data-theme="dark"] .cart-items::-webkit-scrollbar-track {
        background: #342922;
    }

    body[data-theme="dark"] .product-grid::-webkit-scrollbar-thumb,
    body[data-theme="dark"] .cart-section::-webkit-scrollbar-thumb,
    body[data-theme="dark"] .cart-items::-webkit-scrollbar-thumb {
        background: #8B6045;
    }

    /* Pada tablet dan ponsel, halaman kembali mengikuti alur normal */
    @media (max-width: 1100px) {
        .transaction-page {
            height: auto;
            min-height: calc(100vh - 70px);
            display: block;
            overflow: visible;
        }

        .transaction-layout {
            display: grid;
            grid-template-rows: auto;
        }

        .product-section {
            height: auto;
            display: block;
            overflow: visible;
        }

        .product-grid {
            overflow: visible;
            max-height: none;
        }

        .cart-section {
            height: auto;
            max-height: none;
            overflow: visible;
        }

        .cart-items {
            max-height: 350px;
            overflow-y: auto;
            overflow-x: hidden;
        }
    }

    @media (min-width: 1101px) {
        .transaction-page {
            height: calc((100vh - 70px) / 0.75) !important;
            min-height: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
        }

        .transaction-layout {
            height: calc((100vh - 170px) / 0.75) !important;
            min-height: 600px !important;
            flex: 0 0 auto !important;
            align-items: stretch !important;
        }

        .product-section,
        .cart-section {
            height: 100% !important;
            min-height: 0 !important;
            box-sizing: border-box !important;
        }

        .product-section {
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
        }

        .product-grid {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            overflow-y: auto !important;
        }

        .cart-section {
            display: flex !important;
            flex-direction: column !important;
            overflow-y: auto !important;
        }

        .cart-items {
            flex: 0 0 auto !important;
            max-height: 230px !important;
            overflow-y: auto !important;
        }
    }
</style>


<div x-data="cart()" class="transaction-page">
        {{-- NOTIFIKASI STOK DARI APLIKASI --}}

    <div
        x-cloak
        x-show="notification"
        x-transition
        class="stock-notification"
        role="alert"
    >
        <button
            type="button"
            class="stock-notification-close"
            @click="notification = ''"
        >
            Ã—
        </button>

        <div class="stock-notification-title">
            Transaksi Tidak Dapat Dilanjutkan
        </div>

        <div
            class="stock-notification-message"
            x-text="notification"
        ></div>
    </div>


    {{-- HEADER --}}

    <div class="transaction-header">

        <h1 class="transaction-title">
            Transaksi
        </h1>

        <p class="transaction-subtitle">
            Kelola transaksi penjualan hari ini
        </p>

    </div>


    {{-- LAYOUT --}}

    <div class="transaction-layout">

        {{-- DAFTAR PRODUK --}}

        <div class="product-section">

            {{-- SEARCH --}}

            <div class="search-area">

                <div class="input-group">

                    <label>
                        Cari Produk
                    </label>

                    <input
                        type="text"
                        x-model="search"
                        x-on:input="search = $event.target.value"
                        placeholder="Cari nama produk atau SKU..."
                    >

                </div>


                {{-- KATEGORI --}}

                <div class="input-group">

                    <label>
                        Kategori
                    </label>

                    <select
                        x-model="selectedCategory"
                        @change="selectedCategory = $event.target.value"
                    >

                        <option value="">
                            Semua Kategori
                        </option>

                        @foreach ($categories as $category)

                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>

                </div>

            </div>


            {{-- HEADER PRODUK --}}

            <div class="product-header">

                <h2 class="product-title">
                    Daftar Produk
                </h2>

                <span class="product-count">
                    {{ $products->count() }} produk
                </span>

            </div>


            {{-- GRID PRODUK --}}

            <div class="product-grid">

                @forelse ($products as $product)

                    <div
                        class="product-card"
                        data-name="{{ strtolower($product->name) }}"
                        data-sku="{{ strtolower($product->sku) }}"
                        data-category="{{ $product->category_id }}"
                        x-cloak
                        x-show="
                            matchesProduct(
                                @js($product->name),
                                @js($product->sku),
                                @js($product->category_id)
                            )
                            && paginatedProducts.includes($el)
                        "
                    >

                                                @if ($product->image_path)
                            <img
                                src="{{ asset('storage/' . $product->image_path) }}"
                                alt="Foto {{ $product->name }}"
                                class="product-card-image"
                                loading="lazy">
                        @else
                            <div class="product-card-image-placeholder">
                                Belum ada foto
                            </div>
                        @endif

                        <div class="product-name">
                            {{ $product->name }}
                        </div>

                        <div class="product-sku">
                            SKU: {{ $product->sku }}
                        </div>

                        <div class="product-category">
                            {{ $product->category->name ?? '-' }}
                        </div>

                        <div class="product-price">
                            Rp {{ number_format($product->sell_price, 0, ',', '.') }}
                        </div>

                        @if ($product->stock > 0)

                            <span class="stock-badge stock-available">
                                Stok {{ $product->stock }}
                            </span>

                        @else

                            <span class="stock-badge stock-empty">
                                Stok Habis
                            </span>

                        @endif

                        <button
                        type="button"
                        class="add-product"
                        @click="add({
                            id: {{ $product->id }},
                            name: @js($product->name),
                            price: {{ $product->sell_price }},
                            stock: {{ $product->stock }},
                            variants: @js(
                                $product->variants->map(fn ($variant) => [
                                    'id' => $variant->id,
                                    'name' => $variant->name,
                                    'is_required' => (bool) $variant->is_required,
                                    'options' => $variant->options->map(fn ($option) => [
                                        'id' => $option->id,
                                        'name' => $option->name,
                                        'additional_price' => (float) $option->additional_price,
                                    ])->values(),
                                ])->values()
                            )
                        })"
                        @if ($product->stock <= 0)
                            disabled
                        @endif
                    >
                        + Tambah
                    </button>

                    </div>

                @empty

                    <div class="no-product">
                        Belum ada produk.
                    </div>

                @endforelse

            </div>


            {{-- PAGINATION PRODUK --}}

            <div
                class="pagination-wrapper"
                x-show="totalPages > 1"
            >

                <button
                    type="button"
                    @click="currentPage--"
                    :disabled="currentPage === 1"
                >
                    Sebelumnya
                </button>

                <template
                    x-for="page in Array.from({length: totalPages}, (_, i) => i + 1)"
                    :key="page"
                >

                    <button
                        type="button"
                        @click="currentPage = page"
                        x-text="page"
                        :class="currentPage === page ? 'active' : ''"
                    ></button>

                </template>

                <button
                    type="button"
                    @click="currentPage++"
                    :disabled="currentPage === totalPages"
                >
                    Selanjutnya
                </button>

            </div>

        </div>


        {{-- KERANJANG --}}

        <div class="cart-section">

            {{-- HEADER --}}

            <div class="cart-header">

                <div>

                    <h2 class="cart-title">
                        Keranjang
                    </h2>

                    <div class="cart-count">
                        <span x-text="items.length"></span>
                        jenis produk
                    </div>

                </div>

                <div class="cart-icon">
                    &#128722;
                </div>

            </div>


            {{-- KERANJANG KOSONG --}}

            <div
                x-show="items.length === 0"
                class="empty-cart"
            >

                <div class="empty-cart-icon">
                    &#128722;
                </div>

                <div class="empty-cart-title">
                    Keranjang masih kosong
                </div>

                <div class="empty-cart-text">
                    Pilih produk untuk menambahkannya ke keranjang.
                </div>

            </div>


            {{-- ITEM KERANJANG --}}

            <div
                x-show="items.length > 0"
                class="cart-items"
            >

                <template
                    x-for="item in items"
                    :key="item.key"
                >

                    <div class="cart-item">

                        {{-- ATAS --}}

                        <div class="cart-item-top">

                            <div>

                                <div
                                    class="cart-item-name"
                                    x-text="item.name"
                                ></div>

                                <div class="cart-item-price">
                                    Rp
                                    <span x-text="formatRupiah(item.price)"></span>
                                </div>

                                <div x-show="item.variants && item.variants.length > 0" class="cart-item-variants">
                                    <template x-for="variant in item.variants" :key="`${variant.variant_id}-${variant.option_id}`">
                                        <div>
                                            <span x-text="variant.variant_name"></span>:
                                            <span x-text="variant.option_name"></span>
                                        </div>
                                    </template>
                                </div>

                            </div>

                            <button
                                type="button"
                                class="remove-item"
                                @click="remove(item.key)"
                            >
                                &times;
                            </button>

                        </div>

                        {{-- CATATAN KHUSUS PRODUK --}}

                        <div style="margin-top: 10px; margin-bottom: 12px;">
                            <textarea
                                x-model="item.note"
                                class="cart-item-note"
                                rows="2"
                                maxlength="500"
                                placeholder="Catatan khusus (contoh: tidak pedas, gula sedikit)..."
                            ></textarea>
                        </div>

                        {{-- BAWAH --}}

                        <div class="cart-item-bottom">

                            {{-- QUANTITY --}}

                            <div class="quantity-control">

                                <button
                                    type="button"
                                    @click="decrease(item.key)"
                                >
                                    &minus;
                                </button>

                                <input
                                    type="number"
                                    class="quantity-number"
                                    :value="item.qty"
                                    min="1"
                                    step="1"
                                    @change="updateQuantity(item.key, $event.target.value)"
                                >

                                <button
                                    type="button"
                                    @click="increase(item.key)"
                                >
                                    +
                                </button>

                            </div>

                            {{-- SUBTOTAL --}}

                            <div class="cart-subtotal">
                                Rp
                                <span x-text="formatRupiah(item.price * item.qty)"></span>
                            </div>

                        </div>

                    </div>

                </template>

            </div>


            {{-- TOTAL --}}

            <div
                x-show="items.length > 0"
                class="cart-total"
            >
                <div class="subtotal-row">
                    <span>Subtotal</span>
                    <span>
                        Rp <span x-text="formatRupiah(subtotal)"></span>
                    </span>
                </div>

                <div class="subtotal-row" x-show="discount > 0">
                    <span>
                        Diskon
                        <span x-text="selectedPromotion ? `(${selectedPromotion.name})` : ''"></span>
                    </span>
                    <span>
                        - Rp <span x-text="formatRupiah(discount)"></span>
                    </span>
                </div>

                <div class="subtotal-row" x-show="memberDiscount > 0">
                    <span>Diskon Member (5%)</span>
                    <span>
                        - Rp <span x-text="formatRupiah(memberDiscount)"></span>
                    </span>
                </div>

                <div class="subtotal-row" x-show="pointReward > 0">
                    <span>Potongan Penukaran Poin</span>
                    <span>
                        - Rp <span x-text="formatRupiah(pointReward)"></span>
                    </span>
                </div>

                <div class="subtotal-row" x-show="serviceFee > 0">
                    <span>
                        Biaya Layanan
                        <small x-text="posSettings.service_fee_type === 'percentage'
                            ? `(${posSettings.service_fee_value}%)`
                            : ''"></small>
                    </span>
                    <span>
                        Rp <span x-text="formatRupiah(serviceFee)"></span>
                    </span>
                </div>

                <div class="subtotal-row" x-show="tax > 0">
                    <span>
                        Pajak
                        <small x-text="posSettings.tax_type === 'percentage'
                            ? `(${posSettings.tax_value}%)`
                            : ''"></small>
                    </span>
                    <span>
                        Rp <span x-text="formatRupiah(tax)"></span>
                    </span>
                </div>

                <div class="total-row">
                    <span class="total-label">Total</span>
                    <span class="total-value">
                        Rp <span x-text="formatRupiah(total)"></span>
                    </span>
                </div>
            </div>


            {{-- PEMBAYARAN --}}

            <div
                x-show="items.length > 0"
                    class="payment-area"
            >

            <label for="order_type_select">
                Tipe Pesanan
            </label>

            <select
                id="order_type_select"
                x-model="orderType"
                required
            >
                <option value="dine_in">Dine In (Makan di Tempat)</option>
                <option value="take_away">Take Away (Dibawa Pulang)</option>
            </select>

            {{-- PELANGGAN --}}

            <label for="customer_select">
                Pelanggan
            </label>

            <select
                id="customer_select"
                name="customer_id"
                x-model="customerId"
                style="width: 100%; margin-bottom: 15px;"
            >
                <option value="">Pelanggan Umum</option>

                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}">
                        {{ $customer->name }}
                        @if ($customer->is_member)
                            - Member ({{ $customer->member_number }})
                        @else
                            - Reguler
                        @endif
                    </option>
                @endforeach
            </select>

            {{-- PENUKARAN POIN MEMBER --}}
            <div
                x-show="selectedCustomer && selectedCustomer.is_member"
                x-cloak
                style="margin-bottom: 15px; padding: 12px; background: #f7f1e8; border-radius: 8px;"
            >
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">
                    Tukarkan Poin Member
                </label>

                <div style="font-size: 13px; margin-bottom: 8px;">
                    Saldo poin:
                    <strong x-text="formatRupiah(availablePoints)"></strong> poin
                </div>

                <input
                    type="number"
                    x-model.number="redeemPoints"
                    min="0"
                    step="100"
                    :max="availablePoints"
                    placeholder="Masukkan jumlah poin"
                    style="width: 100%;"
                >

                <div style="font-size: 12px; margin-top: 6px; color: #684332;">
                    Minimal 100 poin. Setiap 100 poin bernilai Rp5.000.
                </div>

                <div
                    x-show="redeemPoints >= 100"
                    style="font-size: 13px; margin-top: 6px; font-weight: 600;"
                >
                    Potongan:
                    Rp <span x-text="formatRupiah(pointReward)"></span>
                </div>
            </div>

            <label for="promotion_select">
                Promosi
            </label>

            <select
                id="promotion_select"
                x-model="promotionId"
                style="width: 100%; margin-bottom: 15px;"
            >
                <option value="">Tanpa Promosi</option>

                @foreach ($promotions as $promotion)
                    <option value="{{ $promotion->id }}">
                        {{ $promotion->name }}
                        ({{ $promotion->discount_type === 'percentage'
                            ? rtrim(rtrim(number_format($promotion->discount_value, 2, '.', ''), '0'), '.') . '%'
                            : 'Rp ' . number_format($promotion->discount_value, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
            
            <label for="payment_method_select">
                Metode Pembayaran
            </label>

            <select
    id="payment_method_select"
    x-model="paymentMethod"
    @change="qrisModalOpen = selectedPaymentMethodCode.toLowerCase() === 'qris'"
    required
    style="width: 100%; margin-bottom: 15px;"
>
    @foreach ($paymentMethods as $method)
        <option
            value="{{ $method->id }}"
            data-code="{{ $method->code }}"
        >
            {{ $method->name }}
        </option>
    @endforeach
</select>

{{-- POPUP QRIS --}}
<div
    x-cloak
    x-show="qrisModalOpen"
    x-transition
    @click.self="qrisModalOpen = false"
    @keydown.escape.window="qrisModalOpen = false"
    style="
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: rgba(0,0,0,.65);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    "
>
    <div style="
        width: 100%;
        max-width: 380px;
        background: #fff;
        border-radius: 18px;
        padding: 24px;
        text-align: center;
        color: #352820;
        position: relative;
        box-shadow: 0 20px 60px rgba(0,0,0,.25);
    ">

        <button
            type="button"
            @click="qrisModalOpen = false"
            style="
                position: absolute;
                top: 10px;
                right: 15px;
                border: none;
                background: transparent;
                font-size: 27px;
                color: #684332;
                cursor: pointer;
            "
        >&times;</button>

        <h2 style="font-size: 22px; font-weight: 800;">
            RUANG SEDUH
        </h2>

        <p style="margin: 5px 0 15px; color: #684332;">
            Pembayaran QRIS
        </p>

        <img
            src="{{ asset('images/qris-ruang-seduh.png') }}"
            alt="Contoh QRIS RUANG SEDUH"
            style="
                width: 100%;
                max-width: 290px;
                display: block;
                margin: auto;
                border-radius: 8px;
            "
        >

        <div style="
            margin-top: 15px;
            padding: 12px;
            background: #F7F1E8;
            border-radius: 10px;
        ">
            <div style="font-size: 12px; color: #684332;">
                Total Pembayaran
            </div>

            <strong style="font-size: 22px; color: #352820;">
                Rp <span x-text="formatRupiah(total)"></span>
            </strong>
        </div>

        <p style="
            font-size: 11px;
            color: #9b3d2e;
            margin-top: 12px;
        ">
            QRIS ini hanya contoh tampilan dan bukan kode pembayaran aktif.
        </p>

        <button
            type="button"
            @click="qrisModalOpen = false"
            style="
                width: 100%;
                margin-top: 12px;
                padding: 12px;
                border: none;
                border-radius: 9px;
                background: #684332;
                color: white;
                font-weight: 700;
                cursor: pointer;
            "
        >
            Tutup
        </button>

    </div>
</div>

            <div x-show="isCashPayment">

                <label for="paid_amount_input">
                    Uang Dibayar
                </label>

                <input
                    type="text"
                    id="paid_amount_input"
                    inputmode="numeric"
                    autocomplete="off"
                    placeholder="Masukkan uang pembayaran"
                    :value="paid > 0 ? formatRupiah(paid) : ''"
                    @input="updatePaid($event)"
                >

                <div
                    x-show="paymentError"
                    x-text="paymentError"
                    class="transaction-error"
                    role="alert"
                    style="margin-top: 10px;">
                </div>

            </div>


            {{-- KEMBALIAN --}}

            <div
                x-show="items.length > 0 && isCashPayment && paid >= total"
                class="change-box"
            >

                <span>
                    Kembalian
                </span>

                <strong>
                    Rp
                    <span x-text="formatRupiah(change)"></span>
                </strong>

            </div>


            {{-- FORM CHECKOUT --}}

            <form
                method="POST"
                action="{{ route('transactions.store') }}"
                @submit="if (!prepareCheckout()) $event.preventDefault()"
            >

                @csrf

                {{-- DATA PELANGGAN --}}
                <input
                    type="hidden"
                    name="customer_id"
                    :value="customerId"
                >
                <input
                    type="hidden"
                    name="redeem_points"
                    :value="redeemPoints || 0"
                >

                {{-- DATA ITEM --}}

                <template
                    x-for="(item, index) in items"
                    :key="item.key"
                >

                    <div>

                        <input
                            type="hidden"
                            :name="`items[${index}][product_id]`"
                            :value="item.id"
                        >

                        <input
                            type="hidden"
                            :name="`items[${index}][quantity]`"
                            :value="item.qty"
                        >

                        <input
                    type="hidden"
                    :name="`items[${index}][note]`"
                    :value="item.note"
                >

                <template x-for="variant in item.variants" :key="`${variant.variant_id}-${variant.option_id}`">
                    <input
                        type="hidden"
                        :name="`items[${index}][variants][${variant.variant_id}]`"
                        :value="variant.option_id"
                    >
                    </template>

                    </div>

                </template>


                {{-- UANG DIBAYAR --}}

                <input
                    type="hidden"
                    name="paid_amount"
                    :value="isCashPayment ? paid : total"
                >

                {{-- METODE PEMBAYARAN --}}

                <input
                    type="hidden"
                    name="payment_method"
                    :value="paymentMethod"
                >

                {{-- PROMOSI --}}

                <input
                    type="hidden"
                    name="promotion_id"
                    :value="promotionId"
                >

                {{-- TIPE PESANAN --}}

                <input
                    type="hidden"
                    name="order_type"
                    :value="orderType"
                >

                {{-- CHECKOUT --}}

                <button
                    type="submit"
                    x-show="items.length > 0"
                    class="checkout-button"
                >
                    Checkout
                </button>

            </form>

        </div>

    </div>

</div>

{{-- MODAL PILIHAN VARIAN --}}
<div
    x-cloak
    x-show="variantModalOpen"
    x-transition
    class="variant-modal-overlay"
    @click.self="closeVariantModal()"
>
    <div
        class="variant-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="variant-modal-title"
    >
        <h2 id="variant-modal-title" class="variant-modal-title">
            Pilih Varian
        </h2>

        <p
            class="variant-modal-product"
            x-text="variantProduct ? variantProduct.name : ''"
        ></p>

        <template
            x-if="variantProduct && variantProduct.variants.length > 0"
        >
            <div class="variant-modal-options">
                <template
                    x-for="variant in variantProduct.variants"
                    :key="variant.id"
                >
                    <div class="variant-option-group">
                        <label
                            class="variant-option-label"
                            :for="`variant-${variant.id}`"
                        >
                            <span x-text="variant.name"></span>
                            <span
                                x-show="variant.is_required"
                                class="variant-required"
                            >Wajib</span>
                        </label>

                        <select
                            class="variant-option-select"
                            :id="`variant-${variant.id}`"
                            x-model="variantSelections[variant.id]"
                        >
                            <option value="">Pilih <span x-text="variant.name"></span></option>

                            <template
                                x-for="option in variant.options"
                                :key="option.id"
                            >
                                <option
                                    :value="option.id"
                                    x-text="option.additional_price > 0
                                        ? `${option.name} (+${formatRupiah(option.additional_price)})`
                                        : option.name"
                                ></option>
                            </template>
                        </select>

                        <p
                            x-show="variant.options.length === 0"
                            class="variant-no-options"
                        >
                            Belum ada pilihan aktif untuk varian ini.
                        </p>
                    </div>
                </template>
            </div>
        </template>

        <div
            x-show="variantError"
            x-text="variantError"
            class="variant-modal-error"
            role="alert"
        ></div>

        <div class="variant-modal-actions">
            <button
                type="button"
                class="variant-cancel-button"
                @click="closeVariantModal()"
            >
                Batal
            </button>

            <button
                type="button"
                class="variant-confirm-button"
                @click="confirmVariants()"
            >
                Tambahkan ke Keranjang
            </button>
        </div>
    </div>
</div>

@push('scripts')

<script>

function cart() {
    return {
        items: [],
        customerId: '',
        redeemPoints: 0,
        customers: @json($customers->values()),
        posSettings: @json($posSettings),

        orderType: 'dine_in',
        promotionId: '',
        promotions: @json($promotions->values()),
        paymentMethod: @json($paymentMethods->first()?->id),
        qrisModalOpen: false,
        paymentMethodCodes: @json($paymentMethods->pluck('code', 'id')),
        get selectedPaymentMethodCode() {
            return this.paymentMethodCodes[this.paymentMethod] || '';
        },

        get isCashPayment() {
            return this.selectedPaymentMethodCode === 'cash';
        },

        paid: 0,

        paymentError: '',

        notification: '',

        notificationTimeout: null,
        variantModalOpen: false,
        variantProduct: null,
        variantSelections: {},
        variantError: '',

        showNotification(message) {

            this.notification = message;

            clearTimeout(this.notificationTimeout);

            this.notificationTimeout = setTimeout(() => {
                this.notification = '';
            }, 4000);

        },

        updateQuantity(id, value) {

            let item = this.items.find(
                item => item.id === id
            );

            if (!item) {
                return;
            }

            let quantity = Number(value);

            if (!Number.isInteger(quantity) || quantity < 1) {
                item.qty = 1;
                return;
            }

            if (quantity > item.stock) {

                this.showNotification(
                    `Stok ${item.name} tidak mencukupi. Stok tersedia hanya ${item.stock}.`
                );

                item.qty = item.stock;

                return;
            }

            item.qty = quantity;

        },

        // PAGINATION PRODUK
        currentPage: 1,
        perPage: 10,

        init() {

            this.$watch('customerId', () => {
                this.redeemPoints = 0;
            });

            this.$watch('search', () => {
                this.currentPage = 1;
            });

            this.$watch('selectedCategory', () => {
                this.currentPage = 1;
            });

        },


        /* ==========================
           SEARCH
        =========================== */

        search: '',

        selectedCategory: '',


        // DATA PAGINATION

        get filteredProducts() {

            return Array.from(
                document.querySelectorAll('.product-card')
            ).filter(card => {

                return this.matchesProduct(
                    card.dataset.name || '',
                    card.dataset.sku || '',
                    card.dataset.category || ''
                );

            });

        },


        get totalPages() {

            return Math.ceil(
                this.filteredProducts.length / this.perPage
            );

        },


        get paginatedProducts() {

            const start = (this.currentPage - 1) * this.perPage;

            return this.filteredProducts.slice(
                start,
                start + this.perPage
            );

        },


        /* ==========================
           FILTER PRODUK
        =========================== */

        matchesProduct(name, sku, categoryId) {

            let keyword = this.search
                .toLowerCase()
                .trim();

            let productName = name
                .toLowerCase();

            let productSku = sku
                .toLowerCase();

            let matchesSearch =
                productName.includes(keyword) ||
                productSku.includes(keyword);

            let matchesCategory =
                this.selectedCategory === '' ||
                String(categoryId) === String(this.selectedCategory);

            return matchesSearch && matchesCategory;

        },


        /* ==========================
           FORMAT UANG DIBAYAR
        =========================== */

       
updatePaid(event) {

    // Ambil angka saja.
    let value = event.target.value.replace(/\D/g, '');

    // Simpan nilai pembayaran.
    this.paid = value === ''
        ? 0
        : Number(value);

    // Tampilkan format Rupiah.
    event.target.value = value === ''
        ? ''
        : this.formatRupiah(this.paid);

    // Validasi pembayaran.
    if (value === '') {

        this.paymentError = 'Uang pembayaran wajib diisi.';

    } else if (this.paid < this.total) {

        this.paymentError = 'Uang pembayaran kurang dari total transaksi.';

    } else {

        this.paymentError = '';

    }

},


        /* ==========================
           VALIDASI CHECKOUT
        =========================== */

       prepareCheckout() {

            if (this.items.length === 0) {
                alert('Keranjang masih kosong.');
                return false;
            }

            const points = Number(this.redeemPoints) || 0;

            // Validasi penukaran poin.
            if (points < 0 || !Number.isInteger(points)) {
                this.paymentError = 'Jumlah poin tidak valid.';
                return false;
            }

            if (points > 0) {

                if (!this.selectedCustomer || !this.selectedCustomer.is_member) {
                    this.paymentError = 'Penukaran poin hanya berlaku untuk pelanggan Member.';
                    return false;
                }

                if (points < 100) {
                    this.paymentError = 'Minimal penukaran adalah 100 poin.';
                    return false;
                }

                if (points % 100 !== 0) {
                    this.paymentError = 'Penukaran poin harus dalam kelipatan 100.';
                    return false;
                }

                if (points > this.availablePoints) {
                    this.paymentError = 'Saldo poin pelanggan tidak mencukupi.';
                    return false;
                }

                const amountBeforeReward = Math.max(
                    0,
                    this.subtotal - this.discount - this.memberDiscount
                );

                if (this.pointReward > amountBeforeReward) {
                    this.paymentError = 'Nilai penukaran poin melebihi total belanja.';
                    return false;
                }
            }

            // Pembayaran selain tunai otomatis lunas.
            if (!this.isCashPayment) {
                this.paid = this.total;
                this.paymentError = '';
                return true;
            }

            // Validasi pembayaran tunai.
            if (!Number.isFinite(this.paid) || this.paid < 0) {
                this.paymentError = 'Uang pembayaran tidak valid.';
                return false;
            }

            if (this.total > 0 && this.paid <= 0) {
                this.paymentError = 'Uang pembayaran wajib diisi dengan benar.';
                return false;
            }

            if (this.paid < this.total) {
                this.paymentError = 'Uang pembayaran kurang dari total transaksi.';
                return false;
            }

            this.paymentError = '';

            return true;
        },


        /* ==========================
           TAMBAH PRODUK
        =========================== */

       add(product) {
            if (product.variants && product.variants.length > 0) {
                this.variantProduct = product;
                this.variantSelections = {};
                this.variantError = '';
                this.variantModalOpen = true;
                return;
            }

            this.addToCart(product, []);
        },

        closeVariantModal() {
            this.variantModalOpen = false;
            this.variantProduct = null;
            this.variantSelections = {};
            this.variantError = '';
        },

        confirmVariants() {
            if (!this.variantProduct) {
                return;
            }

            const product = this.variantProduct;
            const selectedVariants = [];

            for (const variant of product.variants) {
                const selectedOptionId = this.variantSelections[variant.id];

                if (variant.is_required && !selectedOptionId) {
                    this.variantError = `Pilih ${variant.name} terlebih dahulu.`;
                    return;
                }

                if (!selectedOptionId) {
                    continue;
                }

                const option = variant.options.find(
                    option => String(option.id) === String(selectedOptionId)
                );

                if (!option) {
                    this.variantError = `Pilihan ${variant.name} tidak valid.`;
                    return;
                }

                selectedVariants.push({
                    variant_id: variant.id,
                    variant_name: variant.name,
                    option_id: option.id,
                    option_name: option.name,
                    additional_price: Number(option.additional_price) || 0,
                });
            }

            this.addToCart(product, selectedVariants);
            this.closeVariantModal();
        },

        addToCart(product, selectedVariants = []) {
            const variantKey = selectedVariants
                .map(variant => `${variant.variant_id}-${variant.option_id}`)
                .sort()
                .join('|');

            const key = `${product.id}:${variantKey}`;

            let item = this.items.find(item => item.key === key);

            if (item) {
                if (item.qty >= item.stock) {
                    this.showNotification(
                        `Stok ${item.name} tidak mencukupi. Stok tersedia hanya ${item.stock}.`
                    );
                    return;
                }

                item.qty++;
                return;
            }

            const additionalPrice = selectedVariants.reduce(
                (total, variant) => total + Number(variant.additional_price || 0),
                0
            );

            this.items.push({
                key: key,
                id: product.id,
                name: product.name,
                price: Number(product.price) + additionalPrice,
                stock: Number(product.stock),
                qty: 1,
                note: '',
                variants: selectedVariants,
            });
        },


        /* ==========================
           TAMBAH QTY
        =========================== */

        increase(id) {

            let item = this.items.find(
                item => item.id === id
            );

            if (!item) {
                return;
            }

            if (item.qty >= item.stock) {

                this.showNotification(
                    `Stok ${item.name} tidak mencukupi. Stok tersedia hanya ${item.stock}.`
                );

                return;

            }

            item.qty++;

        },


        /* ==========================
           KURANG QTY
        =========================== */

        decrease(id) {

            let item = this.items.find(
                item => item.id === id
            );

            if (!item) {
                return;
            }

            if (item.qty > 1) {
                item.qty--;
            }

        },


        /* ==========================
           HAPUS ITEM
        =========================== */

        remove(id) {
            this.items = this.items.filter(
                item => item.key !== id
            );
        },

        get subtotal() {
            return this.items.reduce((total, item) => {
                return total + (item.price * item.qty);
            }, 0);
        },

        get selectedCustomer() {
            return this.customers.find(
                customer => String(customer.id) === String(this.customerId)
            ) || null;
        },

        get selectedPromotion() {
            return this.promotions.find(
                promotion => String(promotion.id) === String(this.promotionId)
            ) || null;
        },

        get discount() {
            const promotion = this.selectedPromotion;

            if (!promotion) {
                return 0;
            }

            const value = Number(promotion.discount_value) || 0;

            if (promotion.discount_type === 'percentage') {
                return Math.min(this.subtotal, this.subtotal * value / 100);
            }

            return Math.min(this.subtotal, value);
        },

        get memberDiscount() {
            if (!this.selectedCustomer || !this.selectedCustomer.is_member) {
                return 0;
            }

            const remainingAmount = Math.max(
                0,
                this.subtotal - this.discount
            );

            return Math.round(remainingAmount * 0.05 * 100) / 100;
        },

        get availablePoints() {
            if (!this.selectedCustomer || !this.selectedCustomer.is_member) {
                return 0;
            }

            return Math.max(
                0,
                Number(this.selectedCustomer.points_balance) || 0
            );
        },

        get pointReward() {
            return Math.floor(this.redeemPoints / 100) * 5000;
        },

        get baseAmount() {
            return Math.max(
                0,
                Math.round(
                    (
                        this.subtotal
                        - this.discount
                        - this.memberDiscount
                        - this.pointReward
                    ) * 100
                ) / 100
            );
        },

        get serviceFee() {
            if (!this.posSettings.service_fee_enabled || this.baseAmount <= 0) {
                return 0;
            }

            const value = Number(this.posSettings.service_fee_value) || 0;

            const amount = this.posSettings.service_fee_type === 'percentage'
                ? this.baseAmount * value / 100
                : value;

            return Math.round(amount * 100) / 100;
        },

        get tax() {
            if (!this.posSettings.tax_enabled || this.baseAmount + this.serviceFee <= 0) {
                return 0;
            }

            const taxBase = this.baseAmount + this.serviceFee;
            const value = Number(this.posSettings.tax_value) || 0;

            const amount = this.posSettings.tax_type === 'percentage'
                ? taxBase * value / 100
                : value;

            return Math.round(amount * 100) / 100;
        },

        get total() {
            return Math.round(
                (this.baseAmount + this.serviceFee + this.tax) * 100
            ) / 100;
        },

        /* ==========================
           KEMBALIAN
        =========================== */

        get change() {

            return Math.max(
                0,
                this.paid - this.total
            );

        },


        /* ==========================
           FORMAT RUPIAH
        =========================== */

        formatRupiah(number) {

            return new Intl.NumberFormat(
                'id-ID'
            ).format(Number(number) || 0);

        }

    };

}

</script>
@endpush
@endsection

