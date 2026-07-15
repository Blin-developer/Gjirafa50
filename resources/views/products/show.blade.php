@extends('layouts.app')

@section('title', $product->translated_name . ' - gjirafa50')

@section('content')

{{-- Breadcrumb --}}
<nav style="font-size:0.78rem;color:#999;margin-bottom:20px;">
    <a href="{{ route('products.index') }}" style="color:#999;text-decoration:none;">{{ __('Të gjitha') }}</a>
    @if($product->badge)
        <span class="mx-1">›</span>
        <a href="{{ route('products.index', ['badge' => $product->badge]) }}"
           style="color:#999;text-decoration:none;">{{ $product->badge }}</a>
    @endif
    <span class="mx-1">›</span>
    <span style="color:var(--gj-text);font-weight:600;">{{ Str::limit($product->translated_name, 50) }}</span>
</nav>

{{-- Main Product Card --}}
<div class="card border-0 shadow-sm mb-5" style="border-radius:12px;overflow:hidden;">
    <div class="row g-0">

        {{-- ── Image Panel ─────────────────────────────── --}}
        <div class="col-lg-5 col-md-6">
            <div style="background:#f8f8f8;min-height:380px;display:flex;align-items:center;justify-content:center;padding:32px;position:relative;">

                {{-- Badge pill --}}
                @if($product->badge)
                    <span class="gj-badge-pill badge-{{ $product->badge }}"
                          style="position:absolute;top:16px;left:16px;">{{ $product->badge }}</span>
                @endif

                {{-- Discount chip --}}
                @if($product->discount_percentage > 0)
                    <span class="gj-discount-chip" style="position:absolute;top:16px;right:16px;">
                        -{{ $product->discount_percentage }}%
                    </span>
                @endif

                @if($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}"
                         alt="{{ $product->translated_name }}"
                         style="max-width:100%;max-height:320px;object-fit:contain;">
                @else
                    <div class="gj-no-img" style="width:180px;height:180px;">
                        <i class="bi bi-image" style="font-size:3rem;"></i>
                        <span>{{ __('Pa foto') }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- ── Details Panel ───────────────────────────── --}}
        <div class="col-lg-7 col-md-6">
            <div class="p-4 p-lg-5 h-100 d-flex flex-column">

                {{-- Name --}}
                <h1 style="font-size:1.35rem;font-weight:700;color:var(--gj-text);line-height:1.4;margin-bottom:12px;">
                    {{ $product->translated_name }}
                </h1>

                {{-- Price block --}}
                <div class="mb-4">
                    @if($product->discount_percentage > 0)
                        <div style="font-size:2rem;font-weight:800;color:var(--gj-orange);line-height:1.1;">
                            {{ number_format($product->discounted_price, 2) }} €
                        </div>
                        <div style="margin-top:4px;">
                            <span style="font-size:0.95rem;color:#aaa;text-decoration:line-through;">
                                {{ number_format($product->regular_price, 2) }} €
                            </span>
                            <span style="background:#fff3ec;color:#c4360c;font-size:0.78rem;font-weight:700;padding:2px 8px;border-radius:6px;margin-left:8px;">
                                {{ __('Kurseni') }} {{ number_format($product->regular_price - $product->discounted_price, 2) }} €
                            </span>
                        </div>
                    @else
                        <div style="font-size:2rem;font-weight:800;color:var(--gj-text);line-height:1.1;">
                            {{ number_format($product->regular_price, 2) }} €
                        </div>
                    @endif
                </div>

                {{-- Meta info --}}
                <div class="mb-4" style="font-size:0.83rem;color:#888;border-top:1px solid #f0f0f0;border-bottom:1px solid #f0f0f0;padding:12px 0;">
                    <div class="d-flex gap-4 flex-wrap">
                        <span><i class="bi bi-check-circle-fill text-success me-1"></i> {{ __('Në gjendje') }}</span>
                        <span><i class="bi bi-truck me-1"></i> {{ __('Dërgim falas') }}</span>
                        <span><i class="bi bi-arrow-return-left me-1"></i> {{ __('Kthim 14 ditë') }}</span>
                        <span><i class="bi bi-patch-check me-1"></i> {{ __('Produkt origjinal') }}</span>
                    </div>
                </div>

                @php
                    $variants = $product->variants;
                    $colors   = $variants->whereNotNull('color')->pluck('color')->unique()->values();
                    $caps     = $variants->whereNotNull('capacity')->pluck('capacity')->unique()->values();
                @endphp

                {{-- Variant Selectors --}}
                @if($variants->count())
                    <div class="mb-4" id="variant-selector-wrap">

                        {{-- Color Selector --}}
                        @if($colors->count())
                            <div class="mb-3">
                                <p class="mb-2" style="font-size:0.82rem;font-weight:600;color:var(--gj-text);">
                                    {{ __('Ngjyra') }}: <span id="selected-color-label" style="color:var(--gj-orange);font-weight:700;">{{ __('Zgjidh') }}</span>
                                </p>
                                <div class="d-flex flex-wrap gap-2" id="color-group">
                                    @foreach($colors as $color)
                                        <button type="button"
                                            class="gj-variant-btn"
                                            data-type="color"
                                            data-value="{{ $color }}"
                                            style="padding:6px 16px;border-radius:20px;border:1.5px solid var(--gj-border);background:var(--gj-card-bg);color:var(--gj-text);font-size:0.8rem;font-weight:600;cursor:pointer;transition:all 0.2s;">
                                            {{ $color }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Capacity Selector --}}
                        @if($caps->count())
                            <div class="mb-3">
                                <p class="mb-2" style="font-size:0.82rem;font-weight:600;color:var(--gj-text);">
                                    {{ __('Kapaciteti') }}: <span id="selected-cap-label" style="color:var(--gj-orange);font-weight:700;">{{ __('Zgjidh') }}</span>
                                </p>
                                <div class="d-flex flex-wrap gap-2" id="capacity-group">
                                    @foreach($caps as $cap)
                                        <button type="button"
                                            class="gj-variant-btn"
                                            data-type="capacity"
                                            data-value="{{ $cap }}"
                                            style="padding:6px 16px;border-radius:20px;border:1.5px solid var(--gj-border);background:var(--gj-card-bg);color:var(--gj-text);font-size:0.8rem;font-weight:600;cursor:pointer;transition:all 0.2s;">
                                            {{ $cap }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Variant data (JSON) for JS --}}
                        @php
                            $mappedVariants = $variants->map(function ($v) {
                                return [
                                    'id'               => $v->id,
                                    'color'            => $v->color,
                                    'capacity'         => $v->capacity,
                                    'additional_price' => $v->additional_price,
                                    'stock'            => $v->stock,
                                ];
                            });
                        @endphp
                        <script id="variants-data" type="application/json">
                            @json($mappedVariants)
                        </script>

                    </div>
                @endif

                {{-- Quantity + Add to Cart --}}
                <div class="mb-3 d-flex align-items-center gap-2" style="flex-wrap:wrap;">
                    {{-- Qty stepper --}}
                    <div class="d-flex align-items-center border rounded"
                         style="overflow:hidden;width:110px;height:42px;">
                        <button type="button" id="qty-minus"
                                style="width:36px;height:100%;border:none;background:#f5f5f5;font-size:1.1rem;cursor:pointer;color:var(--gj-text);">−</button>
                        <input type="number" id="qty-input" value="1" min="1" max="99"
                               style="width:38px;height:100%;border:none;text-align:center;font-weight:700;font-size:0.9rem;outline:none;">
                        <button type="button" id="qty-plus"
                                style="width:36px;height:100%;border:none;background:#f5f5f5;font-size:1.1rem;cursor:pointer;color:var(--gj-text);">+</button>
                    </div>

                    {{-- Add to Cart form --}}
                    <form action="{{ route('cart.add', $product) }}" method="POST" id="add-to-cart-form" style="flex:1;min-width:160px;">
                        @csrf
                        <input type="hidden" name="qty" id="qty-hidden" value="1">
                        <input type="hidden" name="variant_id" id="variant-hidden" value="">
                        <button type="submit" class="gj-btn-primary w-100"
                                style="height:42px;font-size:0.88rem;border-radius:8px;">
                            <i class="bi bi-bag-plus me-2"></i>{{ __('Shto në shportë') }}
                        </button>
                    </form>

                    {{-- Wishlist toggle --}}
                    <form action="{{ route('wishlist.toggle', $product) }}" method="POST">
                        @csrf
                        <button type="submit"
                                style="width:42px;height:42px;border-radius:8px;background:#fff;border:1.5px solid #e8e8e8;display:flex;align-items:center;justify-content:center;font-size:1.2rem;cursor:pointer;transition:all 0.2s;color:{{ in_array($product->id, session('wishlist', [])) ? 'var(--gj-orange)' : '#aaa' }};"
                                title="{{ __('Shto/Hiq nga të preferuarat') }}">
                            <i class="bi bi-heart{{ in_array($product->id, session('wishlist', [])) ? '-fill' : '' }}"></i>
                        </button>
                    </form>
                </div>

                {{-- Admin Actions --}}
                @if(Auth::check() && Auth::user()->isAdmin())
                    <div class="d-flex gap-2 mt-auto pt-3 border-top">
                        <a href="{{ route('products.edit', $product) }}"
                           class="btn btn-sm btn-outline-secondary"
                           style="border-radius:7px;font-size:0.8rem;">
                            <i class="bi bi-pencil me-1"></i> {{ __('Edito produktin') }}
                        </a>
                        <button
                            class="btn btn-sm btn-outline-danger gj-act-delete"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteModal"
                            data-action="{{ route('products.destroy', $product) }}"
                            data-name="{{ $product->translated_name }}"
                            style="border-radius:7px;font-size:0.8rem;">
                            <i class="bi bi-trash me-1"></i> {{ __('Fshij') }}
                        </button>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- ── Related Products ─────────────────────────── --}}
