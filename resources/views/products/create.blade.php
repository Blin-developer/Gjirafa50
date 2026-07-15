@extends('layouts.app')

@section('title', __('Shto Produkt') . ' - gjirafa50')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb" style="font-size:0.83rem;">
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}" style="color:var(--gj-orange);text-decoration:none;">{{ __('Katalogu') }}</a></li>
        <li class="breadcrumb-item active text-muted">{{ __('Shto produkt të ri') }}</li>
    </ol>
</nav>

<div class="row g-4">
    {{-- Form --}}
    <div class="col-lg-8 col-md-7">
        <div class="card border-0 shadow-sm" style="border-radius:10px;">
            <div class="card-body p-4">
                <h2 class="fw-bold mb-1" style="font-size:1.2rem;">{{ __('Shto Produkt të Ri') }}</h2>
                <p class="text-muted mb-4" style="font-size:0.84rem;">{{ __('Plotëso të dhënat e produktit. Çmimi me zbritje do të llogaritet automatikisht.') }}</p>

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation needs-spinner" novalidate>
                    @csrf

                    {{-- Name (AL) --}}
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Emri i Produktit (AL)') }} <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="{{ __('p.sh. iPhone 15 Pro Max 256GB') }}"
                            value="{{ old('name') }}"
                            required
                            style="font-size:0.88rem;"
                        >
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Name (EN) --}}
                    <div class="mb-3">
                        <label for="name_en" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Emri i Produktit (EN)') }}</label>
                        <input
                            type="text"
                            name="name_en"
                            id="name_en"
                            class="form-control @error('name_en') is-invalid @enderror"
                            placeholder="{{ __('e.g. iPhone 15 Pro Max 256GB') }}"
                            value="{{ old('name_en') }}"
                            style="font-size:0.88rem;"
                        >
                        @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        {{-- Regular Price --}}
                        <div class="col-md-6">
                            <label for="regular_price" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Çmimi Rregullt (€)') }} <span class="text-danger">*</span></label>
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
                                    value="{{ old('regular_price') }}"
                                    required
                                    style="font-size:0.88rem;"
                                >
                            </div>
                            @error('regular_price')<div class="text-danger mt-1" style="font-size:0.78rem;">{{ $message }}</div>@enderror
                        </div>

                        {{-- Discount --}}
                        <div class="col-md-6">
                            <label for="discount_percentage" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Zbritja (%)') }} <span class="text-danger">*</span></label>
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
                                    value="{{ old('discount_percentage', 0) }}"
                                    required
                                    style="font-size:0.88rem;"
                                >
                                <span class="input-group-text" style="font-size:0.85rem;">%</span>
                            </div>
                            <div class="form-text" style="font-size:0.75rem;">{{ __('Vendos 0 nëse nuk ka zbritje.') }}</div>
                            @error('discount_percentage')<div class="text-danger mt-1" style="font-size:0.78rem;">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        {{-- Badge --}}
                        <div class="col-md-6">
                            <label for="badge" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Etiketa (Badge)') }}</label>
                            <div class="input-group">
                                <span class="input-group-text" style="font-size:0.85rem;"><i class="bi bi-tag-fill text-muted"></i></span>
                                <select name="badge" id="badge" class="form-select @error('badge') is-invalid @enderror" style="font-size:0.88rem;">
                                    <option value="">{{ __('Pa etiketë (Opsionale)') }}</option>
                                    @foreach($badges as $badge)
                                        <option value="{{ $badge }}" {{ old('badge') == $badge ? 'selected' : '' }}>{{ $badge }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('badge')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6">
                            <label for="image" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Foto e Produktit') }} <span class="text-danger">*</span></label>
                            <input
                                type="file"
                                name="image"
                                id="image"
                                accept="image/jpg,image/jpeg,image/png,image/webp"
                                class="form-control @error('image') is-invalid @enderror"
                                required
                                style="font-size:0.85rem;"
                            >
                            <div class="form-text" style="font-size:0.75rem;">{{ __('JPG, JPEG, PNG ose WEBP. Maksimumi 2MB.') }}</div>
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- Calculated price preview --}}
                    <div class="rounded p-3 mb-4 d-flex align-items-center gap-3" style="background:#fff3ec; border:1px dashed #ff6200;">
                        <i class="bi bi-calculator text-warning fs-4"></i>
                        <div>
                            <div style="font-size:0.78rem;color:#666;font-weight:600;">{{ __('ÇMIMI ME ZBRITJE (llogaritet automatikisht)') }}</div>
                            <div class="fw-bold" style="font-size:1.1rem;color:#FF6200;" id="calcDisplay">€ 0.00</div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="gj-btn-primary">
                            <i class="bi bi-check-lg me-1"></i>{{ __('Ruaj Produktin') }}
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-light border px-4" style="font-size:0.88rem;font-weight:600;border-radius:7px;">
                            {{ __('Anulo') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Live Preview --}}
    <div class="col-lg-4 col-md-5">
        <div class="sticky-top" style="top:80px;">
            <p class="fw-bold mb-2" style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.5px;color:#999;">{{ __('Pamja live e kartës') }}</p>

            <div class="gj-product-card" id="cardPreview" style="max-width:240px;">
                <div class="gj-product-img-wrap">
                    <div id="previewBadgeWrapper" class="gj-badge-pill d-none" id="previewBadgeWrapper" style="position:absolute;top:10px;left:10px;"></div>
                    <div id="previewDiscountWrapper" class="gj-discount-chip d-none">-0%</div>
                    <img id="imagePreview" src="" class="d-none" alt="Preview" style="max-width:100%;max-height:100%;object-fit:contain;padding:12px;">
                    <div id="imagePlaceholder" class="gj-no-img">
                        <i class="bi bi-image"></i>
                        <span>{{ __('Zgjidh foton') }}</span>
                    </div>
                </div>
                <div class="gj-card-body">
                    <p class="gj-product-name" id="previewTitle">{{ __('Emri i Produktit') }}</p>
                    <div class="gj-prices" id="previewPrices">
                        <span class="gj-price-only" id="previewRegular">0.00 €</span>
                    </div>
                    <div class="gj-card-actions">
                        <span class="gj-act-edit disabled" style="opacity:0.4;"><i class="bi bi-pencil"></i> {{ __('Edito') }}</span>
                        <span class="gj-act-delete disabled" style="opacity:0.4;cursor:default;"><i class="bi bi-trash"></i> {{ __('Fshij') }}</span>
                    </div>
                </div>
            </div>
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

    function update() {
        // Name
        const name = nameEl.value.trim();
        document.getElementById('previewTitle').textContent = name || {{ Js::from(__('Emri i Produktit')) }};

        // Badge
        const badge = badgeEl.value;
        const badgeWrapper = document.getElementById('previewBadgeWrapper');
        if (badge) {
            badgeWrapper.className = 'gj-badge-pill badge-' + badge;
            badgeWrapper.style.cssText = 'position:absolute;top:10px;left:10px;z-index:2;';
            badgeWrapper.textContent = badge;
        } else {
            badgeWrapper.className = 'gj-badge-pill d-none';
        }

        // Price & Discount
        const price    = parseFloat(priceEl.value) || 0;
        const discount = parseInt(discountEl.value) || 0;
        const discounted = price - (price * discount / 100);

        const discountWrapper = document.getElementById('previewDiscountWrapper');
        const pricesBox       = document.getElementById('previewPrices');

        if (discount > 0 && price > 0) {
            discountWrapper.className = 'gj-discount-chip';
            discountWrapper.textContent = '-' + discount + '%';
            pricesBox.innerHTML = `<span class="gj-price-main">${discounted.toFixed(2)} €</span><span class="gj-price-old">${price.toFixed(2)} €</span>`;
        } else {
            discountWrapper.className = 'gj-discount-chip d-none';
            pricesBox.innerHTML = `<span class="gj-price-only">${price.toFixed(2)} €</span>`;
        }

        // Calc display box
        document.getElementById('calcDisplay').textContent = '€ ' + discounted.toFixed(2);
    }

    [nameEl, priceEl, discountEl].forEach(el => el.addEventListener('input', update));
    badgeEl.addEventListener('change', update);

    imageEl.addEventListener('change', function () {
        const file = this.files[0];
        const img  = document.getElementById('imagePreview');
        const ph   = document.getElementById('imagePlaceholder');
        if (file) {
            const reader = new FileReader();
            reader.onload = e => { img.src = e.target.result; img.classList.remove('d-none'); ph.classList.add('d-none'); };
            reader.readAsDataURL(file);
        } else {
            img.src = ''; img.classList.add('d-none'); ph.classList.remove('d-none');
        }
    });

    update();
});
</script>
@endsection
