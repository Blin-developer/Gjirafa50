<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Faturë') }} — {{ $order->invoice_number }}</title>
    <style>
        /* ── Reset & Base ─────────────────────── */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1a1a1a;
            line-height: 1.5;
            padding: 30px 40px;
        }

        /* ── Header ───────────────────────────── */
        .invoice-header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 3px solid #FF6200;
            padding-bottom: 20px;
        }
        .invoice-header .left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .invoice-header .right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            text-align: right;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #FF6200;
            margin-bottom: 5px;
        }
        .company-info {
            font-size: 10px;
            color: #666;
            line-height: 1.6;
        }
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #1a1a1a;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .invoice-number {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        /* ── Info Boxes ───────────────────────── */
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 25px;
        }
        .info-box {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 6px;
        }
        .info-box:first-child {
            margin-right: 10px;
        }
        .info-box h3 {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #999;
            margin-bottom: 8px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 5px;
        }
        .info-box p {
            font-size: 11px;
            margin-bottom: 3px;
            color: #333;
        }
        .info-box .label {
            color: #888;
            display: inline-block;
            width: 75px;
        }

        /* ── Products Table ───────────────────── */
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .products-table thead th {
            background: #FF6200;
            color: #fff;
            padding: 10px 12px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .products-table thead th:last-child,
        .products-table thead th:nth-child(3),
        .products-table thead th:nth-child(4) {
            text-align: right;
        }
        .products-table tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
        }
        .products-table tbody td:last-child,
        .products-table tbody td:nth-child(3),
        .products-table tbody td:nth-child(4) {
            text-align: right;
        }
        .products-table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        /* ── Totals ───────────────────────────── */
        .totals-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .totals-spacer {
            display: table-cell;
            width: 55%;
        }
        .totals-box {
            display: table-cell;
            width: 45%;
        }
        .totals-box table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-box td {
            padding: 6px 12px;
            font-size: 11px;
        }
        .totals-box .label {
            color: #666;
        }
        .totals-box .value {
            text-align: right;
            font-weight: bold;
        }
        .totals-box .total-row td {
            border-top: 2px solid #FF6200;
            font-size: 14px;
            padding-top: 10px;
            color: #FF6200;
        }

        /* ── Status Badges ────────────────────── */
        .status-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-paid {
            background: #d4edda;
            color: #155724;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-failed, .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        .status-processing {
            background: #cce5ff;
            color: #004085;
        }
        .status-shipped {
            background: #d1ecf1;
            color: #0c5460;
        }
        .status-delivered {
            background: #d4edda;
            color: #155724;
        }
        .status-refunded {
            background: #e2e3e5;
            color: #383d41;
        }

        /* ── Footer ───────────────────────────── */
        .invoice-footer {
            border-top: 2px solid #eee;
            padding-top: 20px;
            text-align: center;
        }
        .thank-you {
            font-size: 16px;
            font-weight: bold;
            color: #FF6200;
            margin-bottom: 8px;
        }
        .footer-note {
            font-size: 9px;
            color: #999;
            line-height: 1.6;
        }
    </style>
