@extends('layouts.app')

@section('content')

<style>
    .expense-create-page {
        min-height: calc(100vh - 70px);
        background: #faf6f1;
        padding: 35px 45px;
    }

    .expense-create-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .create-header {
        margin-bottom: 25px;
    }

    .create-title {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        color: #6b3828;
    }

    .create-subtitle {
        margin-top: 8px;
        color: #92796d;
        font-size: 15px;
    }

    .form-card {
        background: #fff;
        border: 1px solid #f0e4da;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(107, 56, 40, .06);
        padding: 30px;
    }

    .form-card-title {
        margin: 0 0 25px;
        font-size: 19px;
        font-weight: 700;
        color: #6b3828;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-label {
        display: block;
        margin-bottom: 9px;
        font-size: 14px;
        font-weight: 600;
        color: #6b3828;
    }

    .form-input {
        width: 100%;
        min-height: 48px;
        padding: 12px 14px;
        border: 1px solid #e7d5c8;
        border-radius: 9px;
        outline: none;
        font-size: 14px;
        color: #49352c;
        background: #fff;
        box-sizing: border-box;
    }

    .form-input:focus {
        border-color: #e87845;
        box-shadow: 0 0 0 3px rgba(232, 120, 69, .12);
    }

    textarea.form-input {
        min-height: 110px;
        resize: vertical;
    }

    .form-input.is-invalid {
        border-color: #dc2626;
    }

    .error-message {
        margin-top: 7px;
        color: #dc2626;
        font-size: 13px;
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 8px;
    }

    .btn-save,
    .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 0 22px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-save {
        background: #e87845;
        color: #fff;
        border: none;
    }

    .btn-save:hover {
        background: #d96332;
    }

    .btn-back {
        background: #f5ede6;
        color: #79513e;
        border: 1px solid #ead9cc;
    }

    .btn-back:hover {
        background: #eee0d5;
    }

    @media (max-width: 768px) {
        .expense-create-page {
            padding: 25px 15px;
        }

        .form-card {
            padding: 22px;
        }

        .create-title {
            font-size: 25px;
        }

        .form-actions {
            flex-wrap: wrap;
        }
    }

    /* DARK COFFEE - EDIT PENGELUARAN */
body[data-theme="dark"] .expense-create-page {
    background: #1C1917;
}

body[data-theme="dark"] .create-title,
body[data-theme="dark"] .form-card-title,
body[data-theme="dark"] .form-label {
    color: #F5EDE6;
}

body[data-theme="dark"] .create-subtitle {
    color: #B7A397;
}

body[data-theme="dark"] .form-card {
    background: #29211D;
    border-color: #594438;
    box-shadow: 0 5px 18px rgba(0, 0, 0, .18);
}

body[data-theme="dark"] .form-input {
    background: #382820;
    color: #F5EDE6;
    border-color: #594438;
}

body[data-theme="dark"] .form-input::placeholder {
    color: #A99588;
}

body[data-theme="dark"] .form-input:focus {
    border-color: #B77B4B;
    box-shadow: 0 0 0 3px rgba(183, 123, 75, .16);
}

body[data-theme="dark"] .form-input option {
    background: #382820;
    color: #F5EDE6;
}

body[data-theme="dark"] .btn-save {
    background: #805337;
    color: #FFFFFF;
}

body[data-theme="dark"] .btn-save:hover {
    background: #A8734C;
}

body[data-theme="dark"] .btn-back {
    background: #382820;
    color: #E5C8AF;
    border-color: #594438;
}

body[data-theme="dark"] .btn-back:hover {
    background: #594438;
}
</style>

<div class="expense-create-page">
    <div class="expense-create-container">

        <div class="create-header">
            <h1 class="create-title">Edit Pengeluaran</h1>
            <p class="create-subtitle">
                Perbarui informasi pengeluaran RUANG SEDUH.
            </p>
        </div>

        <div class="form-card">
            <h2 class="form-card-title">Informasi Pengeluaran</h2>

            <form action="{{ route('expenses.update', $expense) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="category" class="form-label">
                        Kategori Pengeluaran
                    </label>

                    <select
                        id="category"
                        name="category"
                        class="form-input @error('category') is-invalid @enderror"
                        required
                    >
                        <option value="">Pilih kategori</option>

                        @foreach ([
                            'Pembelian Stok',
                            'Operasional',
                            'Listrik & Air',
                            'Gaji',
                            'Perawatan',
                            'Lainnya'
                        ] as $category)
                            <option value="{{ $category }}"
                                {{ old('category', $expense->category) === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    @error('category')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">
                        Deskripsi Pengeluaran
                    </label>

                    <input
                        type="text"
                        id="description"
                        name="description"
                        value="{{ old('description', $expense->description) }}"
                        placeholder="Contoh: Pembelian biji kopi"
                        class="form-input @error('description') is-invalid @enderror"
                        required
                    >

                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="amount" class="form-label">
                        Nominal Pengeluaran (Rp)
                    </label>

                    <input
                        type="text"
                        id="amount"
                        name="amount"
                        value="{{ old('amount', $expense->amount) }}"
                        placeholder="Contoh: 500.000"
                        inputmode="numeric"
                        class="form-input @error('amount') is-invalid @enderror"
                        required
                    >

                    @error('amount')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="expense_date" class="form-label">
                        Tanggal Pengeluaran
                    </label>

                    <input
                        type="date"
                        id="expense_date"
                        name="expense_date"
                        value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                        class="form-input @error('expense_date') is-invalid @enderror"
                        required
                    >

                    @error('expense_date')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">
                        Catatan (Opsional)
                    </label>

                    <textarea
                        id="notes"
                        name="notes"
                        class="form-input @error('notes') is-invalid @enderror"
                        placeholder="Tambahkan catatan jika diperlukan..."
                    >{{ old('notes', $expense->notes) }}</textarea>

                    @error('notes')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        Perbarui Pengeluaran
                    </button>

                    <a href="{{ route('expenses.index') }}" class="btn-back">
                        Kembali
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const amountInput = document.getElementById('amount');
    const form = amountInput.closest('form');

    function formatRupiah(value) {
        const angka = value.replace(/\D/g, '');

        if (!angka) {
            return '';
        }

        return new Intl.NumberFormat('id-ID').format(Number(angka));
    }

    const nilaiAwal = Number(amountInput.value);

    amountInput.value = Number.isFinite(nilaiAwal)
        ? new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(nilaiAwal)
        : '';
    amountInput.addEventListener('input', function () {
        this.value = formatRupiah(this.value);
    });

    form.addEventListener('submit', function () {
        amountInput.value = amountInput.value.replace(/\D/g, '');
    });
});
</script>
@endsection