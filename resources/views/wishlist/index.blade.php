@extends('layouts.app')

@section('title', __('Të preferuarat') . ' - gjirafa50')

@section('content')

{{-- Header --}}
<div class="gj-section-header mb-4">
    <div class="d-flex align-items-center gap-2">
        <h1 class="gj-section-title">
            <i class="bi bi-heart-fill me-2" style="color:var(--gj-orange);"></i>{{ __('Të preferuarat') }}
        </h1>
        @if($products->count())
            <span class="gj-count-badge">{{ $products->count() }} produkte</span>
        @endif
    </div>

    @if($products->count())
        <form action="{{ route('wishlist.clear') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-light border text-muted"
                    style="font-size:0.82rem;border-radius:7px;"
                    onclick="return confirm('{{ __('Zbraz listën e preferencave?') }}')">
                <i class="bi bi-trash me-1"></i> {{ __('Zbraz listën') }}
            </button>
        </form>
    @endif
</div>

@if($products->isEmpty())
    {{-- Empty State --}}
    <div class="gj-empty">
        <i class="bi bi-heart" style="color:#ddd;"></i>
        <h4>{{ __('Lista e preferencave është bosh') }}</h4>
        <p>{{ __('Nuk ke shtuar asnjë produkt ende.') }} {{ __('Shfleto katalogun dhe shtyp zemrën.') }}</p>
        <a href="{{ route('products.index') }}" class="gj-btn-add" style="padding:10px 24px;">
            <i class="bi bi-grid me-1"></i> {{ __('Shfleto katalogun') }}
        </a>
    </div>
@else
    <div class="row g-3">
        @foreach($products as $product)
            <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6">
                <div class="gj-product-card">

                    {{-- Image --}}
                    <div class="gj-product-img-wrap">
                        @if($product->badge)
                            <span class="gj-badge-pill badge-{{ $product->badge }}">{{ $product->badge }}</span>
                        @endif
                        @if($product->discount_percentage > 0)
                            <span class="gj-discount-chip">-{{ $product->discount_percentage }}%</span>
                        @endif
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}"
                                 alt="{{ $product->translated_name }}" loading="lazy">
                        @else
                            <div class="gj-no-img">
                                <i class="bi bi-image"></i><span>{{ __('Pa foto') }}</span>
                            </div>
                        @endif

                        {{-- Remove from wishlist (floating top-right) --}}
                        <form action="{{ route('wishlist.destroy', $product) }}" method="POST"
                              style="position:absolute;top:6px;right:6px;z-index:10;">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="btn btn-sm"
                                    title="{{ __('Hiq nga të preferuarat') }}"
                                    style="width:30px;height:30px;padding:0;border-radius:50%;background:rgba(255,255,255,0.9);border:none;display:flex;align-items:center;justify-content:center;font-size:0.85rem;color:#c4360c;box-shadow:0 1px 4px rgba(0,0,0,0.12);">
                                <i class="bi bi-heart-fill"></i>
                            </button>
                        </form>
                    </div>

                    {{-- Body --}}
                    <div class="gj-card-body">
                        <p class="gj-product-name" title="{{ $product->translated_name }}">{{ $product->translated_name }}</p>
                        <div class="gj-prices">
                            @if($product->discount_percentage > 0)
                                <span class="gj-price-main">{{ number_format($product->discounted_price, 2) }} €</span>
                                <span class="gj-price-old">{{ number_format($product->regular_price, 2) }} €</span>
                            @else
                                <span class="gj-price-only">{{ number_format($product->regular_price, 2) }} €</span>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="gj-card-actions">
                            {{-- Add to cart --}}
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="gj-btn-primary w-100"
                                        style="padding:7px 0;font-size:0.78rem;border-radius:6px;">
                                    <i class="bi bi-bag-plus me-1"></i>{{ __('Shto në shportë') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Continue Shopping --}}
    <div class="text-center mt-5">
        <a href="{{ route('products.index') }}"
           style="color:var(--gj-orange);font-size:0.88rem;font-weight:600;text-decoration:none;">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Vazhdoni shfletimin') }}
        </a>
    </div>
@endif

@endsection
