@extends('layouts.app')

@section('title', __('Porosia u konfirmua') . ' - gjirafa50')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">

        {{-- Success Card --}}
        <div class="card border-0 shadow-sm text-center" style="border-radius:16px;overflow:hidden;">

            {{-- Success Header --}}
            <div style="background:linear-gradient(135deg,#FF6200,#e05500);padding:40px 30px;">
                <div style="width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.2);display:inline-flex;align-items:center;justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-check-circle-fill" style="font-size:2.5rem;color:#fff;"></i>
                </div>
                <h1 style="color:#fff;font-size:1.6rem;font-weight:800;margin:0;">{{ __('Porosia u konfirmua me sukses!') }}</h1>
                <p style="color:rgba(255,255,255,0.8);font-size:0.9rem;margin:8px 0 0;">
                    {{ __('Faleminderit për blerjen') }}, {{ $order->first_name }}!
                </p>
            </div>

            <div class="card-body p-4">

                {{-- Order Info --}}
                <div class="row g-3 mb-4" style="text-align:left;">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f9f9f9;">
                            <small class="text-muted" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.5px;">{{ __('Nr. Faturës') }}</small>
                            <p class="mb-0 fw-bold" style="font-size:1rem;color:var(--gj-orange);">{{ $order->invoice_number }}</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f9f9f9;">
                            <small class="text-muted" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.5px;">{{ __('Data e Porosisë') }}</small>
                            <p class="mb-0 fw-bold" style="font-size:1rem;">{{ $order->created_at->format('d.m.Y — H:i') }}</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f9f9f9;">
                            <small class="text-muted" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.5px;">{{ __('Statusi i Pagesës') }}</small>
                            <p class="mb-0">
                                <span class="badge rounded-pill" style="background:#d4edda;color:#155724;font-size:0.78rem;padding:5px 12px;">
                                    <i class="bi bi-check-circle me-1"></i>{{ __('E paguar') }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f9f9f9;">
                            <small class="text-muted" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.5px;">{{ __('Totali') }}</small>
                            <p class="mb-0 fw-bold" style="font-size:1.2rem;color:var(--gj-orange);">{{ number_format($order->total, 2) }} €</p>
                        </div>
                    </div>
                </div>

                {{-- Products --}}
                <div class="text-start mb-4">
                    <h6 class="fw-bold mb-3" style="font-size:0.9rem;">
                        <i class="bi bi-box-seam me-1" style="color:var(--gj-orange);"></i> {{ __('Produktet e porositura') }}
                    </h6>
                    @foreach($order->items as $item)
                        <div class="d-flex align-items-center gap-3 py-2" style="border-bottom:1px solid #f0f0f0;">
                            <div class="flex-shrink-0"
                                 style="width:45px;height:45px;background:#fafafa;border:1px solid #eee;border-radius:8px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                                @if($item->product_image)
                                    <img src="{{ asset('storage/' . $item->product_image) }}"
                                         alt="{{ $item->product_name }}"
                                         style="max-width:100%;max-height:100%;object-fit:contain;padding:3px;">
                                @else
                                    <i class="bi bi-image text-muted" style="font-size:0.7rem;"></i>
                                @endif
                            </div>
                            <div style="flex:1;">
                                <span style="font-size:0.85rem;font-weight:600;">{{ $item->product_name }}</span>
                                <small class="text-muted d-block" style="font-size:0.72rem;">× {{ $item->quantity }} — {{ number_format($item->unit_price, 2) }} €/{{ __('copë') }}</small>
                            </div>
                            <span class="fw-bold" style="font-size:0.88rem;">{{ number_format($item->subtotal, 2) }} €</span>
                        </div>
                    @endforeach
                </div>

                {{-- Shipping Address --}}
                <div class="text-start mb-4 p-3 rounded-3" style="background:#fff3ec;border:1px solid #ffdcc5;">
                    <small class="text-muted d-block mb-1" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.5px;">
                        <i class="bi bi-geo-alt me-1"></i>{{ __('Adresa e Dërgesës') }}
                    </small>
                    <p class="mb-0" style="font-size:0.85rem;">
                        {{ $order->first_name }} {{ $order->last_name }}<br>
                        {{ $order->address }}<br>
                        {{ __('Telefoni:') }} {{ $order->phone }}
                    </p>
                </div>

                {{-- Email Notice --}}
                <div class="p-3 rounded-3 mb-4 d-flex align-items-center gap-2"
                     style="background:#e8f5e9;border:1px solid #c8e6c9;">
                    <i class="bi bi-envelope-check" style="color:#2e7d32;font-size:1.2rem;"></i>
                    <span style="font-size:0.82rem;color:#2e7d32;">
                        {{ __('Një email konfirmimi me faturën PDF u dërgua te') }} <strong>{{ $order->email }}</strong>
                    </span>
                </div>

                {{-- Action Buttons --}}
                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
                    <a href="{{ route('orders.invoice', $order) }}"
                       class="btn px-4 py-2"
                       style="background:var(--gj-orange);color:#fff;font-weight:700;border-radius:10px;font-size:0.88rem;">
                        <i class="bi bi-download me-1"></i> {{ __('Shkarko Faturën PDF') }}
                    </a>
                    <a href="{{ route('orders.show', $order) }}"
                       class="btn px-4 py-2"
                       style="background:#f5f5f5;color:#333;font-weight:600;border-radius:10px;font-size:0.88rem;border:1px solid #ddd;">
                        <i class="bi bi-eye me-1"></i> {{ __('Shiko Porosinë') }}
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="btn px-4 py-2"
                       style="background:#f5f5f5;color:#333;font-weight:600;border-radius:10px;font-size:0.88rem;border:1px solid #ddd;">
                        <i class="bi bi-grid me-1"></i> {{ __('Vazhdo Blerjen') }}
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
