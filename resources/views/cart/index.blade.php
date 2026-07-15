@extends('layouts.app')

@section('title', __('Shporta') . ' - gjirafa50')

@section('content')

{{-- Header --}}
<div class="gj-section-header mb-4">
    <div class="d-flex align-items-center gap-2">
        <h1 class="gj-section-title">
            <i class="bi bi-bag-fill me-2" style="color:var(--gj-orange);"></i>{{ __('Shporta ime') }}
        </h1>
        @if(count($items))
            <span class="gj-count-badge">{{ array_sum(array_column($items, 'qty')) }} {{ __('artikuj') }}</span>
        @endif
    </div>
    @if(count($items))
        <form action="{{ route('cart.clear') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-light border text-muted"
                    style="font-size:0.82rem;border-radius:7px;"
                    onclick="return confirm('{{ __('Zbraz shportën?') }}')">
                <i class="bi bi-trash me-1"></i> {{ __('Zbraz shportën') }}
            </button>
        </form>
    @endif
</div>

@if(empty($items))
    {{-- Empty State --}}
    <div class="gj-empty">
        <i class="bi bi-bag-x" style="color:#ddd;"></i>
        <h4>{{ __('Shporta është bosh') }}</h4>
        <p>{{ __('Nuk ke shtuar asnjë produkt akoma. Shfleto katalogun dhe gjej produktet që të pëlqejnë.') }}</p>
        <a href="{{ route('products.index') }}" class="gj-btn-add" style="padding:10px 24px;">
            <i class="bi bi-grid me-1"></i> {{ __('Shfleto katalogun') }}
        </a>
    </div>