@if($related->count())
    <div class="mb-5">
        <div class="gj-section-header mb-3">
            <h2 class="gj-section-title" style="font-size:1.1rem;">
                <i class="bi bi-grid me-2" style="color:var(--gj-orange);"></i>{{ __('Produkte të ngjashme') }}
            </h2>
        </div>
        <div class="row g-3">
            @foreach($related as $rel)
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-6">
                    <a href="{{ route('products.show', $rel) }}" class="text-decoration-none">
                        <div class="gj-product-card" style="transition:transform 0.2s;"
                             onmouseover="this.style.transform='translateY(-3px)'"
                             onmouseout="this.style.transform='translateY(0)'">

                            <div class="gj-product-img-wrap">
                                @if($rel->badge)
                                    <span class="gj-badge-pill badge-{{ $rel->badge }}">{{ $rel->badge }}</span>
                                @endif
                                @if($rel->discount_percentage > 0)
                                    <span class="gj-discount-chip">-{{ $rel->discount_percentage }}%</span>
                                @endif
                                @if($rel->image_path)
                                    <img src="{{ asset('storage/' . $rel->image_path) }}"
                                         alt="{{ $rel->name }}" loading="lazy">
                                @else
                                    <div class="gj-no-img">
                                        <i class="bi bi-image"></i><span>{{ __('Pa foto') }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="gj-card-body">
                                <p class="gj-product-name" title="{{ $rel->name }}">{{ $rel->name }}</p>
                                <div class="gj-prices">
                                    @if($rel->discount_percentage > 0)
                                        <span class="gj-price-main">{{ number_format($rel->discounted_price, 2) }} €</span>
                                        <span class="gj-price-old">{{ number_format($rel->regular_price, 2) }} €</span>
                                    @else
                                        <span class="gj-price-only">{{ number_format($rel->regular_price, 2) }} €</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- Delete Modal (admin only) --}}
