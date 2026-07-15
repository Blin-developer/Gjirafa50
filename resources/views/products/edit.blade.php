@extends('layouts.app')

@section('title', __('Edito produktin') . ' - gjirafa50')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb" style="font-size:0.83rem;">
        <li class="breadcrumb-item">
            <a href="{{ route('products.index') }}" style="color:var(--gj-orange);text-decoration:none;">{{ __('Katalogu') }}</a>
        </li>
        <li class="breadcrumb-item active text-muted">{{ __('Edito produktin') }}</li>
    </ol>
</nav>

<div class="row g-4">

    {{-- ── Form Column ─────────────────────────────── --}}
    <div class="col-lg-8 col-md-7">
        <div class="card border-0 shadow-sm" style="border-radius:10px;">
            <div class="card-body p-4">
                <h2 class="fw-bold mb-1" style="font-size:1.2rem;">{{ __('Edito Produktin') }}</h2>
                <p class="text-muted mb-4" style="font-size:0.84rem;">
                    {{ __('Ndrysho të dhënat e produktit. Fushat me') }} <span class="text-danger">*</span> {{ __('janë të detyrueshme.') }}
                </p>

                <form
                    action="{{ route('products.update', $product) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="needs-validation needs-spinner"
                    novalidate
                >
                    @csrf
                    @method('PUT')

                    {{-- Product Name (AL) --}}
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold" style="font-size:0.85rem;">
                            {{ __('Emri i Produktit (AL)') }} <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="{{ __('p.sh. iPhone 15 Pro Max 256GB') }}"
                            value="{{ old('name', $product->name) }}"
                            required
                            style="font-size:0.88rem;"
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Product Name (EN) --}}
                    <div class="mb-3">
                        <label for="name_en" class="form-label fw-semibold" style="font-size:0.85rem;">
                            {{ __('Emri i Produktit (EN)') }}
                        </label>
                        <input
                            type="text"
                            name="name_en"
                            id="name_en"
                            class="form-control @error('name_en') is-invalid @enderror"
                            placeholder="{{ __('e.g. iPhone 15 Pro Max 256GB') }}"
                            value="{{ old('name_en', $product->name_en) }}"
                            style="font-size:0.88rem;"
                        >
                        @error('name_en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        {{-- Regular Price --}}
                        <div class="col-md-6">
                            <label for="regular_price" class="form-label fw-semibold" style="font-size:0.85rem;">
                                {{ __('Çmimi Rregullt (€)') }} <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="font-size:0.85rem;">€</span>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="regular_price"
                                    id="regular_price"
                                    class="form-control @error('regular_price') is-invalid @enderror"
                                    placeholder="0.00"
                                    value="{{ old('regular_price', $product->regular_price) }}"
                                    required
                                    style="font-size:0.88rem;"
                                >
                            </div>
                            @error('regular_price')
                                <div class="text-danger mt-1" style="font-size:0.78rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Discount --}}
                        <div class="col-md-6">
                            <label for="discount_percentage" class="form-label fw-semibold" style="font-size:0.85rem;">
                                {{ __('Zbritja (%)') }} <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input
                                    type="number"
                                    step="1"
                                    min="0"
                                    max="100"
                                    name="discount_percentage"
                                    id="discount_percentage"
                                    class="form-control @error('discount_percentage') is-invalid @enderror"
                                    placeholder="0"
                                    value="{{ old('discount_percentage', $product->discount_percentage) }}"
                                    required
                                    style="font-size:0.88rem;"
                                >
                                <span class="input-group-text" style="font-size:0.85rem;">%</span>
                            </div>
                            <div class="form-text" style="font-size:0.75rem;">{{ __('Vendos 0 nëse nuk ka zbritje.') }}</div>
                            @error('discount_percentage')
                                <div class="text-danger mt-1" style="font-size:0.78rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        {{-- Badge --}}
                        <div class="col-md-6">
                            <label for="badge" class="form-label fw-semibold" style="font-size:0.85rem;">
                                {{ __('Etiketa (Badge)') }}
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="font-size:0.85rem;">
                                    <i class="bi bi-tag-fill text-muted"></i>
                                </span>
                                <select name="badge" id="badge"
                                    class="form-select @error('badge') is-invalid @enderror"
                                    style="font-size:0.88rem;">
                                    <option value="">{{ __('Pa etiketë (Opsionale)') }}</option>
                                    @foreach($badges as $badgeOption)
                                        <option
                                            value="{{ $badgeOption }}"
                                            {{ old('badge', $product->badge) == $badgeOption ? 'selected' : '' }}
                                        >{{ $badgeOption }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('badge')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6">
                            <label for="image" class="form-label fw-semibold" style="font-size:0.85rem;">
                                {{ __('Foto e Re (Opsionale)') }}
                            </label>
                            <input
                                type="file"
                                name="image"
                                id="image"
                                accept="image/jpg,image/jpeg,image/png,image/webp"
                                class="form-control @error('image') is-invalid @enderror"
                                style="font-size:0.85rem;"
                            >
                            <div class="form-text" style="font-size:0.75rem;">
                                {{ __('Lëre bosh për të mbajtur foton aktuale. JPG, JPEG, PNG, WEBP. Maks 2MB.') }}
                            </div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Calculated price preview strip --}}
                    <div class="rounded p-3 mb-4 d-flex align-items-center gap-3"
                         style="background:#fff3ec; border:1px dashed #ff6200;">
                        <i class="bi bi-calculator text-warning fs-4"></i>
                        <div>
                            <div style="font-size:0.75rem;color:#888;font-weight:600;text-transform:uppercase;">
                                {{ __('Çmimi me zbritje (llogaritet automatikisht)') }}
                            </div>
                            <div class="fw-bold" style="font-size:1.1rem;color:#FF6200;" id="calcDisplay">
                                € {{ number_format($product->discounted_price, 2) }}
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-2 border-top">
                        <button type="submit" class="gj-btn-primary">
                            <i class="bi bi-save me-1"></i>{{ __('Ruaj Ndryshimet') }}
                        </button>
                        <a href="{{ route('products.index') }}"
                           class="btn btn-light border px-4"
                           style="font-size:0.88rem;font-weight:600;border-radius:7px;">
                            {{ __('Anulo') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Live Preview Column ──────────────────────── --}}
    <div class="col-lg-4 col-md-5">
        <div class="sticky-top" style="top:80px;">
            <p class="fw-bold mb-2"
               style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.5px;color:#999;">
                {{ __('Pamja live e kartës') }}
            </p>

            <div class="gj-product-card" id="cardPreview" style="max-width:240px;">

                {{-- Image area --}}
                <div class="gj-product-img-wrap">
                    {{-- Badge overlay --}}
                    <span id="previewBadge"
                          class="gj-badge-pill {{ $product->badge ? 'badge-'.$product->badge : 'd-none' }}"
                          style="position:absolute;top:10px;left:10px;z-index:2;">
                        {{ $product->badge }}
                    </span>

                    {{-- Discount chip --}}
                    <span id="previewDiscountChip"
                          class="gj-discount-chip {{ $product->discount_percentage > 0 ? '' : 'd-none' }}">
                        -{{ $product->discount_percentage }}%
                    </span>

                    {{-- Product image --}}
                    @if($product->image_path)
                        <img
                            id="imagePreview"
                            src="{{ asset('storage/' . $product->image_path) }}"
                            alt="Preview"
                            style="max-width:100%;max-height:100%;object-fit:contain;padding:12px;"
                        >
                        <div id="imagePlaceholder" class="gj-no-img d-none">
                            <i class="bi bi-image"></i>
                            <span>{{ __('Pa foto') }}</span>
                        </div>
                    @else
                        <img id="imagePreview" src="" alt="Preview"
                             class="d-none"
                             style="max-width:100%;max-height:100%;object-fit:contain;padding:12px;">
                        <div id="imagePlaceholder" class="gj-no-img">
                            <i class="bi bi-image"></i>
                            <span>{{ __('Pa foto') }}</span>
                        </div>
                    @endif
                </div>

                {{-- Card body --}}
                <div class="gj-card-body">
                    <p class="gj-product-name" id="previewTitle">{{ $product->name }}</p>
                    <div class="gj-prices" id="previewPrices">
                        @if($product->discount_percentage > 0)
                            <span class="gj-price-main">{{ number_format($product->discounted_price, 2) }} €</span>
                            <span class="gj-price-old">{{ number_format($product->regular_price, 2) }} €</span>
                        @else
                            <span class="gj-price-only">{{ number_format($product->regular_price, 2) }} €</span>
                        @endif
                    </div>
                    <div class="gj-card-actions">
                        <span class="gj-act-edit" style="opacity:0.4;">
                            <i class="bi bi-pencil"></i> {{ __('Edito') }}
                        </span>
                        <span class="gj-act-delete" style="opacity:0.4;cursor:default;">
                            <i class="bi bi-trash"></i> {{ __('Fshij') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Current image info --}}
            @if($product->image_path)
                <div class="mt-3 p-2 rounded d-flex align-items-center gap-2"
                     style="background:#f5f5f5;border:1px solid #e8e8e8;font-size:0.75rem;color:#666;">
                    <i class="bi bi-image-fill text-success"></i>
                    <span>{{ __('Foto aktuale është ruajtur') }}</span>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameEl     = document.getElementById('name');
    const badgeEl    = document.getElementById('badge');
    const priceEl    = document.getElementById('regular_price');
    const discountEl = document.getElementById('discount_percentage');
    const imageEl    = document.getElementById('image');

    // Remember original image src so we can restore it if upload is cleared
    const originalSrc = document.getElementById('imagePreview')?.getAttribute('src') || '';

    function update() {
        // ── Title ──────────────────────────────────────
        const name = nameEl.value.trim();
        document.getElementById('previewTitle').textContent = name || {{ Js::from(__('Emri i Produktit')) }};

        // ── Badge ──────────────────────────────────────
        const badge      = badgeEl.value;
        const badgeEl2   = document.getElementById('previewBadge');
        if (badge) {
            badgeEl2.className = 'gj-badge-pill badge-' + badge;
            badgeEl2.style.cssText = 'position:absolute;top:10px;left:10px;z-index:2;';
            badgeEl2.textContent   = badge;
        } else {
            badgeEl2.className = 'gj-badge-pill d-none';
            badgeEl2.textContent = '';
        }

        // ── Price & Discount ───────────────────────────
        const price      = parseFloat(priceEl.value) || 0;
        const discount   = parseInt(discountEl.value) || 0;
        const discounted = price - (price * discount / 100);

        const chip       = document.getElementById('previewDiscountChip');
        const pricesBox  = document.getElementById('previewPrices');

        if (discount > 0 && price > 0) {
            chip.className   = 'gj-discount-chip';
            chip.textContent = '-' + discount + '%';
            pricesBox.innerHTML = `<span class="gj-price-main">${discounted.toFixed(2)} €</span>`
                                + `<span class="gj-price-old">${price.toFixed(2)} €</span>`;
        } else {
            chip.className = 'gj-discount-chip d-none';
            pricesBox.innerHTML = `<span class="gj-price-only">${price.toFixed(2)} €</span>`;
        }

        // ── Calc strip ─────────────────────────────────
        document.getElementById('calcDisplay').textContent = '€ ' + discounted.toFixed(2);
    }

    [nameEl, priceEl, discountEl].forEach(el => el.addEventListener('input', update));
    badgeEl.addEventListener('change', update);

    // ── Image live preview ─────────────────────────
    imageEl.addEventListener('change', function () {
        const file = this.files[0];
        const img  = document.getElementById('imagePreview');
        const ph   = document.getElementById('imagePlaceholder');

        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                img.classList.remove('d-none');
                ph.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            if (originalSrc) {
                img.src = originalSrc;
                img.classList.remove('d-none');
                ph.classList.add('d-none');
            } else {
                img.src = '';
                img.classList.add('d-none');
                ph.classList.remove('d-none');
            }
        }
    });

    // Initialize on load
    update();
});
</script>
@endsection
