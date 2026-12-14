@extends('layouts.app')

@section('content')

<style>
    .cashier-dashboard {
        min-height: calc(100vh - 70px);
        padding: 30px;
        background: transparent;
        color: #F3E6DA;
        font-family: 'Poppins', sans-serif;
    }

    .cashier-dashboard * {
        box-sizing: border-box;
    }

    /* ===== Header ===== */
    .cashier-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 28px;
    }

    .cashier-title {
        margin: 0;
        color: #FFFFFF;
        font-size: 27px;
        font-weight: 800;
    }

    .cashier-subtitle {
        margin: 7px 0 0;
        color: #E8DCCF;
        font-size: 13px;
    }

    .cashier-date {
        padding: 11px 17px;
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 12px;
        background: #2B1D17;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 600;
    }

    /* ===== Welcome ===== */
    .cashier-welcome {
        margin-bottom: 25px;
        padding: 25px;
        border-radius: 18px;
        background: #38251D;
        color: #FFFFFF;
        border-left: 5px solid #B77B4B;
    }

    .cashier-welcome h2 {
        margin: 0 0 8px;
        color: #FFFFFF;
        font-size: 20px;
        font-weight: 700;
    }

    .cashier-welcome p {
        margin: 0;
        color: #E8DCCF;
        font-size: 13px;
    }

    /* ===== Kartu statistik ===== */
    .cashier-cards {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }

    .cashier-card {
        position: relative;
        overflow: hidden;
        min-height: 165px;
        padding: 24px;
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 18px;
        background: #2B1D17;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .25);
    }

    .cashier-card-label {
        color: #E8DCCF;
        font-size: 13px;
        font-weight: 600;
    }

    .cashier-card-value {
        margin-top: 12px;
        color: #FFFFFF;
        font-size: 28px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .cashier-card-description {
        margin-top: 8px;
        color: #B9A493;
        font-size: 11px;
    }

    .cashier-card-decoration {
        position: absolute;
        right: -30px;
        bottom: -40px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(183, 123, 75, .18);
    }

    /* ===== Tombol ===== */
    .cashier-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 14px 22px;
        border-radius: 12px;
        background: #B77B4B;
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .cashier-action:hover {
        background: #9A6338;
        color: #FFFFFF;
        transform: translateY(-2px);
    }

    /* ===== Section tabel ===== */
    .cashier-section {
        padding: 25px;
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 18px;
        background: #2B1D17;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .25);
    }

    .cashier-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .cashier-section-title {
        margin: 0;
        color: #FFFFFF;
        font-size: 17px;
        font-weight: 700;
    }

    .cashier-section-subtitle {
        margin: 6px 0 0;
        color: #B9A493;
        font-size: 12px;
    }

    .cashier-table-wrapper {
        overflow-x: auto;
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 12px;
    }

    .cashier-table {
        width: 100%;
        min-width: 780px;
        border-collapse: separate;
        border-spacing: 0;
        white-space: nowrap;
    }

    .cashier-table th {
        padding: 15px 16px;
        background: #1E1411;
        color: #C98A5A;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        border-bottom: 2px solid #B77B4B;
        text-align: left;
    }

    .cashier-table td {
        padding: 16px;
        background: transparent;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
        color: #F3E6DA;
        font-size: 12px;
        vertical-align: middle;
    }

    .cashier-table tbody tr:nth-child(even) td {
        background: rgba(255, 255, 255, .03);
    }

    .cashier-table tbody tr:hover td {
        background: rgba(183, 123, 75, .12);
    }

    .cashier-table tbody tr:last-child td {
        border-bottom: none;
    }

    .cashier-table .text-center {
        text-align: center;
    }

    .time-cell span {
        margin-left: 4px;
    }

    /* ===== Status ===== */
    .cashier-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: rgba(76, 175, 80, .18);
        color: #7FD48A;
        font-size: 11px;
        font-weight: 700;
    }

    .cashier-status.refunded,
    .cashier-status.void {
        background: rgba(229, 83, 66, .18);
        color: #F08A7E;
    }

    .cashier-empty {
        padding: 45px 15px;
        color: #B9A493;
        text-align: center;
        font-size: 13px;
    }

    /* ===== Link & tombol detail ===== */
    .cashier-detail {
        color: #C98A5A;
        font-weight: 700;
        text-decoration: none;
    }

    .cashier-detail:hover {
        color: #FFFFFF;
    }

    .cashier-detail-button {
        display: inline-block;
        padding: 8px 15px;
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 8px;
        background: #B77B4B;
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .cashier-detail-button:hover {
        background: #9A6338;
        color: #FFFFFF;
    }

    /* ===== Responsive ===== */
    @media (max-width: 700px) {
        .cashier-dashboard {
            padding: 18px;
        }

        .cashier-cards {
            grid-template-columns: 1fr;
        }

        .cashier-title {
            font-size: 23px;
        }
    }
</style>

<div class="cashier-dashboard">

    <div class="cashier-header">
        <div>
            <h1 class="cashier-title">Dashboard Kasir</h1>
            <p class="cashier-subtitle">
                Selamat bekerja, {{ auth()->user()->name }}. Berikut aktivitas transaksi Anda hari ini.
            </p>
        </div>

        <div class="cashier-date">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <div class="cashier-welcome">
        <h2>Selamat Datang di RUANG SEDUH</h2>
        <p>
            Kelola transaksi pelanggan dan pantau aktivitas penjualan Anda melalui halaman ini.
        </p>
    </div>

    <div class="cashier-cards">

        <div class="cashier-card">
            <div class="cashier-card-label">Penjualan Saya Hari Ini</div>

            <div class="cashier-card-value">
                Rp {{ number_format($todaySales, 0, ',', '.') }}
            </div>

            <div class="cashier-card-description">
                Total transaksi berhasil yang Anda layani hari ini.
            </div>

            <div class="cashier-card-decoration"></div>
        </div>

        <div class="cashier-card">
            <div class="cashier-card-label">Transaksi Saya Hari Ini</div>

            <div class="cashier-card-value">
                {{ number_format($todayTransactions, 0, ',', '.') }}
            </div>

            <div class="cashier-card-description">
                Jumlah transaksi berhasil yang Anda layani hari ini.
            </div>

            <div class="cashier-card-decoration"></div>
        </div>

    </div>

    <div style="margin-bottom:28px;">
        <a href="{{ route('transactions.index') }}" class="cashier-action">
            + Buat Transaksi Baru
        </a>
    </div>

    <div class="cashier-section">

        <div class="cashier-section-header">
            <div>
                <h2 class="cashier-section-title">Transaksi Terakhir Saya</h2>
                <p class="cashier-section-subtitle">
                    Lima transaksi terakhir yang Anda layani.
                </p>
            </div>

            <a href="{{ route('transactions.history') }}" class="cashier-detail">
                Lihat Semua Riwayat &rarr;
            </a>
        </div>

        <div class="cashier-table-wrapper">
            <table class="cashier-table">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Pelanggan</th>
                        <th>Total Transaksi</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentTransactions as $transaction)
                        <tr>
                            <td class="invoice-cell">
                                {{ $transaction->invoice_number }}
                            </td>

                            <td class="customer-cell">
                                {{ $transaction->customer->name ?? 'Pelanggan Umum' }}
                            </td>

                            <td class="amount-cell">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($transaction->status === 'completed')
                                    <span class="cashier-status completed">Selesai</span>
                                @elseif($transaction->status === 'refunded')
                                    <span class="cashier-status refunded">Refund</span>
                                @elseif($transaction->status === 'void')
                                    <span class="cashier-status void">Dibatalkan</span>
                                @else
                                    <span class="cashier-status">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="time-cell">
                                {{ $transaction->created_at->format('d/m/Y') }}
                                <span>{{ $transaction->created_at->format('H:i') }}</span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('transactions.show', $transaction->id) }}"
                                   class="cashier-detail-button">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="cashier-empty">
                                Belum ada transaksi yang Anda layani.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection