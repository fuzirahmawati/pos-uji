@extends('layouts.app')

@section('content')
<div class="points-page">
    <div class="points-container">

        {{-- HEADER --}}
        <div class="page-header">
            <div>
                <a href="{{ route('customers.index') }}" class="back-link">
                    <span>←</span> Kembali ke Pelanggan
                </a>

                <h1>Riwayat Poin Member</h1>
                <p class="page-subtitle">
                    Informasi saldo dan aktivitas poin pelanggan.
                </p>
            </div>
        </div>

        {{-- MEMBER CARD --}}
        <div class="member-card">
            <div class="member-info">
                <div class="member-icon">RS</div>

                <div>
                    <span class="member-label">MEMBER RUANG SEDUH</span>
                    <h2>{{ $customer->name }}</h2>
                    <p>Nomor Member: {{ $customer->member_number }}</p>
                </div>
            </div>

            <div class="points-balance">
                <span>Saldo Poin</span>
                <strong>
                    {{ number_format($customer->points_balance, 0, ',', '.') }}
                </strong>
                <small>poin tersedia</small>
            </div>
        </div>

        {{-- HISTORY TABLE --}}
        <div class="history-card">
            <div class="history-header">
                <div>
                    <h2>Aktivitas Poin</h2>
                    <p>Daftar penambahan dan penggunaan poin Member.</p>
                </div>

                <span class="history-count">
                    {{ $histories->total() }} Riwayat
                </span>
            </div>

            <div class="table-wrapper">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis Aktivitas</th>
                            <th class="text-center">Poin</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($histories as $history)
                            <tr>
                                <td class="date-cell">
                                    {{ $history->created_at->format('d M Y') }}
                                    <small>{{ $history->created_at->format('H:i') }}</small>
                                </td>

                                <td>
                                    @php
                                        $typeLabels = [
                                            'earn' => 'Poin Diperoleh',
                                            'redeem' => 'Poin Digunakan',
                                            'reverse_earn' => 'Pembatalan Poin',
                                            'restore_redeem' => 'Pengembalian Poin',
                                        ];

                                        $typeLabel = $typeLabels[$history->type]
                                            ?? ucfirst(str_replace('_', ' ', $history->type));
                                    @endphp

                                    <span class="activity-badge {{ $history->points >= 0 ? 'positive' : 'negative' }}">
                                        {{ $typeLabel }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <strong class="point-value {{ $history->points >= 0 ? 'positive-text' : 'negative-text' }}">
                                        {{ $history->points > 0 ? '+' : '' }}{{ number_format($history->points, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td class="description-cell">
                                    {{ $history->description ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <div class="empty-icon">◎</div>
                                        <strong>Belum Ada Riwayat Poin</strong>
                                        <p>Aktivitas poin pelanggan akan muncul di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($histories->hasPages())
                <div class="pagination-wrapper">
                    {{ $histories->links() }}
                </div>
            @endif
        </div>

    </div>
</div>

<style>
    .points-page {
        min-height: calc(100vh - 70px);
        padding: 35px 40px;
        background: #f7f1e8;
        color: #352820;
    }

    .points-container {
        max-width: 1150px;
        margin: 0 auto;
    }

    .page-header {
        margin-bottom: 25px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #8a6048;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .back-link:hover {
        color: #352820;
    }

    .page-header h1 {
        margin: 0;
        color: #352820;
        font-size: 27px;
        font-weight: 800;
    }

    .page-subtitle {
        margin: 7px 0 0;
        color: #8b7b70;
        font-size: 13px;
    }

    .member-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        padding: 28px 32px;
        margin-bottom: 25px;
        background: #38251d;
        border-radius: 16px;
        color: #fff;
        box-shadow: 0 8px 22px rgba(56, 37, 29, 0.12);
    }

    .member-info {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .member-icon {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #b77b4b;
        color: white;
        font-size: 19px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .member-label {
        color: #d6a77f;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .member-info h2 {
        margin: 5px 0;
        color: #fff;
        font-size: 21px;
        font-weight: 700;
    }

    .member-info p {
        margin: 0;
        color: #d5c5ba;
        font-size: 12px;
    }

    .points-balance {
        min-width: 170px;
        padding-left: 28px;
        border-left: 1px solid rgba(255,255,255,.2);
        display: flex;
        flex-direction: column;
    }

    .points-balance span {
        color: #d5c5ba;
        font-size: 12px;
    }

    .points-balance strong {
        margin: 4px 0;
        color: #e8b77f;
        font-size: 32px;
        line-height: 1.2;
    }

    .points-balance small {
        color: #d5c5ba;
        font-size: 11px;
    }

    .history-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #eee5db;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(56, 37, 29, 0.04);
    }

    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 24px 27px;
        border-bottom: 1px solid #f0ebe5;
    }

    .history-header h2 {
        margin: 0;
        color: #38251d;
        font-size: 17px;
        font-weight: 750;
    }

    .history-header p {
        margin: 6px 0 0;
        color: #94867c;
        font-size: 12px;
    }

    .history-count {
        padding: 7px 12px;
        border-radius: 20px;
        background: #f7f1e8;
        color: #79543d;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .history-table thead {
        background: #faf7f3;
    }

    .history-table th {
        padding: 15px 20px;
        color: #806c5e;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .history-table td {
        padding: 17px 20px;
        border-bottom: 1px solid #f2eee9;
        color: #51443b;
        font-size: 12px;
        vertical-align: middle;
    }

    .history-table tbody tr:last-child td {
        border-bottom: none;
    }

    .history-table tbody tr:hover {
        background: #fdfbf9;
    }

    .date-cell {
        font-weight: 650;
        white-space: nowrap;
    }

    .date-cell small {
        display: block;
        margin-top: 4px;
        color: #a29489;
        font-size: 11px;
        font-weight: 400;
    }

    .activity-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .activity-badge.positive {
        background: #eaf4ec;
        color: #39764a;
    }

    .activity-badge.negative {
        background: #fbeceb;
        color: #a84b42;
    }

    .text-center {
        text-align: center !important;
    }

    .point-value {
        font-size: 13px;
        white-space: nowrap;
    }

    .positive-text {
        color: #398052;
    }

    .negative-text {
        color: #b34f45;
    }

    .description-cell {
        min-width: 200px;
        line-height: 1.6;
    }

    .empty-state {
        padding: 45px 15px;
        text-align: center;
    }

    .empty-icon {
        margin-bottom: 12px;
        color: #c5a68d;
        font-size: 35px;
    }

    .empty-state strong {
        display: block;
        color: #594438;
        font-size: 14px;
    }

    .empty-state p {
        margin: 7px 0 0;
        color: #a29489;
        font-size: 12px;
    }

    .pagination-wrapper {
        padding: 18px 25px;
        border-top: 1px solid #f0ebe5;
    }

    @media (max-width: 768px) {
        .points-page {
            padding: 25px 15px;
        }

        .page-header h1 {
            font-size: 23px;
        }

        .member-card {
            align-items: flex-start;
            flex-direction: column;
            padding: 23px;
        }

        .member-info {
            gap: 13px;
        }

        .member-info h2 {
            font-size: 17px;
        }

        .points-balance {
            width: 100%;
            padding: 17px 0 0;
            border-left: none;
            border-top: 1px solid rgba(255,255,255,.2);
        }

        .points-balance strong {
            font-size: 27px;
        }

        .history-header {
            align-items: flex-start;
            padding: 20px;
        }

        .history-header h2 {
            font-size: 15px;
        }
    }

    /* ==============================
   DARK COFFEE - RIWAYAT POIN
============================== */

body[data-theme="dark"] .points-page {
    background: #1C1917 !important;
    color: #F5EDE6;
}

body[data-theme="dark"] .page-header h1 {
    color: #F5EDE6;
}

body[data-theme="dark"] .page-subtitle {
    color: #B7A397;
}

body[data-theme="dark"] .back-link {
    color: #D6A77F;
}

body[data-theme="dark"] .back-link:hover {
    color: #F5EDE6;
}

body[data-theme="dark"] .member-card {
    background: linear-gradient(135deg, #382820, #594438) !important;
    border: 1px solid #684F3E;
}

body[data-theme="dark"] .member-info h2 {
    color: #F5EDE6;
}

body[data-theme="dark"] .member-info p,
body[data-theme="dark"] .points-balance span,
body[data-theme="dark"] .points-balance small {
    color: #D0BFB2;
}

body[data-theme="dark"] .member-label {
    color: #E5B98F;
}

body[data-theme="dark"] .points-balance strong {
    color: #E5B98F;
}

body[data-theme="dark"] .history-card {
    background: #29211D;
    border-color: #594438;
}

body[data-theme="dark"] .history-header {
    border-bottom-color: #594438;
}

body[data-theme="dark"] .history-header h2 {
    color: #F5EDE6;
}

body[data-theme="dark"] .history-header p {
    color: #B7A397;
}

body[data-theme="dark"] .history-count {
    background: #382820;
    color: #E5C8AF;
}

body[data-theme="dark"] .history-table thead {
    background: #382820;
}

body[data-theme="dark"] .history-table th {
    color: #D6A77F;
}

body[data-theme="dark"] .history-table td {
    color: #E5D8CE;
    border-bottom-color: #46352C;
}

body[data-theme="dark"] .history-table tbody tr:hover {
    background: #382820;
}

body[data-theme="dark"] .date-cell small {
    color: #B7A397;
}

body[data-theme="dark"] .activity-badge.positive {
    background: #244331;
    color: #A7D8B3;
}

body[data-theme="dark"] .activity-badge.negative {
    background: #512D29;
    color: #F0A39C;
}

body[data-theme="dark"] .positive-text {
    color: #8FD0A1;
}

body[data-theme="dark"] .negative-text {
    color: #F0A39C;
}

body[data-theme="dark"] .empty-icon {
    color: #B77B4B;
}

body[data-theme="dark"] .empty-state strong {
    color: #F5EDE6;
}

body[data-theme="dark"] .empty-state p {
    color: #B7A397;
}

body[data-theme="dark"] .pagination-wrapper {
    border-top-color: #594438;
}
</style>
@endsection