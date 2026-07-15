@extends('layouts.app')

@section('title', __('Menaxhimi i Porosive') . ' - Admin - gjirafa50')

@section('content')

{{-- Header --}}
<div class="gj-section-header mb-4">
    <div class="d-flex align-items-center gap-2">
        <h1 class="gj-section-title">
            <i class="bi bi-clipboard2-data-fill me-2" style="color:var(--gj-orange);"></i>{{ __('Menaxhimi i Porosive') }}
        </h1>
        @if($orders->total() > 0)
            <span class="gj-count-badge">{{ $orders->total() }} {{ __('porosi') }}</span>
        @endif
    </div>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-3">
        <form id="filter-form" action="{{ route('admin.orders.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-end">
            {{-- Search --}}
            <div style="flex:2;min-width:200px;">
                <label class="form-label mb-1" style="font-size:0.72rem;font-weight:600;color:#999;text-transform:uppercase;">{{ __('Kërko') }}</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text" style="background:#f9f9f9;border-color:#ddd;">
                        <i class="bi bi-search" style="color:#aaa;"></i>
                    </span>
                    <input type="text" name="search" class="form-control" placeholder="{{ __('Nr. faturës, emri, email...') }}"
                           value="{{ request('search') }}" style="border-color:#ddd;font-size:0.82rem;">
                </div>
            </div>

            {{-- Order Status --}}
            <div style="min-width:150px;">
                <label class="form-label mb-1" style="font-size:0.72rem;font-weight:600;color:#999;text-transform:uppercase;">{{ __('Statusi') }}</label>
                <select name="status" class="form-select form-select-sm" style="border-color:#ddd;font-size:0.82rem;">
                    <option value="">{{ __('Të gjitha') }}</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('Në pritje') }}</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>{{ __('Në procesim') }}</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>{{ __('Dërguar') }}</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>{{ __('Dorëzuar') }}</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('Anuluar') }}</option>
                </select>
            </div>

            {{-- Payment Status --}}
            <div style="min-width:150px;">
                <label class="form-label mb-1" style="font-size:0.72rem;font-weight:600;color:#999;text-transform:uppercase;">{{ __('Pagesa') }}</label>
                <select name="payment" class="form-select form-select-sm" style="border-color:#ddd;font-size:0.82rem;">
                    <option value="">{{ __('Të gjitha') }}</option>
                    <option value="paid" {{ request('payment') == 'paid' ? 'selected' : '' }}>{{ __('E paguar') }}</option>
                    <option value="pending" {{ request('payment') == 'pending' ? 'selected' : '' }}>{{ __('Në pritje') }}</option>
                    <option value="failed" {{ request('payment') == 'failed' ? 'selected' : '' }}>{{ __('Dështuar') }}</option>
                    <option value="refunded" {{ request('payment') == 'refunded' ? 'selected' : '' }}>{{ __('Rimbursuar') }}</option>
                </select>
            </div>

            {{-- Buttons --}}
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-sm px-3"
                        style="background:var(--gj-orange);color:#fff;font-weight:600;border-radius:7px;font-size:0.82rem;">
                    <i class="bi bi-funnel me-1"></i>Filtro
                </button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm px-3"
                   style="background:#f5f5f5;color:#666;border:1px solid #ddd;border-radius:7px;font-size:0.82rem;">
                    <i class="bi bi-x-circle me-1"></i>Pastro
                </a>
            </div>
        </form>
    </div>
</div>

<div id="table-container">
@if($orders->isEmpty())
    <div class="gj-empty">
        <i class="bi bi-clipboard2-x" style="color:#ddd;"></i>
        <h4>{{ __('Nuk u gjetën porosi') }}</h4>
        <p>{{ __('Nuk ka porosi që përputhen me filtrat tuaj.') }}</p>
    </div>
