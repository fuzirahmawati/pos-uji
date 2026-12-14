@extends('layouts.app')

@section('content')
<style>
    .activity-page {
        min-height: calc(100vh - 70px);
        padding: 30px;
        background: #F7F1E8;
        color: #352820;
    }

    .activity-container {
        max-width: 1500px;
        margin: auto;
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .activity-header h1 {
        font-size: 27px;
        font-weight: 800;
        margin: 0;
    }

    .activity-header p {
        color: #806e60;
        margin: 5px 0 0;
    }

    .activity-card {
        background: #fff;
        border: 1px solid #E8DCCF;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 4px 15px rgba(53,40,32,.05);
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 13px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .filter-group select,
    .filter-group input {
        width: 100%;
        height: 42px;
        border: 1px solid #D9C8B8;
        border-radius: 8px;
        padding: 0 10px;
        background: #FAF7F2;
        color: #352820;
        font-size: 13px;
    }

    .filter-actions {
        display: flex;
        gap: 8px;
    }

    .activity-btn {
        height: 42px;
        border: none;
        border-radius: 8px;
        padding: 0 16px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-filter {
        background: #684332;
        color: white;
    }

    .btn-reset {
        background: #E8DCCF;
        color: #352820;
    }

    .activity-table-wrap {
        overflow-x: auto;
    }

    .activity-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .activity-table th {
        text-align: left;
        background: #F7F1E8;
        color: #684332;
        padding: 14px 12px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .activity-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #F0E8DF;
        font-size: 13px;
        vertical-align: middle;
    }

    .activity-table tr:hover td {
        background: #FCFAF7;
    }

    .user-name {
        font-weight: 700;
    }

    .user-role {
        display: block;
        font-size: 11px;
        color: #8A7667;
        margin-top: 4px;
    }

    .activity-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-created {
        background: #E1EFE2;
        color: #32643A;
    }

    .badge-updated {
        background: #FFF0D8;
        color: #946018;
    }

    .badge-deleted {
        background: #F9E1DE;
        color: #A33F35;
    }

    .badge-default {
        background: #E8DCCF;
        color: #684332;
    }

    .module-label {
        font-weight: 700;
        color: #684332;
    }

    .activity-description {
        max-width: 330px;
        line-height: 1.5;
    }

    .activity-date {
        white-space: nowrap;
        color: #806e60;
        font-size: 12px;
    }

    .empty-activity {
        text-align: center;
        padding: 45px 15px !important;
        color: #927F70;
    }

    .pagination-area {
        margin-top: 20px;
    }

    @media(max-width: 900px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .activity-page {
            padding: 18px 12px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .activity-header h1 {
            font-size: 22px;
        }
    }

    /* DARK MODE RUANG SEDUH */
body[data-theme="dark"] .activity-page {
    background: #1C1917 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .activity-header p {
    color: #C2ADA0 !important;
}

body[data-theme="dark"] .activity-card {
    background: #29211D !important;
    border-color: #4B3A30 !important;
    box-shadow: 0 5px 18px rgba(0,0,0,.2);
}

body[data-theme="dark"] .filter-group label {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .filter-group select,
body[data-theme="dark"] .filter-group input {
    background: #342922 !important;
    border-color: #684332 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .activity-table {
    background: #29211D !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .activity-table th {
    background: #382B24 !important;
    color: #E8C6A5 !important;
}

body[data-theme="dark"] .activity-table td {
    background: #29211D !important;
    color: #F5EDE6 !important;
    border-color: #4B3A30 !important;
}

body[data-theme="dark"] .activity-table tr:hover td {
    background: #382B24 !important;
}

body[data-theme="dark"] .user-role,
body[data-theme="dark"] .activity-date {
    color: #C2ADA0 !important;
}

body[data-theme="dark"] .module-label {
    color: #E8C6A5 !important;
}

body[data-theme="dark"] .empty-activity {
    color: #C2ADA0 !important;
}

body[data-theme="dark"] .btn-reset {
    background: #49352A !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .pagination-area {
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .pagination-area a,
body[data-theme="dark"] .pagination-area span {
    background: #342922 !important;
    border-color: #684332 !important;
    color: #F5EDE6 !important;
}

body[data-theme="dark"] .activity-count {
    color: #C2ADA0 !important;
}

body[data-theme="dark"] .badge-created {
    background: #294832 !important;
    color: #B8E2BE !important;
}

body[data-theme="dark"] .badge-updated {
    background: #554021 !important;
    color: #F5D18E !important;
}

body[data-theme="dark"] .badge-deleted {
    background: #542D29 !important;
    color: #F0B5AE !important;
}

body[data-theme="dark"] .badge-default {
    background: #49352A !important;
    color: #E8C6A5 !important;
}
</style>

<div class="activity-page">
    <div class="activity-container">

        <div class="activity-header">
            <div>
                <h1>Riwayat Aktivitas Pengguna</h1>
                <p>Pantau aktivitas Admin dan Kasir dalam sistem RUANG SEDUH.</p>
            </div>
        </div>

        <div class="activity-card">
            <form action="{{ route('activity-logs.index') }}" method="GET">
                <div class="filter-grid">

                    <div class="filter-group">
                        <label>Pengguna</label>
                        <select name="user_id">
                            <option value="">Semua Pengguna</option>
                            @foreach($users as $user)
                                <option value="{{ $user->user_id }}"
                                    {{ request('user_id') == $user->user_id ? 'selected' : '' }}>
                                    {{ $user->user_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Jenis Aktivitas</label>
                        <select name="action">
                            <option value="">Semua Aktivitas</option>
                            @foreach($actions as $action)
                                <option value="{{ $action }}"
                                    {{ request('action') == $action ? 'selected' : '' }}>
                                    {{ ucfirst($action) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Modul</label>
                        <select name="module">
                            <option value="">Semua Modul</option>
                            @foreach($modules as $module)
                                <option value="{{ $module }}"
                                    {{ request('module') == $module ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $module)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Dari Tanggal</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}">
                    </div>

                    <div class="filter-group">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}">
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="activity-btn btn-filter">
                            Terapkan
                        </button>

                        <a href="{{ route('activity-logs.index') }}"
                           class="activity-btn btn-reset">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>

        <div class="activity-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
                <h3 style="font-size:17px;font-weight:800;margin:0;">
                    Daftar Aktivitas
                </h3>

                <span class="activity-count" style="font-size:12px;color:#927F70;">
                    {{ $activities->total() }} aktivitas tercatat
                </span>
            </div>

            <div class="activity-table-wrap">
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pengguna</th>
                            <th>Aktivitas</th>
                            <th>Modul</th>
                            <th>Keterangan</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($activities as $index => $activity)
                            <tr>
                                <td>{{ $activities->firstItem() + $index }}</td>

                                <td>
                                    <span class="user-name">
                                        {{ $activity->user_name }}
                                    </span>

                                    <span class="user-role">
                                        {{ $activity->user_role ?? 'Tidak diketahui' }}
                                    </span>
                                </td>

                                <td>
                                    @php
                                        $badgeClass = match($activity->action) {
                                            'created' => 'badge-created',
                                            'updated' => 'badge-updated',
                                            'deleted' => 'badge-deleted',
                                            default => 'badge-default',
                                        };
                                    @endphp

                                    <span class="activity-badge {{ $badgeClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $activity->action)) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="module-label">
                                        {{ ucfirst(str_replace('_', ' ', $activity->module)) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="activity-description">
                                        {{ $activity->description }}
                                    </div>
                                </td>

                                <td>
                                    <div class="activity-date">
                                        {{ $activity->created_at->timezone('Asia/Jakarta')->format('d/m/Y') }}
                                        <br>
                                        {{ $activity->created_at->timezone('Asia/Jakarta')->format('H:i:s') }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-activity">
                                    Belum ada aktivitas yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-area">
                {{ $activities->links() }}
            </div>
        </div>

    </div>
</div>
@endsection