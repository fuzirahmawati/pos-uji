@extends('layouts.app')

@section('content')

<style>
    /* ==============================
       TEMA LOKA RASA - LAPORAN
    ============================== */

    .report-page {
        padding: 35px 45px;
        background: #F7F1E8;
        min-height: calc(100vh - 70px);
    }

    /* HEADER */

    .report-header {
        margin-bottom: 28px;
    }

    .report-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #684332;
        margin: 0 0 8px;
    }

    .report-header p {
        color: #849078;
        margin: 0;
        font-size: 14px;
    }

    /* FILTER */

    .filter-card {
        background: white;
        border-radius: 15px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #E8DCCF;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .04);
    }

    .filter-title {
        font-size: 17px;
        font-weight: 700;
        color: #684332;
        margin-bottom: 18px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: minmax(190px, 1.2fr) minmax(170px, 1fr) minmax(170px, 1fr) auto;
        gap: 14px;
        align-items: end;
    }

    .filter-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #594438;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        height: 45px;
        padding: 10px 13px;
        border: 1px solid #C9B8A8;
        border-radius: 9px;
        font-size: 14px;
        box-sizing: border-box;
        outline: none;
        transition: .2s;
        background: white;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #B77B4B;
        box-shadow: 0 0 0 3px rgba(196, 90, 42, .10);
    }

    .btn-filter {
        height: 45px;
        padding: 0 23px;
        border: none;
        border-radius: 9px;
        background: #B77B4B;
        color: white;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
        transition: .2s;
    }

    .btn-filter:hover {
        background: #684332;
        transform: translateY(-1px);
    }

    .btn-reset {
        height: 45px;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        border: 1px solid #E8DCCF;
        background: white;
        color: #594438;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        box-sizing: border-box;
        transition: .2s;
    }

    .btn-reset:hover {
        background: #F7F1E8;
        border-color: #E8DCCF;
        color: #B77B4B;
    }

    /* ==============================
       RINGKASAN PENJUALAN
    ============================== */

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .summary-card {
        border-radius: 16px;
        padding: 25px;
        border: none;
        min-height: 140px;
        box-sizing: border-box;
        box-shadow: 0 6px 18px rgba(15, 23, 42, .08);
        transition: .25s;
        position: relative;
        overflow: hidden;
    }

    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(15, 23, 42, .12);
    }

    .summary-card::after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .12);
        right: -25px;
        bottom: -35px;
    }

    /* CARD 1 */

    .summary-card:nth-child(1) {
        background: linear-gradient(135deg, #B77B4B, #C89568);
    }

    /* CARD 2 */

    .summary-card:nth-child(2) {
        background: linear-gradient(135deg, #684332, #B77B4B);
    }

    /* CARD 3 */

    .summary-card:nth-child(3) {
        background: linear-gradient(135deg, #849078, #A3AD91);
    }

    /* CARD 4 */
    .summary-card:nth-child(4) {
        background: linear-gradient(135deg, #684332, #849078);
    }

    .summary-card:nth-child(5) {
    background: linear-gradient(135deg, #849078, #A3AD91);
    }

    .summary-card:nth-child(6) {
        background: linear-gradient(135deg, #352820, #684332);
    }

    .summary-label {
        font-size: 14px;
        color: rgba(255, 255, 255, .9);
        margin-bottom: 12px;
        position: relative;
        z-index: 2;
    }

    .summary-value {
        font-size: 28px;
        font-weight: 700;
        color: white;
        position: relative;
        z-index: 2;
    }

    .summary-description {
        margin-top: 10px;
        font-size: 12px;
        color: rgba(255, 255, 255, .8);
        position: relative;
        z-index: 2;
    }

    /* ==============================
       GRAFIK PENJUALAN
    ============================== */

    /* GRAFIK DAN DATA PENJUALAN BERDAMPINGAN */
.report-content-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    align-items: stretch;
    margin-bottom: 24px;
}

.report-content-grid .chart-card,
.report-content-grid .table-card {
    min-width: 0;
    height: 100%;
    margin-bottom: 0;
}

    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 24px;
        border: 1px solid #E8DCCF;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .04);
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #684332;
        margin-bottom: 6px;
    }

    .section-description {
        font-size: 13px;
        color: #849078;
        margin-bottom: 22px;
    }

    .chart-wrapper {
        position: relative;
        height: 330px;
    }

    /* ==============================
       TABEL PENJUALAN
    ============================== */

    .table-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #E8DCCF;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .04);
    }

    .table-container {
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 18px;
    }

    .report-table th {
        background: #F7F1E8;
        color: #38251D;
        font-size: 13px;
        font-weight: 700;
        text-align: left;
        padding: 16px;
        border-bottom: 1px solid #E8DCCF;
    }

    .report-table td {
        padding: 16px;
        font-size: 13px;
        color: #352820;
        border-bottom: 1px solid #E8DCCF;
    }

    .report-table tbody tr {
        transition: .2s;
    }

    .report-table tbody tr:hover {
        background: #F7F1E8;
    }

    .report-table tbody tr:last-child td {
        border-bottom: none;
    }

    .invoice {
        font-weight: 700;
        color: #B77B4B;
    }

    .amount {
        font-weight: 700;
        color: #684332;
    }

    .status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
    }

    .empty-data {
        text-align: center;
        padding: 40px !important;
        color: #849078 !important;
    }

    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 900px) {
        .report-page {
            padding: 25px 20px;
        }

        .filter-form {
            grid-template-columns: 1fr 1fr;
        }

        .filter-actions {
            grid-column: 1 / -1;
        }

        .summary-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .report-page {
            padding: 18px 14px;
        }

        .report-header h1 {
            font-size: 25px;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }

        .filter-actions {
            grid-column: auto;
        }

        .filter-actions .btn-filter,
        .filter-actions .btn-reset {
            flex: 1;
        }

        .summary-card {
            min-height: 125px;
        }

        .chart-wrapper {
            height: 250px;
        }

        .chart-card,
        .table-card,
        .filter-card {
            padding: 18px;
        }
    }

    /* ==============================
    DARK COFFEE - LAPORAN
    ============================== */

    body[data-theme="dark"] .report-page {
        background: #1C1917 !important;
        color: #F5EDE6 !important;
    }

    /* HEADER */
    body[data-theme="dark"] .report-header h1 {
        color: #E8C6A5 !important;
    }

    body[data-theme="dark"] .report-header p {
        color: #C2ADA0 !important;
    }

    /* FILTER */
    body[data-theme="dark"] .filter-card {
        background: #29211D !important;
        border-color: #4B3A30 !important;
        box-shadow: 0 5px 18px rgba(0,0,0,.2);
    }

    body[data-theme="dark"] .filter-title,
    body[data-theme="dark"] .form-group label {
        color: #E8C6A5 !important;
    }

    body[data-theme="dark"] .form-group input,
    body[data-theme="dark"] .form-group select {
        background: #342922 !important;
        color: #F5EDE6 !important;
        border-color: #684332 !important;
    }

    body[data-theme="dark"] .form-group input:focus,
    body[data-theme="dark"] .form-group select:focus {
        border-color: #B77B4B !important;
        box-shadow: 0 0 0 3px rgba(183,123,75,.18);
    }

    body[data-theme="dark"] .btn-filter {
        background: #B77B4B !important;
    }

    body[data-theme="dark"] .btn-filter:hover {
        background: #8F5B3B !important;
    }

    body[data-theme="dark"] .btn-reset {
        background: #342922 !important;
        color: #E8C6A5 !important;
        border-color: #684332 !important;
    }

    body[data-theme="dark"] .btn-reset:hover {
        background: #49352A !important;
    }

    /* KARTU RINGKASAN */
    body[data-theme="dark"] .summary-card {
        box-shadow: 0 6px 18px rgba(0,0,0,.25);
    }

    /* PANEL GRAFIK DAN TABEL */
    body[data-theme="dark"] .chart-card,
    body[data-theme="dark"] .table-card {
        background: #29211D !important;
        border-color: #4B3A30 !important;
        box-shadow: 0 5px 18px rgba(0,0,0,.2);
    }

    body[data-theme="dark"] .section-title {
        color: #E8C6A5 !important;
    }

    body[data-theme="dark"] .section-description {
        color: #C2ADA0 !important;
    }

    /* TABEL */
    body[data-theme="dark"] .report-table th {
        background: #49352A !important;
        color: #E8C6A5 !important;
        border-color: #684332 !important;
    }

    body[data-theme="dark"] .report-table td {
        background: #29211D !important;
        color: #E8DCD2 !important;
        border-color: #4B3A30 !important;
    }

    body[data-theme="dark"] .report-table tbody tr:hover td {
        background: #3B2D25 !important;
    }

    body[data-theme="dark"] .report-table tbody tr:last-child td {
        border-bottom-color: transparent !important;
    }

    body[data-theme="dark"] .invoice {
        color: #D6A16E !important;
    }

    body[data-theme="dark"] .amount {
        color: #E8C6A5 !important;
    }

    body[data-theme="dark"] .empty-data {
        color: #C2ADA0 !important;
    }

    /* DARK COFFEE - SUMMARY CARDS */

    body[data-theme="dark"] .summary-card:nth-child(1) {
        background: linear-gradient(135deg, #684332, #8F5B3B) !important;
    }

    body[data-theme="dark"] .summary-card:nth-child(2) {
        background: linear-gradient(135deg, #49352A, #765039) !important;
    }

    body[data-theme="dark"] .summary-card:nth-child(3) {
        background: linear-gradient(135deg, #3F4938, #59664B) !important;
    }

    body[data-theme="dark"] .summary-card:nth-child(4) {
        background: linear-gradient(135deg, #514034, #74604A) !important;
    }

    body[data-theme="dark"] .summary-card:nth-child(5) {
        background: linear-gradient(135deg, #46513E, #657354) !important;
    }

    body[data-theme="dark"] .summary-card:nth-child(6) {
        background: linear-gradient(135deg, #352820, #684332) !important;
    }

    body[data-theme="dark"] .summary-card {
        border: 1px solid rgba(232,198,165,.12) !important;
        box-shadow: 0 6px 18px rgba(0,0,0,.25) !important;
    }

    /* ===== PERAPIAN LAYOUT LAPORAN ===== */

.report-page {
    padding: 25px 32px;
}

/* FILTER */
.filter-card {
    padding: 18px 20px;
    margin-bottom: 18px;
    border-radius: 12px;
}

.filter-title {
    font-size: 15px;
    margin-bottom: 12px;
}

.filter-form {
    gap: 10px;
}

.form-group input,
.form-group select,
.btn-filter,
.btn-reset {
    height: 39px;
    font-size: 12px;
}

/* KARTU RINGKASAN */
.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 18px;
}

.summary-card {
    min-height: 105px;
    padding: 16px 18px;
    border-radius: 11px;
}

.summary-card:hover {
    transform: translateY(-2px);
}

.summary-card::after {
    width: 75px;
    height: 75px;
    right: -18px;
    bottom: -25px;
}

.summary-label {
    font-size: 12px;
    margin-bottom: 8px;
}

.summary-value {
    font-size: 22px;
    line-height: 1.3;
    overflow-wrap: anywhere;
}

.summary-description {
    font-size: 10px;
    margin-top: 7px;
    line-height: 1.4;
}

/* GRAFIK DAN TABEL */
.chart-card,
.table-card {
    padding: 19px;
    border-radius: 12px;
}

.section-title {
    font-size: 16px;
}

.section-description {
    font-size: 12px;
    margin-bottom: 15px;
}

.chart-wrapper {
    height: 270px;
}

/* TABLET */
@media (max-width: 1000px) {
    .summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* HP */
@media (max-width: 600px) {
    .report-page {
        padding: 18px 13px;
    }

    .summary-grid {
        grid-template-columns: 1fr;
        gap: 11px;
    }

    .summary-card {
        min-height: 100px;
    }

    .chart-wrapper {
        height: 230px;
    }
}

/* IDENTITAS TOKO PADA LAPORAN */
.store-report-identity {
    display: flex;
    align-items: center;
    gap: 22px;
    background: #fff;
    border: 1px solid #E8DCCF;
    border-left: 5px solid #B77B4B;
    border-radius: 14px;
    padding: 17px 24px;
    margin-bottom: 22px;
    min-height: 112px;
    box-sizing: border-box;
}

.store-report-logo {
    width: 88px;
    height: 88px;
    object-fit: contain;
    border-radius: 12px;
    flex-shrink: 0;
}

.store-report-info {
    flex: 1;
    min-width: 0;
}

.store-report-name {
    font-size: 25px;
    font-weight: 800;
    color: #684332;
    margin: 0 0 9px;
    letter-spacing: .5px;
    line-height: 1.2;
}

.store-report-details {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px 22px;
    margin: 0;
    color: #849078;
    font-size: 12px;
    line-height: 1.6;
}

.store-report-details span {
    display: inline-flex;
    align-items: center;
}

body[data-theme="dark"] .store-report-identity {
    background: #29211D;
    border-color: #4B3A30;
    border-left-color: #B77B4B;
}

body[data-theme="dark"] .store-report-name {
    color: #E8C6A5;
}

body[data-theme="dark"] .store-report-details {
    color: #C2ADA0;
}

@media (max-width: 600px) {
    .store-report-identity {
        padding: 14px;
        gap: 13px;
        align-items: flex-start;
    }

    .store-report-logo {
        width: 65px;
        height: 65px;
    }

    .store-report-name {
        font-size: 19px;
    }

    .store-report-details {
        flex-direction: column;
        align-items: flex-start;
        gap: 3px;
    }
}
</style>

<div class="report-page">

    {{-- IDENTITAS TOKO --}}
    <div class="store-report-identity">

        @if ($settings->store_logo)
            <img
                src="{{ asset('storage/' . $settings->store_logo) }}"
                alt="Logo {{ $settings->store_name ?? 'RUANG SEDUH' }}"
                class="store-report-logo"
            >
        @endif

        <div class="store-report-info">
            <h2 class="store-report-name">
                {{ $settings->store_name ?? 'RUANG SEDUH' }}
            </h2>

            <div class="store-report-details">
                @if ($settings->store_address)
                    <span>{{ $settings->store_address }}</span>
                @endif

                @if ($settings->store_phone)
                    <span>Telepon: {{ $settings->store_phone }}</span>
                @endif

                @if ($settings->store_email)
                    <span>Email: {{ $settings->store_email }}</span>
                @endif
            </div>
        </div>

    </div>

    {{-- HEADER --}}
    <div class="report-header">
        <h1>Laporan Penjualan</h1>
        <p>Kelola dan pantau data penjualan berdasarkan rentang tanggal.</p>
    </div>

    {{-- FILTER --}}
    <div class="filter-card">

        <div class="filter-title">
            Filter Laporan
        </div>

        <form method="GET" action="{{ route('reports.index') }}">

            <div class="filter-form">

                {{-- DROPDOWN PERIODE --}}
                <div class="form-group">
                    <label for="period">Periode Laporan</label>

                    <select name="period" id="period" class="form-control">
                        <option value="today" {{ ($period ?? 'today') == 'today' ? 'selected' : '' }}>
                            Hari Ini
                        </option>

                        <option value="last_7_days" {{ ($period ?? '') == 'last_7_days' ? 'selected' : '' }}>
                            7 Hari Terakhir
                        </option>

                        <option value="this_month" {{ ($period ?? '') == 'this_month' ? 'selected' : '' }}>
                            Bulan Ini
                        </option>

                        <option value="this_year" {{ ($period ?? '') == 'this_year' ? 'selected' : '' }}>
                            Tahun Ini
                        </option>

                        <option value="all" {{ ($period ?? '') == 'all' ? 'selected' : '' }}>
                            Semua Data
                        </option>

                        <option value="custom" {{ ($period ?? '') == 'custom' ? 'selected' : '' }}>
                            Rentang Tanggal
                        </option>
                    </select>
                </div>

                {{-- TANGGAL AWAL --}}
                <div class="form-group">
                    <label for="from">Dari Tanggal</label>

                    <input
                        type="date"
                        id="from"
                        name="from"
                        value="{{ $from ?? now()->format('Y-m-d') }}"
                    >
                </div>

                {{-- TANGGAL AKHIR --}}
                <div class="form-group">
                    <label for="to">Sampai Tanggal</label>

                    <input
                        type="date"
                        id="to"
                        name="to"
                        value="{{ $to ?? now()->format('Y-m-d') }}"
                    >
                </div>

                {{-- TOMBOL FILTER DAN RESET --}}
                <div class="filter-actions">
                    <button type="submit" class="btn-filter">
                        Filter
                    </button>

                    <a href="{{ route('reports.index') }}" class="btn-reset">
                        Reset
                    </a>
                </div>

            </div>

        </form>

    </div>

    {{-- SUMMARY --}}
    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-label">Total Transaksi</div>
            <div class="summary-value">{{ $transactions->count() }}</div>
            <div class="summary-description">Transaksi pada periode yang dipilih</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Penjualan Bersih</div>
            <div class="summary-value">
                Rp {{ number_format($totalSales, 0, ',', '.') }}
            </div>
            <div class="summary-description">Setelah dikurangi refund</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Total Refund</div>
            <div class="summary-value">
                Rp {{ number_format($totalRefunds, 0, ',', '.') }}
            </div>
            <div class="summary-description">Pengembalian dana pada periode ini</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">HPP</div>
            <div class="summary-value">
                Rp {{ number_format($totalCost, 0, ',', '.') }}
            </div>
            <div class="summary-description">Harga pokok barang terjual, dikurangi HPP barang refund</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Pengeluaran Operasional</div>
            <div class="summary-value">
                Rp {{ number_format($totalExpenses, 0, ',', '.') }}
            </div>
            <div class="summary-description">Tidak termasuk pembelian stok</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Laba Bersih</div>
            <div class="summary-value">
                Rp {{ number_format($netProfit, 0, ',', '.') }}
            </div>
            <div class="summary-description">Penjualan bersih − HPP − pengeluaran operasional</div>
        </div>

    </div>

    @if ($itemsWithoutCostPrice > 0)
        <div style="background: #fff4e5; color: #7a4b12; border: 1px solid #f0d39a; border-radius: 10px; padding: 14px 18px; margin-bottom: 24px;">
            <strong>Perhatian:</strong>
            {{ number_format($itemsWithoutCostPrice) }} item transaksi pada periode ini belum memiliki data harga modal.
            Perhitungan HPP dan laba belum lengkap untuk data tersebut.
        </div>
    @endif

    <div class="report-content-grid">

    {{-- CHART --}}
    <div class="chart-card">

        <div class="section-title">
            Grafik Penjualan Harian
        </div>

        <div class="section-description">
            Tren total penjualan berdasarkan tanggal.
        </div>

        <div class="chart-wrapper">
            <canvas id="salesChart"></canvas>
        </div>

    </div>

    {{-- TABLE --}}
    <div class="table-card">

        <div class="section-title">
            Data Penjualan
        </div>

        <div class="section-description">
            Daftar transaksi yang berhasil pada periode yang dipilih.
        </div>

        <div class="table-container">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($transactions as $transaction)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $transaction->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                <span class="invoice">
                                    {{ $transaction->invoice_number }}
                                </span>
                            </td>

                            <td>
                                <span class="amount">
                                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="status">
                                    {{ $transaction->status === 'refunded' ? 'Refunded' : 'Completed' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-data">
                                Tidak ada transaksi pada periode ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

    {{-- RIWAYAT REFUND --}}
    <div class="table-card">

        <div class="section-title">
            Riwayat Refund
        </div>

        <div class="section-description">
            Daftar pengembalian dana berdasarkan tanggal refund.
        </div>

        <div class="table-container">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Refund</th>
                        <th>Invoice</th>
                        <th>Nominal</th>
                        <th>Alasan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($refunds as $refund)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $refund->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                <span class="invoice">
                                    {{ $refund->transaction->invoice_number }}
                                </span>
                            </td>

                            <td>
                                <span class="amount">
                                    Rp {{ number_format($refund->amount, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                {{ $refund->reason }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-data">
                                Tidak ada refund pada periode ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- CHART.JS --}}  
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const labels = @json($dailySales->keys());
    const salesData = @json($dailySales->values());

    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'line',

        data: {
            labels: labels,

            datasets: [{
                label: 'Penjualan',
                data: salesData,
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ' Rp ' +
                                new Intl.NumberFormat('id-ID').format(
                                    context.raw
                                );
                        }
                    }
                }
            },

            scales: {
                x: {
                    grid: {
                        display: false
                    },

                    ticks: {
                        font: {
                            size: 11
                        }
                    }
                },

                y: {
                    beginAtZero: true,
                    suggestedMin: Math.min(0, ...salesData),
                    suggestedMax: Math.max(1000, ...salesData),

                    ticks: {
                        precision: 0,
                        maxTicksLimit: 6,

                        callback: function(value) {
                            return 'Rp ' +
                                new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            }
        }
    });
</script>

@endsection