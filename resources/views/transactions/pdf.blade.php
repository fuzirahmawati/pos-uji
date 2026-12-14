<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk {{ $transaction->invoice_number }}</title>

    <style>
        @page {
            margin: 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #292524;
            margin: 0;
            padding: 0;
        }

        .receipt {
            width: 100%;
        }

        .header {
            text-align: center;
            padding-bottom: 12px;
            border-bottom: 1px dashed #a8a29e;
        }

        .logo {
            max-width: 65px;
            max-height: 55px;
            margin-bottom: 6px;
        }

        .store-name {
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 1px;
            color: #38251D;
            margin-bottom: 4px;
        }

        .tagline {
            font-size: 9px;
            color: #78716c;
        }

        .store-info {
            text-align: center;
            line-height: 1.6;
            padding: 9px 0;
            font-size: 9px;
            border-bottom: 1px dashed #a8a29e;
        }

        .welcome {
            text-align: center;
            padding: 10px 0;
            line-height: 1.5;
        }

        .welcome strong {
            display: block;
            font-size: 10px;
            margin-bottom: 3px;
        }

        .invoice {
            padding: 9px 0;
            border-top: 1px dashed #a8a29e;
            border-bottom: 1px dashed #a8a29e;
            line-height: 1.7;
        }

        .invoice-number {
            font-size: 12px;
            font-weight: bold;
            text-align: center;
            margin: 4px 0;
        }

        .center {
            text-align: center;
        }

        .section-title {
            font-weight: bold;
            padding: 10px 0 6px;
        }

        .item {
            padding: 7px 0;
            border-bottom: 1px dotted #d6d3d1;
        }

        .item-name {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 4px;
        }

        .item-detail {
            font-size: 9px;
            color: #57534e;
            line-height: 1.5;
        }

        .item-total {
            text-align: right;
            font-weight: bold;
            margin-top: 3px;
        }

        .summary {
            padding: 9px 0;
            border-bottom: 1px dashed #a8a29e;
        }

        .row {
            width: 100%;
            margin-bottom: 6px;
        }

        .row td {
            padding: 2px 0;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .total {
            border-top: 1px solid #57534e;
            font-size: 12px;
            font-weight: bold;
        }

        .total td {
            padding-top: 8px;
        }

        .change {
            font-weight: bold;
        }

        .thank-you {
            text-align: center;
            padding-top: 12px;
            line-height: 1.6;
        }

        .thank-you strong {
            display: block;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .small {
            font-size: 9px;
            color: #78716c;
        }
    </style>
</head>

<body>

    <div class="receipt">

        {{-- IDENTITAS TOKO --}}
        <div class="header">

            @if (!empty($logoPath))
                <img src="{{ $logoPath }}" class="logo" alt="Logo">
                <br>
            @endif

            <div class="store-name">
                {{ $settings->store_name ?: 'RUANG SEDUH' }}
            </div>

            <div class="tagline">
                Coffee • Drinks • Bites
            </div>

        </div>

        {{-- INFORMASI TOKO --}}
        <div class="store-info">

            @if ($settings->store_description)
                {{ $settings->store_description }}<br>
            @endif

            @if ($settings->store_address)
                {{ $settings->store_address }}<br>
            @endif

            @if ($settings->store_phone)
                Telp: {{ $settings->store_phone }}<br>
            @endif

            @if ($settings->store_email)
                {{ $settings->store_email }}
            @endif

        </div>

        {{-- SALAM --}}
        <div class="welcome">
            <strong>Terima kasih telah berkunjung!</strong>
            Selamat menikmati pesanan Anda.
        </div>

        {{-- INFORMASI TRANSAKSI --}}
        <div class="invoice">

            <div class="center small">NOMOR INVOICE</div>

            <div class="invoice-number">
                {{ $transaction->invoice_number }}
            </div>

            <table class="row">
                <tr>
                    <td>Tanggal</td>
                    <td class="right">
                        {{ $transaction->created_at->format('d/m/Y H:i') }}
                    </td>
                </tr>

                <tr>
                    <td>Kasir</td>
                    <td class="right">
                        {{ optional($transaction->user)->name ?? 'Kasir' }}
                    </td>
                </tr>

                <tr>
                    <td>Tipe Pesanan</td>
                    <td class="right">
                        @if ($transaction->order_type === 'dine_in')
                            Dine In
                        @elseif ($transaction->order_type === 'take_away')
                            Take Away
                        @else
                            Tidak Tercatat
                        @endif
                    </td>
                </tr>
            </table>

        </div>

        {{-- DETAIL PRODUK --}}
        <div class="section-title">
            DETAIL PESANAN
        </div>

        @foreach ($transaction->items as $item)

            <div class="item">

                <div class="item-name">
                    {{ $item->product->name ?? 'Produk' }}
                </div>

                <div class="item-detail">
                    {{ $item->quantity }} x
                    Rp {{ number_format($item->price, 0, ',', '.') }}
                </div>

                @if (!empty($item->note))
                    <div class="item-detail">
                        Catatan: {{ $item->note }}
                    </div>
                @endif

                <div class="item-total">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </div>

            </div>

        @endforeach

        {{-- RINGKASAN PEMBAYARAN --}}
        <div class="summary">

            <table class="row">

                <tr>
                    <td>Subtotal</td>
                    <td class="right">
                        Rp {{ number_format($transaction->subtotal_amount, 0, ',', '.') }}
                    </td>
                </tr>

                @if ($transaction->discount_amount > 0)
                    <tr>
                        <td>
                            Diskon
                            @if ($transaction->promotion_name)
                                ({{ $transaction->promotion_name }})
                            @endif
                        </td>
                        <td class="right">
                            - Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @endif

                @if ($transaction->member_discount_amount > 0)
                    <tr>
                        <td>Diskon Member</td>
                        <td class="right">
                            - Rp {{ number_format($transaction->member_discount_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @endif

                @if ($transaction->points_reward_amount > 0)
                    <tr>
                        <td>
                            Penukaran {{ $transaction->points_redeemed }} Poin
                        </td>
                        <td class="right">
                            - Rp {{ number_format($transaction->points_reward_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @endif

                @if ($transaction->service_fee_enabled && $transaction->service_fee_amount > 0)
                    <tr>
                        <td>Biaya Layanan</td>
                        <td class="right">
                            Rp {{ number_format($transaction->service_fee_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @endif

                @if ($transaction->tax_enabled && $transaction->tax_amount > 0)
                    <tr>
                        <td>Pajak</td>
                        <td class="right">
                            Rp {{ number_format($transaction->tax_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @endif

                <tr class="total">
                    <td>TOTAL</td>
                    <td class="right">
                        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <td>Dibayar</td>
                    <td class="right">
                        Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <td>Kembalian</td>
                    <td class="right change">
                        Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                    </td>
                </tr>

            </table>

        </div>

        {{-- PENUTUP --}}
        <div class="thank-you">

            <strong>Terima Kasih!</strong>

            <div>
                Kami tunggu kunjungan Anda kembali.
            </div>

            <div class="small">
                {{ $settings->store_name ?: 'RUANG SEDUH' }}
            </div>

        </div>

    </div>

</body>
</html>