@if(Auth::check() && Auth::user()->isAdmin())
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:380px;">
            <div class="modal-content border-0 shadow" style="border-radius:12px;overflow:hidden;">
                <div style="height:4px;background:#dc3545;"></div>
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size:2.5rem;"></i>
                    <h5 class="fw-bold mt-3 mb-1">{{ __('Konfirmo fshirjen') }}</h5>
                    <p class="text-muted mb-4" style="font-size:0.85rem;">
                        {{ __('A jeni i sigurt se doni të fshini') }}<br>
                        <strong id="deleteProductName"></strong>?
                    </p>
                    <form id="deleteForm" method="POST">
                        @csrf @method('DELETE')
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-light fw-semibold px-4"
                                    data-bs-dismiss="modal" style="border-radius:8px;">{{ __('Anulo') }}</button>
                            <button type="submit" class="btn btn-danger fw-bold px-4"
                                    style="border-radius:8px;">{{ __('Po, fshij!') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- Qty stepper + Variant selection JS --}}
<script>
    // ── Qty Stepper ──────────────────────────────────────────
    const minus = document.getElementById('qty-minus');
    const plus  = document.getElementById('qty-plus');
    const inp   = document.getElementById('qty-input');
    const hid   = document.getElementById('qty-hidden');

    function sync() { hid.value = inp.value; }
    minus?.addEventListener('click', () => { if (inp.value > 1) { inp.value--; sync(); } });
    plus?.addEventListener('click',  () => { if (inp.value < 99) { inp.value++; sync(); } });
    inp?.addEventListener('input', sync);

    // ── Variant Selection ────────────────────────────────────
    const variantsRaw = document.getElementById('variants-data');
    if (variantsRaw) {
        const variants = JSON.parse(variantsRaw.textContent);
        const basePrice = {{ $product->discounted_price }};
        const hasDiscount = {{ $product->discount_percentage > 0 ? 'true' : 'false' }};
        const regularPrice = {{ $product->regular_price }};

        let selectedColor    = null;
        let selectedCapacity = null;

        function findMatchingVariant() {
            return variants.find(v => {
                const colorMatch = !v.color || v.color === selectedColor;
                const capMatch   = !v.capacity || v.capacity === selectedCapacity;
                return colorMatch && capMatch;
            });
        }

        function updatePriceDisplay(additionalPrice) {
            const newPrice = basePrice + additionalPrice;
            const priceEl = document.querySelector('[style*="2rem"][style*="font-weight:800"]');
            if (priceEl) {
                if (hasDiscount || additionalPrice > 0) {
                    priceEl.style.color = 'var(--gj-orange)';
                }
                priceEl.textContent = newPrice.toFixed(2) + ' €';
            }
        }

        function onVariantChange() {
            const match = findMatchingVariant();
            const variantInput = document.getElementById('variant-hidden');
            if (match) {
                if (variantInput) variantInput.value = match.id;
                updatePriceDisplay(parseFloat(match.additional_price) || 0);
            } else {
                if (variantInput) variantInput.value = '';
                updatePriceDisplay(0);
            }
        }

        document.querySelectorAll('.gj-variant-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const type  = this.dataset.type;
                const value = this.dataset.value;

                // Deselect others in the same group and select this one
                document.querySelectorAll(`.gj-variant-btn[data-type="${type}"]`).forEach(b => {
                    b.style.background    = 'var(--gj-card-bg)';
                    b.style.color         = 'var(--gj-text)';
                    b.style.borderColor   = 'var(--gj-border)';
                });
                this.style.background  = 'var(--gj-orange)';
                this.style.color       = '#fff';
                this.style.borderColor = 'var(--gj-orange)';

                if (type === 'color') {
                    selectedColor = value;
                    const lbl = document.getElementById('selected-color-label');
                    if (lbl) lbl.textContent = value;
                } else if (type === 'capacity') {
                    selectedCapacity = value;
                    const lbl = document.getElementById('selected-cap-label');
                    if (lbl) lbl.textContent = value;
                }

                onVariantChange();
            });
        });

        // Form submission validation
        const form = document.getElementById('add-to-cart-form');
        const colorGroup = document.getElementById('color-group');
        const capacityGroup = document.getElementById('capacity-group');

        form?.addEventListener('submit', function(e) {
            if (colorGroup && !selectedColor) {
                e.preventDefault();
                alert({{ Js::from(__('Ju lutem zgjidhni ngjyrën.')) }});
                return;
            }
            if (capacityGroup && !selectedCapacity) {
                e.preventDefault();
                alert({{ Js::from(__('Ju lutem zgjidhni kapacitetin.')) }});
                return;
            }
        });
    }

    // ── Delete modal ─────────────────────────────────────────
    document.querySelectorAll('.gj-act-delete').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('deleteForm').action = btn.dataset.action;
            document.getElementById('deleteProductName').textContent = btn.dataset.name;
        });
    });
</script>

@endsection