@else
    {{-- Orders Table --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px;overflow:hidden;">

        {{-- Table Header --}}
        <div class="d-none d-lg-flex align-items-center px-4 py-2"
             style="background:#f8f8f8;border-bottom:1px solid #eee;font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#999;letter-spacing:0.4px;">
            <div style="flex:1.3;">{{ __('Nr. Faturës') }}</div>
            <div style="flex:1.5;">{{ __('Klienti') }}</div>
            <div class="text-center" style="flex:0.8;">{{ __('Data') }}</div>
            <div class="text-center" style="flex:0.8;">{{ __('Totali') }}</div>
            <div class="text-center" style="flex:0.8;">{{ __('Pagesa') }}</div>
            <div class="text-center" style="flex:0.8;">{{ __('Statusi') }}</div>
            <div class="text-end" style="flex:1;">{{ __('Veprime') }}</div>
        </div>

        @foreach($orders as $order)
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 px-4 py-3"
                 style="border-bottom:1px solid #f0f0f0;">

                {{-- Invoice Number --}}
                <div style="flex:1.3;">
                    <a href="{{ route('admin.orders.show', $order) }}"
                       style="font-size:0.85rem;font-weight:700;color:var(--gj-orange);text-decoration:none;">
                        {{ $order->invoice_number }}
                    </a>
                </div>

                {{-- Customer --}}
                <div style="flex:1.5;">
                    <span class="fw-semibold" style="font-size:0.82rem;">{{ $order->first_name }} {{ $order->last_name }}</span>
                    <small class="d-block text-muted" style="font-size:0.72rem;">{{ $order->email }}</small>
                </div>

                {{-- Date --}}
                <div class="text-center d-none d-lg-block" style="flex:0.8;font-size:0.78rem;color:#666;">
                    {{ $order->created_at->format('d.m.Y') }}
                    <small class="d-block" style="font-size:0.68rem;color:#aaa;">{{ $order->created_at->format('H:i') }}</small>
                </div>

                {{-- Total --}}
                <div class="text-center" style="flex:0.8;">
                    <span class="fw-bold" style="font-size:0.88rem;">{{ number_format($order->total, 2) }} €</span>
                </div>

                {{-- Payment Status --}}
                <div class="text-center" style="flex:0.8;">
                    @php
                        $paymentColors = [
                            'paid' => ['bg' => '#d4edda', 'text' => '#155724', 'label' => __('E paguar')],
                            'pending' => ['bg' => '#fff3cd', 'text' => '#856404', 'label' => __('Në pritje')],
                            'failed' => ['bg' => '#f8d7da', 'text' => '#721c24', 'label' => __('Dështuar')],
                            'refunded' => ['bg' => '#e2e3e5', 'text' => '#383d41', 'label' => __('Rimbursuar')],
                        ];
                        $ps = $paymentColors[$order->payment_status] ?? $paymentColors['pending'];
                    @endphp
                    <span class="badge rounded-pill" style="background:{{ $ps['bg'] }};color:{{ $ps['text'] }};font-size:0.68rem;padding:3px 8px;">
                        {{ $ps['label'] }}
                    </span>
                </div>

                {{-- Order Status --}}
                <div class="text-center" style="flex:0.8;">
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
                    <span class="badge rounded-pill" style="background:{{ $os['bg'] }};color:{{ $os['text'] }};font-size:0.68rem;padding:3px 8px;">
                        {{ $os['label'] }}
                    </span>
                </div>

                {{-- Actions --}}
                <div class="text-end d-flex gap-1 justify-content-end" style="flex:1;">
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="btn btn-sm"
                       style="background:#f5f5f5;border:1px solid #eee;border-radius:7px;font-size:0.7rem;padding:3px 8px;"
                       title="{{ __('Shiko detajet') }}">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.orders.invoice', $order) }}"
                       class="btn btn-sm"
                       style="background:#fff3ec;color:var(--gj-orange);border:1px solid #ffdcc5;border-radius:7px;font-size:0.7rem;padding:3px 8px;"
                       title="{{ __('Shkarko PDF') }}">
                        <i class="bi bi-download"></i>
                    </a>
                    <form action="{{ route('admin.orders.resendEmail', $order) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit"
                                class="btn btn-sm"
                                style="background:#e8f5e9;color:#2e7d32;border:1px solid #c8e6c9;border-radius:7px;font-size:0.7rem;padding:3px 8px;"
                                title="{{ __('Ridërgo email') }}"
                                onclick="return confirm('{{ __('Dëshironi ta ridërgoni email-in konfirmues?') }}')">
                            <i class="bi bi-envelope"></i>
                        </button>
                    </form>
                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn btn-sm"
                                style="background:#ffebee;color:#c62828;border:1px solid #ffcdd2;border-radius:7px;font-size:0.7rem;padding:3px 8px;"
                                title="{{ __('Fshi porosinë') }}"
                                onclick="return confirm('{{ __('A jeni të sigurt që dëshironi ta fshini këtë porosi?') }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
@endif
</div>

@endsection
