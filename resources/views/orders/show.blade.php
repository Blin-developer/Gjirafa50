@extends('layouts.app')

@section('title', __('Porosia') . ' ' . $order->invoice_number . ' - gjirafa50')

@section('content')

{{-- Header --}}
<div class="gj-section-header mb-4">
    <div class="d-flex align-items-center gap-2">
        <h1 class="gj-section-title">
            <i class="bi bi-receipt me-2" style="color:var(--gj-orange);"></i>{{ __('Detajet e Porosisë') }}
        </h1>
    </div>
    <a href="{{ route('orders.index') }}" style="color:var(--gj-orange);font-size:0.85rem;font-weight:600;text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i> {{ __('Porositë e mia') }}
    </a>
</div>

<div class="row g-4">

    {{-- ── Left: Order Details ─────────────────── --}}
    <div class="col-lg-8">

        {{-- Order Info Card --}}
        <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="fw-bold mb-1" style="font-size:1rem;">
                            <i class="bi bi-hash" style="color:var(--gj-orange);"></i> {{ $order->invoice_number }}
                        </h5>
                        <small class="text-muted" style="font-size:0.78rem;">
                            <i class="bi bi-calendar3 me-1"></i>{{ $order->created_at->format('d.m.Y — H:i') }}
                        </small>
                    </div>
                    <div class="d-flex gap-2 mt-2 mt-sm-0">
                        @php
                            $paymentColors = [
                                'paid' => ['bg' => '#d4edda', 'text' => '#155724', 'label' => __('E paguar')],
                                'pending' => ['bg' => '#fff3cd', 'text' => '#856404', 'label' => __('Në pritje')],
                                'failed' => ['bg' => '#f8d7da', 'text' => '#721c24', 'label' => __('Dështuar')],
                                'refunded' => ['bg' => '#e2e3e5', 'text' => '#383d41', 'label' => __('Rimbursuar')],
                            ];
                            $ps = $paymentColors[$order->payment_status] ?? $paymentColors['pending'];

                            $statusColors = [
                                'pending' => ['bg' => '#fff3cd', 'text' => '#856404', 'label' => __('Në pritje')],
                                'processing' => ['bg' => '#cce5ff', 'text' => '#004085', 'label' => __('Në procesim')],
                                'shipped' => ['bg' => '#d1ecf1', 'text' => '#0c5460', 'label' => __('Dërguar')],
                                'delivered' => ['bg' => '#d4edda', 'text' => '#155724', 'label' => __('Dorëzuar')],
                                'cancelled' => ['bg' => '#f8d7da', 'text' => '#721c24', 'label' => __('Anuluar')],
                            ];
                            $os = $statusColors[$order->order_status] ?? $statusColors['pending'];
                        @endphp
                        <span class="badge rounded-pill" style="background:{{ $ps['bg'] }};color:{{ $ps['text'] }};font-size:0.75rem;padding:5px 12px;">
                            <i class="bi bi-credit-card me-1"></i>{{ $ps['label'] }}
                        </span>
                        <span class="badge rounded-pill" style="background:{{ $os['bg'] }};color:{{ $os['text'] }};font-size:0.75rem;padding:5px 12px;">
                            <i class="bi bi-truck me-1"></i>{{ $os['label'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Products Card --}}
        <div class="card border-0 shadow-sm" style="border-radius:12px;overflow:hidden;">
            <div class="card-body p-0">
                {{-- Table Header --}}
                <div class="d-none d-md-flex align-items-center px-4 py-2"
                     style="background:#f8f8f8;border-bottom:1px solid #eee;font-size:0.75rem;font-weight:700;text-transform:uppercase;color:#999;letter-spacing:0.4px;">
                    <div style="flex:2;">{{ __('Produkti') }}</div>
                    <div class="text-center" style="flex:1;">{{ __('Çmimi') }}</div>
                    <div class="text-center" style="flex:1;">{{ __('Sasia') }}</div>
                    <div class="text-end" style="flex:1;">{{ __('Nëntotali') }}</div>
                </div>

                @foreach($order->items as $item)
                    <div class="d-flex align-items-center gap-3 px-4 py-3" style="border-bottom:1px solid #f0f0f0;">
                        {{-- Image --}}
                        <div class="flex-shrink-0"
                             style="width:55px;height:55px;background:#fafafa;border:1px solid #eee;border-radius:8px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                            @if($item->product_image)
                                <img src="{{ asset('storage/' . $item->product_image) }}"
                                     alt="{{ $item->product_name }}"
                                     style="max-width:100%;max-height:100%;object-fit:contain;padding:3px;">
                            @else
                                <i class="bi bi-image text-muted" style="font-size:0.7rem;"></i>
                            @endif
                        </div>

                        {{-- Name --}}
                        <div style="flex:2;min-width:0;">
                            <p class="mb-0 fw-semibold" style="font-size:0.85rem;">{{ $item->product_name }}</p>
                        </div>

                        {{-- Unit Price --}}
                        <div class="text-center d-none d-md-block" style="flex:1;">
                            <span style="font-size:0.85rem;color:var(--gj-orange);font-weight:600;">
                                {{ number_format($item->unit_price, 2) }} €
                            </span>
                        </div>

                        {{-- Quantity --}}
                        <div class="text-center" style="flex:1;">
                            <span class="badge" style="background:#f5f5f5;color:#333;font-size:0.82rem;padding:4px 12px;border-radius:6px;">
                                × {{ $item->quantity }}
                            </span>
                        </div>

                        {{-- Subtotal --}}
                        <div class="text-end" style="flex:1;">
                            <span class="fw-bold" style="font-size:0.88rem;">{{ number_format($item->subtotal, 2) }} €</span>
                        </div>
                    </div>
                @endforeach

                {{-- Totals --}}
                <div class="px-4 py-3" style="background:#fafafa;">
                    <div class="d-flex justify-content-between mb-1" style="font-size:0.85rem;">
                        <span class="text-muted">{{ __('Nëntotali') }}</span>
                        <span class="fw-semibold">{{ number_format($order->subtotal, 2) }} €</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:0.85rem;">
                        <span class="text-muted">{{ __('Transporti') }}</span>
                        <span class="text-success fw-semibold">{{ __('Falas') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.85rem;">
                        <span class="text-muted">{{ __('TVSH (18%)') }}</span>
                        <span class="fw-semibold">{{ number_format($order->tax, 2) }} €</span>
                    </div>
                    <hr style="border-color:#ddd;">
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold" style="font-size:1.05rem;">{{ __('Totali') }}</span>
                        <span class="fw-bold" style="font-size:1.2rem;color:var(--gj-orange);">
                            {{ number_format($order->total, 2) }} €
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Right: Customer Info + Actions ─────── --}}
    <div class="col-lg-4">

        {{-- Customer Info --}}
        <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="font-size:0.9rem;">
                    <i class="bi bi-person-fill me-1" style="color:var(--gj-orange);"></i> {{ __('Informacioni i Klientit') }}
                </h6>
                <div class="mb-2" style="font-size:0.82rem;">
                    <span class="text-muted">{{ __('Emri:') }}</span>
                    <span class="fw-semibold">{{ $order->first_name }} {{ $order->last_name }}</span>
                </div>
                <div class="mb-2" style="font-size:0.82rem;">
                    <span class="text-muted">{{ __('Email:') }}</span>
                    <span class="fw-semibold">{{ $order->email }}</span>
                </div>
                <div class="mb-2" style="font-size:0.82rem;">
                    <span class="text-muted">{{ __('Telefoni:') }}</span>
                    <span class="fw-semibold">{{ $order->phone }}</span>
                </div>
                <div style="font-size:0.82rem;">
                    <span class="text-muted">{{ __('Adresa:') }}</span>
                    <span class="fw-semibold">{{ $order->address }}</span>
                </div>
                <hr style="border-color:#eee; margin:15px 0 10px 0;">
                <div style="font-size:0.82rem;">
                    <span class="text-muted d-block mb-1">{{ __('Mënyra e pagesës:') }}</span>
                    <span class="fw-semibold">
                        @if($order->payment_method === 'card')
                            <i class="bi bi-credit-card text-primary me-1"></i> {{ __('Kartelë bankare') }}
                            <div class="text-muted mt-1" style="font-size:0.75rem;"><i class="bi bi-info-circle me-1"></i>{{ __('Pagesa është simuluar për qëllime demonstrimi.') }}</div>
                        @else
                            <i class="bi bi-cash text-success me-1"></i> {{ __('Para në dorë') }}
                            <div class="text-muted mt-1" style="font-size:0.75rem;"><i class="bi bi-info-circle me-1"></i>{{ __('Pagesa do të kryhet gjatë dorëzimit.') }}</div>
                        @endif
                    </span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="font-size:0.9rem;">
                    <i class="bi bi-gear me-1" style="color:var(--gj-orange);"></i> {{ __('Veprime') }}
                </h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('orders.invoice', $order) }}"
                       class="btn py-2"
                       style="background:var(--gj-orange);color:#fff;font-weight:700;border-radius:10px;font-size:0.85rem;">
                        <i class="bi bi-download me-1"></i> {{ __('Shkarko Faturën PDF') }}
                    </a>
                    <button type="button"
                            onclick="window.open('{{ route('orders.invoice', $order) }}', '_blank')"
                            class="btn py-2"
                            style="background:#f5f5f5;color:#333;font-weight:600;border-radius:10px;font-size:0.85rem;border:1px solid #ddd;">
                        <i class="bi bi-printer me-1"></i> {{ __('Printo Faturën') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
