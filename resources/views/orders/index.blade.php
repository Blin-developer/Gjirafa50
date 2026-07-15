@extends('layouts.app')

@section('title', __('Porositë e mia') . ' - gjirafa50')

@section('content')

{{-- Header --}}
<div class="gj-section-header mb-4">
    <div class="d-flex align-items-center gap-2">
        <h1 class="gj-section-title">
            <i class="bi bi-bag-fill me-2" style="color:var(--gj-orange);"></i>{{ __('Porositë e mia') }}
        </h1>
        @if($orders->total() > 0)
            <span class="gj-count-badge">{{ $orders->total() }} {{ __('porosi') }}</span>
        @endif
    </div>
</div>

@if($orders->isEmpty())
    {{-- Empty State --}}
    <div class="gj-empty">
        <i class="bi bi-bag-x" style="color:#ddd;"></i>
        <h4>{{ __('Nuk keni asnjë porosi') }}</h4>
        <p>{{ __('Ende nuk keni bërë asnjë porosi.') }}</p>
        <a href="{{ route('products.index') }}" class="gj-btn-add" style="padding:10px 24px;">
            <i class="bi bi-grid me-1"></i> {{ __('Shfleto katalogun') }}
        </a>
    </div>
@else
    {{-- Orders Table --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px;overflow:hidden;">
        {{-- Table Header (Desktop) --}}
        <div class="d-none d-md-flex align-items-center px-4 py-2"
             style="background:#f8f8f8;border-bottom:1px solid #eee;font-size:0.75rem;font-weight:700;text-transform:uppercase;color:#999;letter-spacing:0.4px;">
            <div style="flex:1.5;">{{ __('Nr. Faturës') }}</div>
            <div class="text-center" style="flex:1;">{{ __('Data') }}</div>
            <div class="text-center" style="flex:1;">{{ __('Totali') }}</div>
            <div class="text-center" style="flex:1;">{{ __('Pagesa') }}</div>
            <div class="text-center" style="flex:1;">{{ __('Statusi') }}</div>
            <div class="text-end" style="flex:1;">{{ __('Veprime') }}</div>
        </div>

        @foreach($orders as $order)
            <div class="d-flex flex-column flex-md-row align-items-md-center gap-2 px-4 py-3"
                 style="border-bottom:1px solid #f0f0f0;">

                {{-- Invoice Number --}}
                <div style="flex:1.5;">
                    <span class="fw-bold" style="font-size:0.88rem;color:var(--gj-orange);">
                        {{ $order->invoice_number }}
                    </span>
                    <small class="d-block d-md-none text-muted" style="font-size:0.72rem;">
                        {{ $order->created_at->format('d.m.Y H:i') }}
                    </small>
                </div>

                {{-- Date --}}
                <div class="text-center d-none d-md-block" style="flex:1;font-size:0.82rem;color:#666;">
                    {{ $order->created_at->format('d.m.Y') }}
                </div>

                {{-- Total --}}
                <div class="text-center" style="flex:1;">
                    <span class="fw-bold" style="font-size:0.9rem;">{{ number_format($order->total, 2) }} €</span>
                </div>

                {{-- Payment Status --}}
                <div class="text-center" style="flex:1;">
                    @php
                        $paymentColors = [
                            'paid' => ['bg' => '#d4edda', 'text' => '#155724', 'label' => __('E paguar')],
                            'pending' => ['bg' => '#fff3cd', 'text' => '#856404', 'label' => __('Në pritje')],
                            'failed' => ['bg' => '#f8d7da', 'text' => '#721c24', 'label' => __('Dështuar')],
                            'refunded' => ['bg' => '#e2e3e5', 'text' => '#383d41', 'label' => __('Rimbursuar')],
                        ];
                        $ps = $paymentColors[$order->payment_status] ?? $paymentColors['pending'];
                    @endphp
                    <span class="badge rounded-pill" style="background:{{ $ps['bg'] }};color:{{ $ps['text'] }};font-size:0.72rem;padding:4px 10px;">
                        {{ $ps['label'] }}
                    </span>
                </div>

                {{-- Order Status --}}
                <div class="text-center" style="flex:1;">
                    @php
                        $statusColors = [
                            'pending' => ['bg' => '#fff3cd', 'text' => '#856404', 'label' => __('Në pritje')],
                            'processing' => ['bg' => '#cce5ff', 'text' => '#004085', 'label' => __('Në procesim')],
                            'shipped' => ['bg' => '#d1ecf1', 'text' => '#0c5460', 'label' => __('Dërguar')],
                            'delivered' => ['bg' => '#d4edda', 'text' => '#155724', 'label' => __('Dorëzuar')],
                            'cancelled' => ['bg' => '#f8d7da', 'text' => '#721c24', 'label' => __('Anuluar')],
                        ];
                        $os = $statusColors[$order->order_status] ?? $statusColors['pending'];
                    @endphp
                    <span class="badge rounded-pill" style="background:{{ $os['bg'] }};color:{{ $os['text'] }};font-size:0.72rem;padding:4px 10px;">
                        {{ $os['label'] }}
                    </span>
                </div>

                {{-- Actions --}}
                <div class="text-end d-flex gap-1 justify-content-end" style="flex:1;">
                    <a href="{{ route('orders.show', $order) }}"
                       class="btn btn-sm"
                       style="background:#f5f5f5;border:1px solid #eee;border-radius:7px;font-size:0.75rem;padding:4px 10px;"
                       title="{{ __('Shiko') }}">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('orders.invoice', $order) }}"
                       class="btn btn-sm"
                       style="background:#fff3ec;color:var(--gj-orange);border:1px solid #ffdcc5;border-radius:7px;font-size:0.75rem;padding:4px 10px;"
                       title="{{ __('Shkarko PDF') }}">
                        <i class="bi bi-download"></i>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
@endif

@endsection
