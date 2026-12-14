@extends('layouts.app')

@section('content')

<style>
    /* =========================
       HALAMAN RIWAYAT
    ========================= */

    .history-page {
        min-height: calc(100vh - 70px);
        background: #F7F1E8;
        padding: 25px 30px;
    }

    .history-container {
        max-width: 1250px;
        margin: auto;
    }

    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        gap: 15px;
    }

    .history-title {
        font-size: 24px;
        font-weight: 800;
        color: #352820;
        margin: 0;
    }

    .history-subtitle {
        font-size: 13px;
        color: #849078;
        margin-top: 5px;
    }

    /* =========================
       BUTTON KEMBALI
    ========================= */

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        background: #E8DCCF;
        color: #B77B4B;
        border: 1px solid #E8DCCF;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-back:hover {
        background: #B77B4B;
        color: white;
    }

    /* =========================
       CARD
    ========================= */

    .history-card {
        background: white;
        border: 1px solid #E8DCCF;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(56,37,29,.06);
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .table-title {
        font-size: 16px;
        font-weight: 750;
        color: #352820;
        margin: 0;
    }

    .transaction-count {
        padding: 6px 11px;
        background: #E8DCCF;
        color: #B77B4B;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    /* =========================
       TABLE
    ========================= */

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
        font-size: 12px;
    }

    .history-table thead {
        background: #E8DCCF;
    }

    .history-table th {
        padding: 12px 13px;
        color: #684332;
        font-weight: 750;
        text-align: left;
        border-bottom: 1px solid #E8DCCF;
    }

    .history-table td {
        padding: 12px 13px;
        color: #352820;
        border-bottom: 1px solid #E8DCCF;
    }

    .history-table tbody tr {
        transition: background .2s;
    }

    .history-table tbody tr:hover {
        background: #F7F1E8;
    }

    .history-table tbody tr:last-child td {
        border-bottom: none;
    }

    .invoice-number {
        color: #B77B4B !important;
        font-weight: 700;
    }

    .total-price {
        color: #352820 !important;
        font-weight: 750;
    }

    /* =========================
       STATUS
    ========================= */

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 750;
    }

    .status-completed {
        background: #E5EBDD;
        color: #53634B;
    }

    .status-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-voided {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-default {
        background: #F7F1E8;
        color: #849078;
    }

    /* =========================
       BUTTON DETAIL
    ========================= */

    .btn-detail {
        display: inline-block;
        padding: 7px 13px;
        background: #B77B4B;
        color: white;
        text-decoration: none;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-detail:hover {
        background: #684332;
    }

    /* =========================
       EMPTY STATE
    ========================= */

    .empty-history {
        text-align: center;
        padding: 45px 15px !important;
        color: #849078 !important;
    }

    .empty-icon {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .empty-history strong {
        display: block;
        color: #352820;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .empty-history span {
        font-size: 12px;
    }

    /* =========================
       PAGINATION
    ========================= */

    .history-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 22px;
        flex-wrap: wrap;
    }

    .history-pagination nav {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .history-pagination a,
    .history-pagination span {
        padding: 9px 14px;
        border-radius: 8px;
        border: 1px solid #E8DCCF;
        background: white;
        color: #38251D;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .history-pagination a:hover {
        background: #E8DCCF;
    }

    .history-pagination .active {
        background: #B77B4B;
        border-color: #B77B4B;
        color: white;
    }

    .history-pagination .disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 768px) {

        .history-page {
            padding: 18px 12px;
        }

        .history-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .history-title {
            font-size: 21px;
        }

        .history-card {
            padding: 14px;
        }

        .table-heading {
            align-items: flex-start;
            gap: 10px;
        }

        .history-table {
            min-width: 850px;
        }
    }

    /* =========================
       PRINT
    ========================= */

    @media print {
        .history-page {
            background: white;
            padding: 0;
        }

        .history-card {
            box-shadow: none;
        }

        .btn-back,
        .history-pagination {
            display: none;
        }
    }

    /* =========================
   DARK COFFEE - RIWAYAT TRANSAKSI
========================= */

body[data-theme="dark"] .history-page {
    background: #1C1917 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .history-title,
body[data-theme="dark"] .table-title,
body[data-theme="dark"] .empty-history strong {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .history-subtitle {
    color: #C2ADA0 !important;
}

body[data-theme="dark"] .history-card {
    background: #29211D !important;
    border-color: #4B3A30 !important;
    box-shadow: 0 4px 15px rgba(0,0,0,.2);
}

body[data-theme="dark"] .transaction-count {
    background: #49352A !important;
    color: #D6A16E !important;
}

body[data-theme="dark"] .history-table thead {
    background: #49352A !important;
}

body[data-theme="dark"] .history-table th {
    color: #E8C6A5 !important;
    border-color: #684332 !important;
}

body[data-theme="dark"] .history-table td {
    color: #E8DCD2 !important;
    border-color: #4B3A30 !important;
}

body[data-theme="dark"] .history-table tbody tr:hover {
    background: #3B2D25 !important;
}

body[data-theme="dark"] .invoice-number {
    color: #D6A16E !important;
}

body[data-theme="dark"] .total-price {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .btn-back {
    background: #49352A !important;
    color: #E8C6A5 !important;
    border-color: #684332 !important;
}

body[data-theme="dark"] .btn-back:hover {
    background: #B77B4B !important;
    color: white !important;
}

body[data-theme="dark"] .btn-detail {
    background: #B77B4B !important;
    color: white !important;
}

body[data-theme="dark"] .btn-detail:hover {
    background: #8F5B3B !important;
}

body[data-theme="dark"] .empty-history {
    color: #C2ADA0 !important;
}

body[data-theme="dark"] .empty-history strong {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .history-pagination a,
body[data-theme="dark"] .history-pagination span {
    background: #342922 !important;
    color: #F5EDE6 !important;
    border-color: #684332 !important;
}

body[data-theme="dark"] .history-pagination a:hover {
    background: #49352A !important;
}

body[data-theme="dark"] .history-pagination .active {
    background: #B77B4B !important;
    border-color: #B77B4B !important;
    color: white !important;
}

body[data-theme="dark"] .history-pagination .disabled {
    background: #29211D !important;
    color: #8B7B70 !important;
}

</style>


<div class="history-page">

    <div class="history-container">

        {{-- HEADER --}}

        <div class="history-header">

            <div>
                <h1 class="history-title">
                    Riwayat Transaksi
                </h1>

                <p class="history-subtitle">
                    Lihat dan kelola seluruh riwayat penjualan.
                </p>
            </div>

            <a href="{{ route('transactions.index') }}"
               class="btn-back">
                &larr; Kembali ke Kasir
            </a>

        </div>


        {{-- CARD RIWAYAT --}}

        <div class="history-card">

            <div class="table-heading">

                <h2 class="table-title">
                    Daftar Transaksi
                </h2>

                <span class="transaction-count">
                    {{ $transactions->total() }} Transaksi
                </span>

            </div>


            {{-- TABLE --}}

            <div class="table-wrapper">

                <table class="history-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th>Metode Pembayaran</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse ($transactions as $transaction)

                            <tr>

                                <td>
                                    {{ $transactions->firstItem() + $loop->index }}
                                </td>

                                <td class="invoice-number">
                                    {{ $transaction->invoice_number }}
                                </td>

                                <td>
                                    {{ $transaction->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    {{ $transaction->user?->name ?? '-' }}
                                </td>

                                <td class="total-price">
                                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ ucfirst($transaction->payment_method) }}
                                </td>

                                <td>

                                    @php
                                        $status = strtolower($transaction->status);
                                    @endphp

                                    <span class="status-badge
                                        {{ $status === 'completed' ? 'status-completed' :
                                           ($status === 'pending' ? 'status-pending' :
                                           (in_array($status, ['cancelled', 'canceled', 'voided']) ? 'status-voided' : 'status-default')) }}">

                                        {{ $status === 'voided' ? 'Void' : ucfirst($transaction->status) }}

                                    </span>

                                    @if ($status === 'voided' && $transaction->void_reason)
                                        <div style="margin-top: 6px; font-size: 11px; color: #991b1b; white-space: normal;">
                                            Alasan: {{ $transaction->void_reason }}
                                        </div>
                                    @endif

                                </td>

                                <td style="text-align:center;">

                                    <a href="{{ route('transactions.show', $transaction) }}"
                                       class="btn-detail">
                                        Detail
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty-history">

                                    <div class="empty-icon">
                                        ðŸ§¾
                                    </div>

                                    <strong>
                                        Belum ada transaksi
                                    </strong>

                                    <span>
                                        Riwayat transaksi akan muncul setelah penjualan dilakukan.
                                    </span>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}

            @if ($transactions->hasPages())

                <div class="history-pagination">
                    <nav aria-label="Pagination">

                        @if ($transactions->onFirstPage())
                            <span class="disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $transactions->previousPageUrl() }}">
                                Sebelumnya
                            </a>
                        @endif

                        @for ($page = 1; $page <= $transactions->lastPage(); $page++)

                            @if ($page == $transactions->currentPage())
                                <span class="active">{{ $page }}</span>
                            @else
                                <a href="{{ $transactions->url($page) }}">
                                    {{ $page }}
                                </a>
                            @endif

                        @endfor

                        @if ($transactions->hasMorePages())
                            <a href="{{ $transactions->nextPageUrl() }}">
                                Selanjutnya
                            </a>
                        @else
                            <span class="disabled">Selanjutnya</span>
                        @endif

                    </nav>
                </div>

            @endif

        </div>

    </div>

</div>

@endsection