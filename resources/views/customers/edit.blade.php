@extends('layouts.app')

@section('content')
<div class="customer-edit-card" style="max-width: 750px; margin: 30px auto; padding: 30px; background: #fff; border-radius: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.06);">

    <h2 style="margin: 0 0 8px; color: #38251D;">Edit Pelanggan</h2>

    <p style="color: #88796E; margin-bottom: 25px;">
        Perbarui informasi pelanggan RUANG SEDUH.
    </p>

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 20px;">
            <label for="name" style="display: block; margin-bottom: 8px; font-weight: 600;">
                Nama Pelanggan <span style="color: #dc2626;">*</span>
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $customer->name) }}"
                maxlength="100"
                required
                style="width: 100%; padding: 12px; border: 1px solid #D8C8B8; border-radius: 8px;"
            >

            @error('name')
                <small style="color: #dc2626;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 25px;">
            <label for="phone" style="display: block; margin-bottom: 8px; font-weight: 600;">
                Nomor Telepon
            </label>

            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone', $customer->phone) }}"
                maxlength="20"
                style="width: 100%; padding: 12px; border: 1px solid #D8C8B8; border-radius: 8px;"
            >

            @error('phone')
                <small style="color: #dc2626;">{{ $message }}</small>
            @enderror
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <a href="{{ route('customers.index') }}"
               style="padding: 11px 18px; background: #E8DCCF; color: #38251D; border-radius: 8px; text-decoration: none;">
                Batal
            </a>

            <button type="submit"
                    style="padding: 11px 18px; background: #684332; color: white; border: none; border-radius: 8px; cursor: pointer;">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<style>
    body[data-theme="dark"] .customer-edit-card {
        background: #29211D !important;
        border: 1px solid #594438;
        box-shadow: 0 4px 15px rgba(0,0,0,.2);
    }

    body[data-theme="dark"] .customer-edit-card h2 {
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .customer-edit-card p {
        color: #B7A397 !important;
    }

    body[data-theme="dark"] .customer-edit-card label {
        color: #E5C8AF;
    }

    body[data-theme="dark"] .customer-edit-card input {
        background: #382820 !important;
        color: #F5EDE6 !important;
        border-color: #594438 !important;
    }

    body[data-theme="dark"] .customer-edit-card a {
        background: #594438 !important;
        color: #F5EDE6 !important;
    }

    body[data-theme="dark"] .customer-edit-card button {
        background: #805337 !important;
        color: #FFFFFF !important;
    }

    body[data-theme="dark"] .customer-edit-card button:hover {
        background: #A8734C !important;
    }
</style>
@endsection