</head>
<body>

    {{-- ── Header ──────────────────────────────── --}}
    <div class="invoice-header">
        <div class="left">
            <div class="company-name">{{ $company['name'] }}</div>
            <div class="company-info">
                {{ $company['address'] }}<br>
                Tel: {{ $company['phone'] }} | Email: {{ $company['email'] }}<br>
                Web: {{ $company['web'] }} | NUI: {{ $company['tax_id'] }}
            </div>
        </div>
        <div class="right">
            <div class="invoice-title">{{ __('Faturë') }}</div>
            <div class="invoice-number">
                {{ __('Nr:') }} <strong>{{ $order->invoice_number }}</strong><br>
                Data: {{ $order->created_at->format('d.m.Y') }}<br>
                Ora: {{ $order->created_at->format('H:i') }}
            </div>
        </div>
    </div>

    {{-- ── Customer & Order Info ────────────────── --}}
    <div class="info-section">
        <div class="info-box" style="margin-right: 15px;">
            <h3>{{ __('Informacioni i Klientit') }}</h3>
            <p><span class="label">{{ __('Emri:') }}</span> {{ $order->first_name }} {{ $order->last_name }}</p>
            <p><span class="label">{{ __('Email:') }}</span> {{ $order->email }}</p>
            <p><span class="label">{{ __('Telefoni:') }}</span> {{ $order->phone }}</p>
            <p><span class="label">{{ __('Adresa:') }}</span> {{ $order->address }}</p>
        </div>
        <div class="info-box">
            <h3>{{ __('Detajet e Porosisë') }}</h3>
            <p><span class="label">{{ __('Porosia:') }}</span> {{ $order->invoice_number }}</p>
            <p><span class="label">{{ __('Data:') }}</span> {{ $order->created_at->format('d.m.Y H:i') }}</p>
            <p><span class="label">{{ __('Metoda:') }}</span> {{ $order->payment_method === 'card' ? __('Kartelë bankare') : __('Para në dorë') }}</p>
            <p>
                <span class="label">{{ __('Pagesa:') }}</span>
                <span class="status-badge status-{{ $order->payment_status }}">
                    @switch($order->payment_status)
                        @case('paid') {{ __('E paguar') }} @break
                        @case('pending') {{ __('Në pritje') }} @break
                        @case('failed') {{ __('Dështuar') }} @break
                        @case('refunded') {{ __('Rimbursuar') }} @break
                    @endswitch
                </span>
            </p>
            <p>
                <span class="label">{{ __('Statusi:') }}</span>
                <span class="status-badge status-{{ $order->order_status }}">
                    @switch($order->order_status)
                        @case('pending') {{ __('Në pritje') }} @break
                        @case('processing') {{ __('Në procesim') }} @break
                        @case('shipped') {{ __('Dërguar') }} @break
                        @case('delivered') {{ __('Dorëzuar') }} @break
                        @case('cancelled') {{ __('Anuluar') }} @break
                    @endswitch
                </span>
            </p>
        </div>
    </div>

    {{-- ── Products Table ──────────────────────── --}}
    <table class="products-table">
        <thead>
            <tr>
                <th style="width: 10%;">#</th>
                <th style="width: 45%;">{{ __('Produkti') }}</th>
                <th style="width: 15%;">{{ __('Sasia') }}</th>
                <th style="width: 15%;">{{ __('Çmimi') }}</th>
                <th style="width: 15%;">{{ __('Totali') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_price, 2) }} €</td>
                    <td>{{ number_format($item->subtotal, 2) }} €</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ── Totals ──────────────────────────────── --}}
    <div class="totals-section">
        <div class="totals-spacer"></div>
        <div class="totals-box">
            <table>
                <tr>
                    <td class="label">{{ __('Nëntotali') }}:</td>
                    <td class="value">{{ number_format($order->subtotal, 2) }} €</td>
                </tr>
                <tr>
                    <td class="label">{{ __('Transporti') }}:</td>
                    <td class="value">{{ __('Falas') }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('TVSH (18%)') }}:</td>
                    <td class="value">{{ number_format($order->tax, 2) }} €</td>
                </tr>
                <tr class="total-row">
                    <td class="label">{{ __('TOTALI') }}:</td>
                    <td class="value">{{ number_format($order->total, 2) }} €</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- ── Footer ──────────────────────────────── --}}
    <div class="invoice-footer">
        <div class="thank-you">{{ __('Faleminderit për blerjen tuaj! 🧡') }}</div>
        <div class="footer-note">
            {{ __('Kjo faturë u gjenerua automatikisht nga sistemi i :company.', ['company' => $company['name']]) }}<br>
            {{ __('Për çdo pyetje kontaktoni: :email | :phone', ['email' => $company['email'], 'phone' => $company['phone']]) }}<br>
            {{ $company['address'] }}
        </div>
    </div>

</body>
</html>
