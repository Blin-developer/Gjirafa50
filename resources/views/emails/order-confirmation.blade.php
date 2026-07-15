<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Konfirmimi i Porosisë') }}</title>
</head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.08);">

                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#FF6200,#e05500);padding:30px 40px;text-align:center;">
                            <h1 style="margin:0;color:#ffffff;font-size:26px;font-weight:800;letter-spacing:1px;">
                                gjirafa<span style="color:#fff3ec;">50</span>
                            </h1>
                            <p style="margin:8px 0 0;color:rgba(255,255,255,0.85);font-size:13px;">
                                {{ __('Dyqani online më i madh në Kosovë') }}
                            </p>
                        </td>
                    </tr>

                    {{-- Success Icon --}}
                    <tr>
                        <td style="padding:30px 40px 10px;text-align:center;">
                            <div style="width:60px;height:60px;border-radius:50%;background:#d4edda;display:inline-block;text-align:center;line-height:60px;margin-bottom:15px;">
                                <span style="font-size:28px;color:#155724;line-height:60px;vertical-align:middle;">✓</span>
                            </div>
                            <h2 style="margin:0 0 8px;color:#1a1a1a;font-size:22px;font-weight:700;">
                                {{ __('Porosia u konfirmua!') }}
                            </h2>
                            <p style="margin:0;color:#666;font-size:14px;">
                                {{ __('Faleminderit për blerjen, :name!', ['name' => $order->first_name]) }}
                            </p>
                        </td>
                    </tr>

                    {{-- Order Info --}}
                    <tr>
                        <td style="padding:20px 40px;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#f9f9f9;border-radius:8px;padding:20px;">
                                <tr>
                                    <td style="padding:6px 15px;font-size:13px;color:#888;">{{ __('Nr. Faturës:') }}</td>
                                    <td style="padding:6px 15px;font-size:13px;color:#1a1a1a;font-weight:700;text-align:right;">{{ $order->invoice_number }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 15px;font-size:13px;color:#888;">{{ __('Data:') }}</td>
                                    <td style="padding:6px 15px;font-size:13px;color:#1a1a1a;text-align:right;">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 15px;font-size:13px;color:#888;">{{ __('Mënyra e Pagesës:') }}</td>
                                    <td style="padding:6px 15px;font-size:13px;color:#1a1a1a;text-align:right;">{{ $order->payment_method === 'card' ? __('Kartelë bankare') : __('Para në dorë') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 15px;font-size:13px;color:#888;">{{ __('Statusi i Pagesës:') }}</td>
                                    <td style="padding:6px 15px;font-size:13px;text-align:right;">
                                        <span style="background:#d4edda;color:#155724;padding:3px 12px;border-radius:12px;font-size:11px;font-weight:700;">
                                            @switch($order->payment_status)
                                                @case('paid') {{ __('E paguar') }} @break
                                                @case('pending') {{ __('Në pritje') }} @break
                                                @case('failed') {{ __('Dështuar') }} @break
                                                @case('refunded') {{ __('Rimbursuar') }} @break
                                            @endswitch
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Products --}}
                    <tr>
                        <td style="padding:10px 40px;">
                            <h3 style="margin:0 0 12px;font-size:14px;color:#1a1a1a;font-weight:700;">{{ __('Produktet e porositura') }}</h3>
                            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                                <thead>
                                    <tr style="border-bottom:2px solid #eee;">
                                        <th style="padding:8px 0;text-align:left;font-size:11px;color:#999;text-transform:uppercase;">{{ __('Produkti') }}</th>
                                        <th style="padding:8px 0;text-align:center;font-size:11px;color:#999;text-transform:uppercase;">{{ __('Sasia') }}</th>
                                        <th style="padding:8px 0;text-align:right;font-size:11px;color:#999;text-transform:uppercase;">{{ __('Çmimi') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr style="border-bottom:1px solid #f0f0f0;">
                                            <td style="padding:10px 0;font-size:13px;color:#333;">{{ $item->product_name }}</td>
                                            <td style="padding:10px 0;text-align:center;font-size:13px;color:#666;">× {{ $item->quantity }}</td>
                                            <td style="padding:10px 0;text-align:right;font-size:13px;color:#1a1a1a;font-weight:600;">{{ number_format($item->subtotal, 2) }} €</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    {{-- Totals --}}
                    <tr>
                        <td style="padding:15px 40px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding:4px 0;font-size:13px;color:#888;">{{ __('Nëntotali') }}</td>
                                    <td style="padding:4px 0;text-align:right;font-size:13px;color:#333;">{{ number_format($order->subtotal, 2) }} €</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px 0;font-size:13px;color:#888;">{{ __('Transporti') }}</td>
                                    <td style="padding:4px 0;text-align:right;font-size:13px;color:#28a745;font-weight:600;">{{ __('Falas') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px 0;font-size:13px;color:#888;">{{ __('TVSH (18%)') }}</td>
                                    <td style="padding:4px 0;text-align:right;font-size:13px;color:#333;">{{ number_format($order->tax, 2) }} €</td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="padding:8px 0 0;"><hr style="border:none;border-top:2px solid #FF6200;"></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;font-size:16px;font-weight:800;color:#1a1a1a;">{{ __('TOTALI') }}</td>
                                    <td style="padding:8px 0;text-align:right;font-size:16px;font-weight:800;color:#FF6200;">{{ number_format($order->total, 2) }} €</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Shipping Address --}}
                    <tr>
                        <td style="padding:10px 40px;">
                            <div style="background:#fff3ec;border-radius:8px;padding:15px 20px;">
                                <p style="margin:0 0 5px;font-size:11px;color:#999;text-transform:uppercase;letter-spacing:0.5px;">📦 {{ __('Adresa e Dërgesës') }}</p>
                                <p style="margin:0;font-size:13px;color:#333;">
                                    {{ $order->first_name }} {{ $order->last_name }}<br>
                                    {{ $order->address }}<br>
                                    Tel: {{ $order->phone }}
                                </p>
                            </div>
                        </td>
                    </tr>

                    {{-- Download Button --}}
                    <tr>
                        <td style="padding:25px 40px;text-align:center;">
                            <a href="{{ $downloadUrl }}"
                               style="display:inline-block;background:#FF6200;color:#ffffff;padding:14px 35px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:700;letter-spacing:0.3px;">
                                📄 {{ __('Shkarko Faturën PDF') }}
                            </a>
                            <p style="margin:10px 0 0;font-size:12px;color:#999;">
                                {{ __('Fatura është gjithashtu e bashkangjitur si PDF në këtë email.') }}
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background:#1a1a1a;padding:25px 40px;text-align:center;">
                            <p style="margin:0 0 5px;color:rgba(255,255,255,0.7);font-size:12px;">
                                {{ __('Faleminderit që bëni blerje me ne! 🧡') }}
                            </p>
                            <p style="margin:0;color:rgba(255,255,255,0.4);font-size:11px;">
                                {{ __('Gjirafa50 L.L.C. | Rr. Agim Ramadani, Nr. 50, Prishtinë') }}<br>
                                info@gjirafa50.com | +383 44 123 456
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
