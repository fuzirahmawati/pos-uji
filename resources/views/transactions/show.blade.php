@extends('layouts.app')

@section('content')

<style>
    /* ==============================
       HALAMAN STRUK
    ============================== */

    .receipt-page {
        min-height: calc(100vh - 70px);
        background: #F7F1E8;
        padding: 20px 15px;
    }

    .receipt-wrapper {
        max-width: 620px;
        margin: auto;
    }

    .receipt-card {
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(120, 53, 15, 0.08);
        border: 1px solid #E8DCCF;
    }

    /* ==============================
       HEADER TOKO
    ============================== */

    .receipt-header {
        background: linear-gradient(135deg, #38251D, #684332);
        color: white;
        text-align: center;
        padding: 22px 20px;
    }

    .receipt-logo {
        width: 48px;
        height: 48px;
        margin: 0 auto 8px;
        border-radius: 12px;
        background: rgba(255,255,255,.18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .receipt-header h1 {
        margin: 0;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .receipt-header p {
        margin: 5px 0 0;
        font-size: 11px;
        opacity: .9;
        letter-spacing: 1px;
    }

    /* ==============================
       SALAM PEMBUKA
    ============================== */

    .receipt-welcome {
        text-align: center;
        padding: 15px 12px;
        background: #F7F1E8;
        color: #38251D;
        border-bottom: 1px solid #E8DCCF;
    }

    .receipt-welcome strong {
        display: block;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .receipt-welcome span {
        font-size: 11px;
        color: #849078;
    }

    /* ==============================
       BODY
    ============================== */

    .receipt-body {
        padding: 20px;
    }

    /* ==============================
       INFORMASI TOKO
    ============================== */

    .store-info {
        text-align: center;
        margin-bottom: 18px;
        color: #594438;
        font-size: 11px;
        line-height: 1.7;
    }

    .store-info strong {
        display: block;
        color: #38251D;
        font-size: 14px;
    }

    /* ==============================
       INFORMASI INVOICE
    ============================== */

    .invoice-info {
        text-align: center;
        margin-bottom: 18px;
        padding-bottom: 15px;
        border-bottom: 1px dashed #E8DCCF;
    }

    .invoice-label {
        font-size: 10px;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: .8px;
        margin-bottom: 4px;
    }

    .invoice-number {
        font-size: 16px;
        font-weight: 800;
        color: #352820;
    }

    .invoice-date {
        font-size: 11px;
        color: #849078;
        margin-top: 4px;
    }

    .cashier-info {
        margin-top: 9px;
        font-size: 11px;
        color: #594438;
    }

    .cashier-info strong {
        color: #38251D;
    }

    /* ==============================
       INFORMASI VOID
    ============================== */

    .void-info {
        margin-bottom: 18px;
        padding: 14px;
        background: #fee2e2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        color: #991b1b;
    }

    .void-info-title {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 800;
    }

    .void-info-row {
        margin-top: 5px;
        font-size: 12px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    /* ==============================
       DETAIL PRODUK
    ============================== */

    .items-title {
        font-size: 12px;
        font-weight: 700;
        color: #684332;
        margin-bottom: 8px;
    }

    .receipt-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px dashed #E8DCCF;
        gap: 15px;
    }

    .item-name {
        font-size: 13px;
        font-weight: 700;
        color: #352820;
    }

    .item-detail {
        font-size: 10px;
        color: #C9B8A8;
        margin-top: 3px;
    }

    .item-total {
        font-size: 13px;
        font-weight: 700;
        color: #352820;
        text-align: right;
        white-space: nowrap;
    }

    /* ==============================
       RINGKASAN PEMBAYARAN
    ============================== */

    .receipt-summary {
        margin-top: 14px;
        padding: 14px;
        background: #F7F1E8;
        border-radius: 10px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 12px;
        color: #849078;
        gap: 10px;
    }

    .summary-row strong {
        color: #352820;
        font-weight: 700;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #E8DCCF;
    }

    .summary-total span:first-child {
        font-size: 14px;
        font-weight: 700;
        color: #352820;
    }

    .summary-total span:last-child {
        font-size: 18px;
        font-weight: 800;
        color: #684332;
    }

    .change {
        color: #849078 !important;
        font-weight: 700;
    }

    /* ==============================
       UCAPAN TERIMA KASIH
    ============================== */

    .thank-you {
        text-align: center;
        margin-top: 14px;
        padding: 16px 12px;
        border-radius: 10px;
        background: #F7F1E8;
        color: #38251D;
    }

    .thank-you-icon {
        font-size: 20px;
        margin-bottom: 5px;
    }

    .thank-you strong {
        display: block;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .thank-you span {
        font-size: 11px;
        color: #849078;
        line-height: 1.8;
    }

    /* ==============================
       BUTTON
    ============================== */

    .receipt-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 17px;
    }

    .btn-print,
    .btn-back {
        border: none;
        border-radius: 8px;
        padding: 11px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        transition: .2s;
    }

    .btn-print {
        background: #684332;
        color: white;
    }

    .btn-print:hover {
        background: #38251D;
        color: white;
    }

    .btn-back {
        background: #F7F1E8;
        color: #594438;
    }

    .btn-back:hover {
        background: #E8DCCF;
        color: #352820;
    }

    /* ==============================
       MODAL REFUND DAN VOID
    ============================== */

    .void-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(0, 0, 0, 0.55);
        overflow-y: auto;
    }

    .void-modal-box {
        width: 100%;
        max-width: 460px;
        padding: 24px;
        box-sizing: border-box;
        background: #F7F1E8;
        border: 1px solid #E8DCCF;
        border-radius: 14px;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25);
    }

    .void-modal-box h3 {
        margin: 0 0 10px;
        color: #38251D;
        font-size: 18px;
    }

    .void-modal-box p {
        margin: 0 0 18px;
        color: #594438;
        font-size: 13px;
        line-height: 1.6;
    }

    .void-modal-box label {
        display: block;
        margin-bottom: 6px;
        color: #38251D;
        font-size: 13px;
        font-weight: 700;
    }

    .void-modal-box textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 12px;
        border: 1px solid #B77B4B;
        border-radius: 8px;
        background: #fff;
        color: #38251D;
        font: inherit;
        resize: vertical;
    }

    .void-modal-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 16px;
    }

    .void-confirm-btn {
        border: none;
        border-radius: 8px;
        padding: 11px 14px;
        background: #991b1b;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .void-confirm-btn:hover {
        background: #7f1d1d;
    }

    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 600px) {
        .receipt-page {
            padding: 15px 10px;
        }

        .receipt-body {
            padding: 15px;
        }

        .receipt-header {
            padding: 18px;
        }

        .receipt-actions {
            grid-template-columns: 1fr;
        }

        .invoice-number {
            font-size: 14px;
        }

        .void-modal {
            padding: 12px;
        }

        .void-modal-box {
            padding: 18px;
        }

        .void-modal-actions {
            flex-direction: column;
        }

        .void-modal-actions button {
            width: 100%;
        }
    }

        /* ==============================
       DARK COFFEE THEME
    ============================== */

    .receipt-page {
        background: #1C1917;
    }

    .receipt-card {
        background: #29211D;
        border-color: #594438;
    }

    .receipt-welcome {
        background: #29211D;
        color: #F5EDE6;
        border-color: #594438;
    }

    .receipt-welcome span,
    .invoice-date,
    .thank-you span {
        color: #B7A397;
    }

    .store-info {
        color: #B7A397;
    }

    .store-info strong,
    .invoice-number,
    .cashier-info strong,
    .item-name,
    .item-total,
    .summary-row strong,
    .summary-total span:first-child {
        color: #F5EDE6;
    }

    .invoice-label {
        color: #B7A397;
    }

    .invoice-info,
    .receipt-item {
        border-color: #594438;
    }

    .items-title {
        color: #E5C8AF;
    }

    .receipt-summary,
    .thank-you {
        background: #382820;
        color: #F5EDE6;
    }

    .summary-row {
        color: #B7A397;
    }

    .summary-total {
        border-color: #594438;
    }

    .summary-total span:last-child {
        color: #E5C8AF;
    }

    .change {
        color: #A3B18A !important;
    }

    .btn-back {
        background: #382820;
        color: #F5EDE6;
        border: 1px solid #594438;
    }

    .btn-back:hover {
        background: #594438;
        color: #FFFFFF;
    }

    .void-modal-box {
        background: #29211D;
        border-color: #594438;
    }

    .void-modal-box h3,
    .void-modal-box label {
        color: #F5EDE6;
    }

    .void-modal-box p {
        color: #B7A397;
    }

    .void-modal-box textarea {
        background: #382820;
        color: #F5EDE6;
        border-color: #594438;
    }

    .void-modal-box textarea::placeholder {
        color: #B7A397;
    }

    .void-modal-box textarea:focus {
        outline: 2px solid #B77B4B;
    }

    @media (max-width: 600px) {
        .receipt-page {
            background: #1C1917;
        }
    }

    /* ==============================
       PRINT
    ============================== */

    @media print {
        @page {
            margin: 10mm;
        }

        body {
            background: white !important;
        }

        .receipt-page {
            min-height: auto;
            padding: 0;
            background: white;
        }

        .receipt-wrapper {
            max-width: 100%;
        }

        .receipt-card {
            box-shadow: none;
            border: none;
            border-radius: 0;
        }

        .receipt-actions,
        #refund-form,
        #void-form {
            display: none !important;
        }

        .receipt-header,
        .receipt-welcome,
        .receipt-summary,
        .thank-you,
        .void-info {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>

<div class="receipt-page">
    <div class="receipt-wrapper">
        <div class="receipt-card">

            {{-- HEADER TOKO --}}
            <div class="receipt-header">
                <div class="receipt-logo">
                    &#127860;
                </div>

                <h1>RUANG SEDUH</h1>
                <p>COFFEE SHOP</p>
            </div>

            {{-- SALAM PEMBUKA --}}
            <div class="receipt-welcome">
                <strong>
                    Selamat Datang di RUANG SEDUH Coffee Shop!
                </strong>

                <span>
                    Terima kasih telah berkunjung dan berbelanja bersama kami.
                </span>
            </div>

            {{-- BODY --}}
            <div class="receipt-body">

                {{-- INFORMASI TOKO --}}
                <div class="store-info">
                    <strong>RUANG SEDUH</strong>
                    Coffee, Drinks & Good Moments.
                </div>

                {{-- INFORMASI INVOICE --}}
                <div class="invoice-info">
                    <div class="invoice-label">
                        Nomor Invoice
                    </div>

                    <div class="invoice-number">
                        {{ $transaction->invoice_number }}
                    </div>

                    <div class="invoice-date">
                        {{ $transaction->created_at->format('d/m/Y H:i') }}
                    </div>

                    <div class="cashier-info">
                        Tipe Pesanan:
                        <strong>
                            @if ($transaction->order_type === 'dine_in')
                                Dine In (Makan di Tempat)
                            @elseif ($transaction->order_type === 'take_away')
                                Take Away (Dibawa Pulang)
                            @else
                                Tidak Tercatat
                            @endif
                        </strong>
                    </div>

                    <div class="cashier-info">
                        Kasir:
                        <strong>
                            {{ optional($transaction->user)->name ?? 'Kasir' }}
                        </strong>
                    </div>
                </div>

                {{-- INFORMASI VOID --}}
                @if ($transaction->status === 'voided')
                    <div class="void-info">
                        <strong class="void-info-title">
                            Transaksi Dibatalkan (Void)
                        </strong>

                        <div class="void-info-row">
                            Alasan: {{ $transaction->void_reason ?? '-' }}
                        </div>

                        <div class="void-info-row">
                            Waktu:
                            {{ $transaction->voided_at?->format('d/m/Y H:i') ?? '-' }}
                        </div>

                        <div class="void-info-row">
                            Petugas:
                            {{ $transaction->voider?->name ?? '-' }}
                        </div>
                    </div>
                @endif

                {{-- DETAIL PRODUK --}}
                <div class="items-title">
                    Detail Produk
                </div>

                @foreach ($transaction->items as $item)
                    <div class="receipt-item">
                        <div>
                            <div class="item-name">
                                {{ $item->product->name ?? 'Produk' }}
                            </div>

                            <div class="item-detail">
                                {{ $item->quantity }}
                                &times;
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </div>

                            @if (!empty($item->note))
                                <div style="font-size: 12px; color: #B77B4B; margin-top: 5px;">
                                    Catatan: {{ $item->note }}
                                </div>
                            @endif
                        </div>

                        <div class="item-total">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                {{-- RINGKASAN PEMBAYARAN --}}
                <div class="receipt-summary">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <strong>
                            Rp {{ number_format($transaction->subtotal_amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    @if ($transaction->discount_amount > 0)
                        <div class="summary-row">
                            <span>
                                Diskon
                                @if ($transaction->promotion_name)
                                    ({{ $transaction->promotion_name }})
                                @endif
                            </span>
                            <strong>
                                - Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endif

                    @if ($transaction->member_discount_amount > 0)
                        <div class="summary-row">
                            <span>Diskon Member (5%)</span>
                            <strong>
                                - Rp {{ number_format($transaction->member_discount_amount, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endif

                    @if ($transaction->points_reward_amount > 0)
                        <div class="summary-row">
                            <span>Potongan Penukaran Poin ({{ $transaction->points_redeemed }} poin)</span>
                            <strong>
                                - Rp {{ number_format($transaction->points_reward_amount, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endif

                    @if ($transaction->service_fee_enabled && $transaction->service_fee_amount > 0)
                    <div class="summary-row">
                        <span>
                            Biaya Layanan
                            @if ($transaction->service_fee_type === 'percentage')
                                ({{ rtrim(rtrim(number_format($transaction->service_fee_value, 2, '.', ''), '0'), '.') }}%)
                            @endif
                        </span>
                        <strong>
                            Rp {{ number_format($transaction->service_fee_amount, 0, ',', '.') }}
                        </strong>
                    </div>
                @endif

                @if ($transaction->tax_enabled && $transaction->tax_amount > 0)
                    <div class="summary-row">
                        <span>
                            Pajak
                            @if ($transaction->tax_type === 'percentage')
                                ({{ rtrim(rtrim(number_format($transaction->tax_value, 2, '.', ''), '0'), '.') }}%)
                            @endif
                        </span>
                        <strong>
                            Rp {{ number_format($transaction->tax_amount, 0, ',', '.') }}
                        </strong>
                    </div>
                @endif

                    <div class="summary-row">
                        <span>Dibayar</span>
                        <strong>
                            Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="summary-total">
                        <span>Total</span>
                        <span>
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="summary-row" style="margin-top: 12px; margin-bottom: 0;">
                        <span>Kembalian</span>
                        <strong class="change">
                            Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>

                {{-- UCAPAN TERIMA KASIH --}}
                <div class="thank-you">
                    <div class="thank-you-icon">
                        &#10003;
                    </div>

                    <strong>
                        Terima Kasih Telah Berbelanja!
                    </strong>

                    <span>
                        Semoga Anda puas dengan pelayanan kami.<br>
                        Kami tunggu kunjungan Anda kembali di RUANG SEDUH.<br>
                        Selamat menikmati!
                    </span>
                </div>

                {{-- BUTTON --}}
                <div class="receipt-actions">
                    <a
                        href="{{ route('transactions.pdf', $transaction->id) }}"
                        class="btn-print"
                    >
                        Cetak Struk PDF
                    </a>

                    @if ($transaction->status === 'completed' && !$transaction->refunds()->exists())
                        <button
                            type="button"
                            class="btn-back"
                            onclick="openRefundModal();"
                        >
                            Refund Transaksi
                        </button>

                        <button
                            type="button"
                            class="btn-back"
                            onclick="openVoidModal();"
                        >
                            Batalkan Transaksi
                        </button>
                    @endif

                    <a
                        href="{{ route('transactions.index') }}"
                        class="btn-back"
                    >
                        Kembali ke Transaksi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL REFUND --}}
@if ($transaction->status === 'completed' && !$transaction->refunds()->exists())
    <div
        id="refund-form"
        class="void-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="refund-modal-title"
        onclick="if (event.target === this) closeRefundModal();"
    >
        <div class="void-modal-box">
            <h3 id="refund-modal-title">Konfirmasi Refund</h3>

            <p>
                Nominal pengembalian:
                <strong>
                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                </strong>
            </p>

            <form
                action="{{ route('transactions.refund', $transaction->id) }}"
                method="POST"
            >
                @csrf

                <label for="refund-reason">
                    Alasan Refund
                </label>

                <textarea
                    id="refund-reason"
                    name="reason"
                    rows="4"
                    required
                    maxlength="1000"
                    placeholder="Tuliskan alasan pengembalian dana..."
                ></textarea>

                <div class="void-modal-actions">
                    <button type="submit" class="void-confirm-btn">
                        Konfirmasi Refund
                    </button>

                    <button
                        type="button"
                        class="btn-print"
                        onclick="closeRefundModal();"
                    >
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

{{-- MODAL VOID --}}
@if ($transaction->status === 'completed' && !$transaction->refunds()->exists())
    <div
        id="void-form"
        class="void-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="void-modal-title"
        onclick="if (event.target === this) closeVoidModal();"
    >
        <div class="void-modal-box">
            <h3 id="void-modal-title">Konfirmasi Pembatalan Transaksi</h3>

            <p>
                Pembatalan akan mengembalikan stok.
                Proses ini tidak otomatis mengembalikan uang.
            </p>

            <form
                action="{{ route('transactions.void', $transaction->id) }}"
                method="POST"
            >
                @csrf

                <label for="void-reason">
                    Alasan Pembatalan
                </label>

                <textarea
                    id="void-reason"
                    name="reason"
                    rows="4"
                    required
                    maxlength="1000"
                    placeholder="Tuliskan alasan pembatalan transaksi..."
                ></textarea>

                <div class="void-modal-actions">
                    <button type="submit" class="void-confirm-btn">
                        Konfirmasi Void
                    </button>

                    <button
                        type="button"
                        class="btn-print"
                        onclick="closeVoidModal();"
                    >
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

<script>
    function openRefundModal() {
        const modal = document.getElementById('refund-form');

        if (!modal) {
            return;
        }

        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';

        const reasonField = document.getElementById('refund-reason');

        if (reasonField) {
            reasonField.focus();
        }
    }

    function closeRefundModal() {
        const modal = document.getElementById('refund-form');

        if (!modal) {
            return;
        }

        modal.style.display = 'none';
        document.body.style.overflow = '';
    }

    function openVoidModal() {
        const modal = document.getElementById('void-form');

        if (!modal) {
            return;
        }

        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';

        const reasonField = document.getElementById('void-reason');

        if (reasonField) {
            reasonField.focus();
        }
    }

    function closeVoidModal() {
        const modal = document.getElementById('void-form');

        if (!modal) {
            return;
        }

        modal.style.display = 'none';
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeRefundModal();
            closeVoidModal();
        }
    });
</script>

@endsection