@else
    <div class="row g-4">

        {{-- ── Cart Items ─────────────────────────────── --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius:10px;overflow:hidden;">

                {{-- Table Header --}}
                <div class="d-none d-md-flex align-items-center px-4 py-2"
                     style="background:#f8f8f8;border-bottom:1px solid #eee;font-size:0.75rem;font-weight:700;text-transform:uppercase;color:#999;letter-spacing:0.4px;">
                    <div style="flex:2;">{{ __('Produkti') }}</div>
                    <div class="text-center" style="flex:1;">{{ __('Çmimi') }}</div>
                    <div class="text-center" style="flex:1;">{{ __('Sasia') }}</div>
                    <div class="text-end" style="flex:1;">{{ __('Nëntotali') }}</div>
                    <div style="width:40px;"></div>
                </div>

                {{-- Items --}}
                @foreach($items as $item)
                    @php $product = $item['product']; @endphp
                    <div class="d-flex align-items-center gap-3 px-4 py-3"
                         style="border-bottom:1px solid #f0f0f0;">

                        {{-- Image --}}
                        <div class="flex-shrink-0" style="width:70px;height:70px;background:#fafafa;border:1px solid #eee;border-radius:8px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                            @if($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}"
                                     alt="{{ $product->translated_name }}"
                                     style="max-width:100%;max-height:100%;object-fit:contain;padding:4px;">
                            @else
                                <i class="bi bi-image text-muted"></i>
                            @endif
                        </div>

                        {{-- Name + Badge --}}
                        <div style="flex:2;min-width:0;">
                            @if($product->badge)
                                <span class="gj-badge-pill badge-{{ $product->badge }} mb-1"
                                      style="position:static;display:inline-block;">{{ $product->badge }}</span>
                            @endif
                            <p class="mb-0 fw-semibold" style="font-size:0.85rem;line-height:1.3;
                               white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"
                               title="{{ $product->translated_name }}">
                                {{ $product->translated_name }}
                            </p>
                            @if($item['variant'])
                                <small class="text-muted" style="font-size:0.73rem;">
                                    @if($item['variant']->color) 🎨 {{ $item['variant']->color }} @endif
                                    @if($item['variant']->capacity) 💾 {{ $item['variant']->capacity }} @endif
                                </small>
                            @elseif($product->discount_percentage > 0)
                                <small class="text-muted" style="font-size:0.75rem;">
                                    {{ __('Zbritje') }} {{ $product->discount_percentage }}%
                                </small>
                            @endif
                        </div>

                        {{-- Unit price --}}
                        <div class="text-center d-none d-md-block" style="flex:1;">
                            <span style="font-size:0.88rem;font-weight:700;color:var(--gj-orange);">
                                {{ number_format($item['price'], 2) }} €
                            </span>
                        </div>

                        {{-- Qty update form --}}
                        <div class="text-center" style="flex:1;">
                            <form action="{{ route('cart.update', $product) }}" method="POST"
                                  class="d-flex align-items-center justify-content-center gap-1">
                                @csrf @method('PATCH')
                                <input type="hidden" name="variant_id" value="{{ $item['variant']?->id ?? '0' }}">
                                <button type="button"
                                        onclick="let i=this.nextElementSibling;while(i.name!='qty')i=i.nextElementSibling;if(i.value>1){i.value--;this.closest('form').submit();}"
                                        style="width:28px;height:28px;border:1px solid #ddd;background:#fff;border-radius:6px;font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;">−</button>
                                <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="99"
                                       onchange="this.closest('form').submit()"
                                       style="width:40px;text-align:center;border:1px solid #ddd;border-radius:6px;padding:3px;font-size:0.85rem;font-weight:700;">
                                <button type="button"
                                        onclick="let i=this.previousElementSibling;if(i.value<99){i.value++;this.closest('form').submit();}"
                                        style="width:28px;height:28px;border:1px solid #ddd;background:#fff;border-radius:6px;font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;">+</button>
                            </form>
                        </div>

                        {{-- Subtotal --}}
                        <div class="text-end d-none d-md-block" style="flex:1;">
                            <span style="font-size:0.92rem;font-weight:800;color:var(--gj-text);">
                                {{ number_format($item['subtotal'], 2) }} €
                            </span>
                        </div>

                        {{-- Remove --}}
                        <div style="width:40px;text-align:right;">
                            <form action="{{ route('cart.destroy', $product) }}" method="POST">
                                @csrf @method('DELETE')
                                <input type="hidden" name="variant_id" value="{{ $item['variant']?->id ?? '0' }}">
                                <button type="submit"
                                        title="{{ __('Hiq nga shporta') }}"
                                        style="width:30px;height:30px;border:none;background:transparent;color:#bbb;cursor:pointer;border-radius:50%;transition:all 0.2s;display:flex;align-items:center;justify-content:center;"
                                        onmouseover="this.style.background='#fee2e2';this.style.color='#c4360c';"
                                        onmouseout="this.style.background='transparent';this.style.color='#bbb';">
                                    <i class="bi bi-x-lg" style="font-size:0.85rem;"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Continue shopping --}}
            <div class="mt-3">
                <a href="{{ route('products.index') }}"
                   style="color:var(--gj-orange);font-size:0.85rem;font-weight:600;text-decoration:none;">
                    <i class="bi bi-arrow-left me-1"></i> {{ __('Vazhdoni shfletimin') }}
                </a>
            </div>
        </div>

        {{-- ── Order Summary ───────────────────────────── --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius:10px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4" style="font-size:1rem;">{{ __('Përmbledhja e porosisë') }}</h5>

                    <div class="d-flex justify-content-between mb-2" style="font-size:0.85rem;">
                        <span class="text-muted">{{ __('Nëntotali') }} ({{ array_sum(array_column($items, 'qty')) }} {{ __('artikuj') }})</span>
                        <span class="fw-semibold">{{ number_format($total, 2) }} €</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.85rem;">
                        <span class="text-muted">{{ __('Transporti') }}</span>
                        <span class="text-success fw-semibold">{{ __('Falas') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.85rem;">
                        <span class="text-muted">{{ __('TVSH (18%)') }}</span>
                        <span class="fw-semibold">{{ number_format($total * 0.18, 2) }} €</span>
                    </div>

                    <hr style="border-color:#eee;">

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold" style="font-size:1rem;">{{ __('Totali') }}</span>
                        <span class="fw-bold" style="font-size:1.2rem;color:var(--gj-orange);">
                            {{ number_format($total * 1.18, 2) }} €
                        </span>
                    </div>

                    <a href="{{ route('checkout') }}" class="gj-btn-primary w-100 py-3 text-center d-block text-decoration-none" style="font-size:0.9rem;letter-spacing:0.3px;">
                        <i class="bi bi-credit-card me-2"></i>{{ __('Vazhdo me pagesën') }}
                    </a>

                    <div class="mt-3 text-center" style="font-size:0.75rem;color:#999;">
                        <i class="bi bi-shield-check me-1 text-success"></i>
                        {{ __('Pagesë e sigurt & e mbrojtur') }}
                    </div>

                    {{-- Trust badges --}}
                    <div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">
                        <span style="font-size:0.7rem;color:#bbb;display:flex;align-items:center;gap:3px;">
                            <i class="bi bi-truck"></i> {{ __('Dërgim falas') }}
                        </span>
                        <span style="font-size:0.7rem;color:#bbb;display:flex;align-items:center;gap:3px;">
                            <i class="bi bi-arrow-return-left"></i> {{ __('Kthim 14 ditë') }}
                        </span>
                        <span style="font-size:0.7rem;color:#bbb;display:flex;align-items:center;gap:3px;">
                            <i class="bi bi-patch-check"></i> {{ __('Produkt origjinal') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Wishlist shortcut --}}
            <div class="mt-3 p-3 rounded d-flex align-items-center gap-2"
                 style="background:#fff;border:1px solid #eee;border-radius:10px;font-size:0.82rem;">
                <i class="bi bi-heart-fill" style="color:var(--gj-orange);"></i>
                <span class="text-muted">{{ __('Shiko edhe') }}</span>
                <a href="{{ route('wishlist.index') }}"
                   style="color:var(--gj-orange);font-weight:700;text-decoration:none;">
                    {{ __('listën e preferencave') }} →
                </a>
            </div>
        </div>

    </div>
@endif

@endsection
