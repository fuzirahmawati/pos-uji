@extends('layouts.app')

@section('content')

<style>
    /* ==========================
       DASHBOARD LOKA RASA
       COFFEE SHOP THEME
    ========================== */

    .dashboard-page {
        padding: 30px;
        background: #F7F1E8;
        min-height: calc(100vh - 70px);
        font-family: 'Poppins', sans-serif;
        color: #352820;
    }

    .dashboard-page * {
        box-sizing: border-box;
    }

    /* HEADER */

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .dashboard-title {
        font-size: 27px;
        font-weight: 800;
        color: #684332;
        margin: 0;
    }

    .dashboard-subtitle {
        color: #849078;
        font-size: 13px;
        margin-top: 7px;
    }

    .dashboard-date {
        background: #FFFFFF;
        border: 1px solid #E8DCCF;
        padding: 11px 17px;
        border-radius: 12px;
        color: #B77B4B;
        font-size: 12px;
        font-weight: 600;
    }

    /* SUMMARY CARDS */

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }

    .dashboard-card {
        background: #FFFFFF;
        border: 1px solid #E8DCCF;
        border-radius: 18px;
        padding: 24px;
        min-height: 175px;
        box-shadow: 0 5px 20px rgba(75, 45, 25, 0.04);
        transition: 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(75, 45, 25, 0.09);
    }

    .card-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: #E8DCCF;
        color: #B77B4B;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .card-icon svg {
        width: 23px;
        height: 23px;
    }

    .card-label {
        font-size: 12px;
        font-weight: 500;
        color: #849078;
    }

    .card-value {
        font-size: 27px;
        font-weight: 800;
        color: #684332;
        margin-top: 7px;
        word-break: break-word;
    }

    .card-description {
        font-size: 11px;
        color: #849078;
        margin-top: 7px;
    }

    .card-decoration {
        position: absolute;
        width: 95px;
        height: 95px;
        background: #F7F1E8;
        border-radius: 50%;
        right: -35px;
        bottom: -45px;
    }

    /* GRAFIK PENJUALAN */

    .dashboard-chart {
        background: #FFFFFF;
        border: 1px solid #E8DCCF;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 28px;
        box-shadow: 0 5px 20px rgba(75, 45, 25, 0.04);
    }

    .chart-container {
        position: relative;
        height: 320px;
        width: 100%;
    }

    .chart-empty {
        text-align: center;
        padding: 60px 15px;
        color: #849078;
        font-size: 13px;
    }

    /* SECTION PRODUK */

    .dashboard-section {
        background: #FFFFFF;
        border: 1px solid #E8DCCF;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(75, 45, 25, 0.04);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 23px;
        gap: 12px;
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        color: #684332;
        margin: 0;
    }

    .section-subtitle {
        color: #849078;
        font-size: 12px;
        margin-top: 6px;
    }

    .section-badge {
        background: #E8DCCF;
        color: #B77B4B;
        padding: 8px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* PRODUCT GRID */

    .product-list {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
    }

    .product-card {
        position: relative;
        background: #F7F1E8;
        border: 1px solid #E8DCCF;
        border-radius: 15px;
        padding: 22px 13px;
        text-align: center;
        transition: 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-4px);
        border-color: #B77B4B;
        box-shadow: 0 8px 18px rgba(56, 37, 29, 0.08);
    }

    .product-rank {
        position: absolute;
        top: 10px;
        left: 10px;
        width: 25px;
        height: 25px;
        border-radius: 8px;
        background: #B77B4B;
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-icon {
        width: 52px;
        height: 52px;
        margin: 8px auto 13px;
        border-radius: 15px;
        background: #E8DCCF;
        color: #B77B4B;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-icon svg {
        width: 27px;
        height: 27px;
    }

    .product-name {
        font-weight: 700;
        color: #352820;
        font-size: 13px;
        min-height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-qty {
        display: inline-block;
        margin-top: 10px;
        padding: 7px 11px;
        border-radius: 20px;
        background: #E8DCCF;
        color: #B77B4B;
        font-size: 11px;
        font-weight: 700;
    }

    /* EMPTY DATA */

    .empty-product {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        border: 1px dashed #C9B8A8;
        border-radius: 14px;
        background: #F7F1E8;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        background: #E8DCCF;
        color: #B77B4B;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
    }

    .empty-icon svg {
        width: 32px;
        height: 32px;
    }

    .empty-title {
        color: #684332;
        font-size: 14px;
        font-weight: 700;
    }

    .empty-description {
        color: #849078;
        font-size: 12px;
        margin-top: 7px;
    }

    /* RESPONSIVE */

    @media (max-width: 1000px) {
        .dashboard-cards {
            grid-template-columns: repeat(2, 1fr);
        }

        .product-list {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 700px) {
        .dashboard-page {
            padding: 18px;
        }

        .dashboard-cards {
            grid-template-columns: 1fr;
        }

        .product-list {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-title {
            font-size: 23px;
        }

        .dashboard-section {
            padding: 18px;
        }

        .dashboard-chart {
            padding: 18px;
        }

        .chart-container {
            height: 260px;
        }
    }

    @media (max-width: 450px) {
        .product-list {
            grid-template-columns: 1fr;
        }

        .section-header {
            align-items: flex-start;
        }
    }

</style>


<div class="dashboard-page">

    {{-- HEADER --}}

    <div class="dashboard-header">

        <div>
            <h1 class="dashboard-title">
                Dashboard
            </h1>

            <p class="dashboard-subtitle">
                Selamat datang di RUANG SEDUH. Berikut ringkasan aktivitas coffee shop hari ini.
            </p>
        </div>

        <div class="dashboard-date">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>

    </div>

        {{-- NOTIFIKASI STOK MENIPIS: ADMIN SAJA --}}
    @if (strtolower(auth()->user()->role?->name ?? '') === 'admin' && $lowStockProducts->isNotEmpty())
        <div style="background:#fff7ed; border:1px solid #fed7aa; border-left:5px solid #ea580c; border-radius:14px; padding:18px 22px; margin-bottom:28px;">
            <div style="font-size:16px; font-weight:700; color:#9a3412; margin-bottom:6px;">
                Stok Produk Menipis
            </div>

            <p style="font-size:13px; color:#9a3412; margin:0 0 14px;">
                {{ $lowStockProducts->count() }} produk telah mencapai atau melewati batas stok minimum.
            </p>

            <div style="display:grid; gap:8px;">
                @foreach ($lowStockProducts as $product)
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; padding:10px 12px; background:#fff; border:1px solid #ffedd5; border-radius:8px;">
                        <span style="font-size:13px; font-weight:600; color:#684332;">
                            {{ $product->name }}
                        </span>

                        <span style="font-size:12px; color:#9a3412; white-space:nowrap;">
                            Stok: {{ $product->stock }} / Minimum: {{ $product->minimum_stock }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}

    <div class="dashboard-cards">

        {{-- TOTAL PENJUALAN --}}

        <div class="dashboard-card">

            <div class="card-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8c-2 0-3 1-3 2s1 2 3 2 3 1 3 2-1 2-3 2m0-10V6m0 12v-2m8-4a8 8 0 11-16 0 8 8 0 0116 0z"/>
                </svg>
            </div>

            <div class="card-label">
                Total Penjualan Hari Ini
            </div>

            <div class="card-value">
                Rp {{ number_format($todaySales, 0, ',', '.') }}
            </div>

            <div class="card-description">
                Total transaksi yang berhasil hari ini
            </div>

            <div class="card-decoration"></div>

        </div>


        {{-- JUMLAH TRANSAKSI --}}

        <div class="dashboard-card">

            <div class="card-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 3h2l2 12h11l3-9H6m2 9l-1 3h12M9 21h.01M17 21h.01"/>
                </svg>
            </div>

            <div class="card-label">
                Jumlah Transaksi Hari Ini
            </div>

            <div class="card-value">
                {{ number_format($todayTransactions, 0, ',', '.') }}
            </div>

            <div class="card-description">
                Transaksi berhasil hari ini
            </div>

            <div class="card-decoration"></div>

        </div>


        {{-- PRODUK TERLARIS --}}

        <div class="dashboard-card">

            <div class="card-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 3l2.5 5 5.5.8-4 3.9 1 5.5-5-2.6-5 2.6 1-5.5-4-3.9 5.5-.8L12 3z"/>
                </svg>
            </div>

            <div class="card-label">
                Produk Terlaris
            </div>

            <div class="card-value">
                {{ $topProducts->count() }}
            </div>

            <div class="card-description">
                Produk terlaris bulan ini
            </div>

            <div class="card-decoration"></div>

        </div>

    </div>


    {{-- GRAFIK PENJUALAN --}}

    <div class="dashboard-chart">

        <div class="section-header">

            <div>
                <h2 class="section-title">
                    Grafik Penjualan
                </h2>

                <p class="section-subtitle">
                    Ringkasan penjualan selama 7 hari terakhir.
                </p>
            </div>

            <div class="section-badge">
                7 Hari Terakhir
            </div>

        </div>

        <div class="chart-container">
            <canvas id="salesChart"></canvas>
        </div>

    </div>


    {{-- PRODUK TERLARIS --}}

    <div class="dashboard-section">

        <div class="section-header">

            <div>
                <h2 class="section-title">
                    5 Produk Terlaris Bulan Ini
                </h2>

                <p class="section-subtitle">
                    Produk dengan jumlah penjualan terbanyak.
                </p>
            </div>

            <div class="section-badge">
                Bulan Ini
            </div>

        </div>


        <div class="product-list">

            @forelse ($topProducts as $index => $item)

                <div class="product-card">

                    <div class="product-rank">
                        {{ $index + 1 }}
                    </div>

                    <div class="product-icon">

                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 8h16l-1.5 12h-13L4 8zm4 0V6a4 4 0 018 0v2M9 12v4m6-4v4"/>
                        </svg>

                    </div>

                    <div class="product-name">
                        {{ $item->product->name ?? 'Produk tidak tersedia' }}
                    </div>

                    <div class="product-qty">
                        {{ number_format($item->total_qty, 0, ',', '.') }} terjual
                    </div>

                </div>

            @empty

                <div class="empty-product">

                    <div class="empty-icon">

                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 8h18l-2 12H5L3 8zm4 0V6a5 5 0 0110 0v2M9 13h6"/>
                        </svg>

                    </div>

                    <div class="empty-title">
                        Belum Ada Data Penjualan
                    </div>

                    <div class="empty-description">
                        Belum ada produk yang terjual pada bulan ini.
                    </div>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('salesChart');

    if (!canvas || typeof Chart === 'undefined') return;

    const salesData = @json($salesChart);

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: salesData.map(item => item.label),

            datasets: [{
                label: 'Total Penjualan',
                data: salesData.map(item => item.sales),

                backgroundColor: '#B77B4B',
                hoverBackgroundColor: '#684332',

                borderRadius: 8,
                borderSkipped: false,
                maxBarThickness: 45
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    backgroundColor: '#38251D',
                    padding: 12,

                    callbacks: {
                        label: function(context) {
                            return 'Penjualan: Rp ' +
                                new Intl.NumberFormat('id-ID').format(context.raw);
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return 'Rp ' +
                                new Intl.NumberFormat('id-ID').format(value);
                        }
                    },

                    grid: {
                        color: '#E8DCCF'
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

});
</script>

@endpush