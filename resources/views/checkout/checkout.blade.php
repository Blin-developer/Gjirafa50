@extends('layouts.app')

@section('title', __('Checkout') . ' - gjirafa50')

@section('content')

{{-- Header --}}
<div class="gj-section-header mb-4">
    <div class="d-flex align-items-center gap-2">
        <h1 class="gj-section-title">
            <i class="bi bi-credit-card-fill me-2" style="color:var(--gj-orange);"></i>{{ __('Checkout') }}
        </h1>
    </div>
    <a href="{{ route('cart.index') }}" style="color:var(--gj-orange);font-size:0.85rem;font-weight:600;text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i> {{ __('Kthehu te shporta') }}
    </a>
</div>

<form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
    @csrf
    <div class="row g-4">

        {{-- ── Left: Customer Information ────────── --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1" style="font-size:1.05rem;">
                        <i class="bi bi-person-fill me-2" style="color:var(--gj-orange);"></i>{{ __('Informacioni i Klientit') }}
                    </h5>
                    <p class="text-muted mb-4" style="font-size:0.8rem;">{{ __('Plotësoni të gjitha fushat e mëposhtme') }}</p>

                    <div class="row g-3">
                        {{-- First Name --}}
                        <div class="col-md-6">
                            <label for="first_name" class="form-label" style="font-size:0.82rem;font-weight:600;color:#555;">
                                {{ __('Emri') }} <span style="color:#e05500;">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#f9f9f9;border-color:#ddd;">
                                    <i class="bi bi-person" style="color:#aaa;"></i>
                                </span>
                                <input type="text" name="first_name" id="first_name"
                                       class="form-control @error('first_name') is-invalid @enderror"
                                       value="{{ old('first_name', $user->name ?? '') }}"
                                       placeholder="{{ __('p.sh. Arben') }}"
                                       style="border-color:#ddd;font-size:0.88rem;">
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Last Name --}}
                        <div class="col-md-6">
                            <label for="last_name" class="form-label" style="font-size:0.82rem;font-weight:600;color:#555;">
                                {{ __('Mbiemri') }} <span style="color:#e05500;">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#f9f9f9;border-color:#ddd;">
                                    <i class="bi bi-person" style="color:#aaa;"></i>
                                </span>
                                <input type="text" name="last_name" id="last_name"
                                       class="form-control @error('last_name') is-invalid @enderror"
                                       value="{{ old('last_name') }}"
                                       placeholder="{{ __('p.sh. Krasniqi') }}"
                                       style="border-color:#ddd;font-size:0.88rem;">
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label for="email" class="form-label" style="font-size:0.82rem;font-weight:600;color:#555;">
                                Email <span style="color:#e05500;">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#f9f9f9;border-color:#ddd;">
                                    <i class="bi bi-envelope" style="color:#aaa;"></i>
                                </span>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email ?? '') }}"
                                       placeholder="{{ __('p.sh. arben@email.com') }}"
                                       style="border-color:#ddd;font-size:0.88rem;">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="col-md-6">
                            <label for="phone" class="form-label" style="font-size:0.82rem;font-weight:600;color:#555;">
                                Telefoni <span style="color:#e05500;">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#f9f9f9;border-color:#ddd;">
                                    <i class="bi bi-telephone" style="color:#aaa;"></i>
                                </span>
                                <input type="tel" name="phone" id="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}"
                                       placeholder="{{ __('p.sh. +383 44 123 456') }}"
                                       style="border-color:#ddd;font-size:0.88rem;">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Address --}}
                        <div class="col-12">
                            <label for="address" class="form-label" style="font-size:0.82rem;font-weight:600;color:#555;">
                                {{ __('Adresa e Dërgesës') }} <span style="color:#e05500;">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#f9f9f9;border-color:#ddd;align-self:flex-start;padding-top:10px;">
                                    <i class="bi bi-geo-alt" style="color:#aaa;"></i>
                                </span>
                                <textarea name="address" id="address" rows="3"
                                          class="form-control @error('address') is-invalid @enderror"
                                          placeholder="{{ __('p.sh. Rr. Agim Ramadani, Nr. 50, 10000 Prishtinë, Kosovë') }}"
                                          style="border-color:#ddd;font-size:0.88rem;resize:none;">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Simulated Payment Notice --}}
                    <div class="mt-4 p-3 rounded-3 d-flex align-items-center gap-2"
                         style="background:#fff3ec;border:1px solid #ffdcc5;">
                        <i class="bi bi-info-circle-fill" style="color:var(--gj-orange);font-size:1.1rem;"></i>
                        <span style="font-size:0.8rem;color:#8a4000;">
                            <strong>{{ __('Projekt Universitar:') }}</strong> {{ __('Pagesa është e simuluar. Porosia do të krijohet automatikisht pas konfirmimit.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Right: Order Summary ──────────────── --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="font-size:1.05rem;">
                        <i class="bi bi-receipt me-2" style="color:var(--gj-orange);"></i>{{ __('Përmbledhja e porosisë') }}
                    </h5>

                    {{-- Items --}}
                    <div style="max-height:300px;overflow-y:auto;margin-bottom:15px;">
                        @foreach($items as $item)
                            @php $product = $item['product']; @endphp
                            <div class="d-flex align-items-center gap-3 py-2" style="border-bottom:1px solid #f0f0f0;">
                                <div class="flex-shrink-0"
                                     style="width:50px;height:50px;background:#fafafa;border:1px solid #eee;border-radius:8px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                                    @if($product->image_path)
                                        <img src="{{ asset('storage/' . $product->image_path) }}"
                                             alt="{{ $product->translated_name }}"
                                             style="max-width:100%;max-height:100%;object-fit:contain;padding:3px;">
                                    @else
                                        <i class="bi bi-image text-muted" style="font-size:0.8rem;"></i>
                                    @endif
                                </div>
                                 <div style="flex:1;min-width:0;">
                                    <p class="mb-0 fw-semibold" style="font-size:0.8rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"
                                       title="{{ $product->translated_name }}">
                                        {{ $product->translated_name }}
                                    </p>
                                    @if(!empty($item['variant']))
                                        <small class="text-muted" style="font-size:0.7rem;">
                                            @if($item['variant']->color) 🎨 {{ $item['variant']->color }} @endif
                                            @if($item['variant']->capacity) 💾 {{ $item['variant']->capacity }} @endif
                                        </small>
                                    @endif
                                    <small class="text-muted d-block" style="font-size:0.72rem;">× {{ $item['qty'] }}</small>
                                 </div>
                                <span class="fw-bold" style="font-size:0.85rem;white-space:nowrap;">
                                    {{ number_format($item['subtotal'], 2) }} €
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Totals --}}
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.85rem;">
                        <span class="text-muted">{{ __('Nëntotali') }}</span>
                        <span class="fw-semibold">{{ number_format($subtotal, 2) }} €</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.85rem;">
                        <span class="text-muted">{{ __('Transporti') }}</span>
                        <span class="text-success fw-semibold">{{ __('Falas') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.85rem;">
                        <span class="text-muted">{{ __('TVSH (18%)') }}</span>
                        <span class="fw-semibold">{{ number_format($tax, 2) }} €</span>
                    </div>

                    <hr style="border-color:#eee;">

                    {{-- Payment Method Selection --}}
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3" style="font-size:0.9rem;">{{ __('Mënyra e Pagesës') }}</h6>
                        
                        <div class="gj-payment-options d-flex flex-column gap-2">
                            <label class="gj-payment-option border p-3 rounded-3 d-flex align-items-center" style="cursor:pointer; transition: all 0.2s;">
                                <input type="radio" name="payment_method" value="cash" class="form-check-input me-3 mt-0" checked onchange="toggleCardForm()">
                                <div>
                                    <div class="fw-semibold" style="font-size:0.85rem;"><i class="bi bi-cash me-1 text-success"></i>{{ __('Pagesë me para në dorë') }}</div>
                                    <div class="text-muted" style="font-size:0.75rem;">{{ __('Pagesa do të kryhet gjatë dorëzimit.') }}</div>
                                </div>
                            </label>

                            <label class="gj-payment-option border p-3 rounded-3 d-flex align-items-center" style="cursor:pointer; transition: all 0.2s;">
                                <input type="radio" name="payment_method" value="card" class="form-check-input me-3 mt-0" onchange="toggleCardForm()" {{ old('payment_method') == 'card' ? 'checked' : '' }}>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold d-flex justify-content-between align-items-center" style="font-size:0.85rem;">
                                        <span><i class="bi bi-credit-card me-1 text-primary"></i>{{ __('Pagesë me kartelë bankare') }}</span>
                                        <div class="payment-icons d-flex gap-1">
                                            <i class="bi bi-cc-visa fs-5 text-primary"></i>
                                            <i class="bi bi-cc-mastercard fs-5 text-danger"></i>
                                        </div>
                                    </div>
                                    <div class="text-muted" style="font-size:0.75rem;">{{ __('Pagesa është simuluar për qëllime demonstrimi.') }}</div>
                                </div>
                            </label>
                            @error('payment_method')
                                <div class="text-danger mt-1" style="font-size:0.78rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Simulated Card Form (Hidden by default) --}}
                        <div id="simulatedCardForm" class="mt-3 p-3 border rounded-3 bg-light {{ old('payment_method') == 'card' ? '' : 'd-none' }}">
                            <div class="alert alert-warning py-2 px-3 mb-3 d-flex align-items-center" style="font-size:0.75rem;">
                                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                                <div>
                                    <strong>{{ __('Projekt universitar') }}</strong> – {{ __('Kjo është një pagesë e simuluar. Asnjë informacion bankar nuk dërgohet ose ruhet.') }}
                                </div>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold" style="font-size:0.8rem;">{{ __('Emri i Mbajtësit të Kartelës') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="card_name" placeholder="{{ __('P.sh. Agim Ramadani') }}">
                                <div class="invalid-feedback" style="font-size:0.75rem;">{{ __('Emri është i detyrueshëm.') }}</div>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold" style="font-size:0.8rem;">{{ __('Numri i Kartelës (16 shifra)') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="card_number" placeholder="#### #### #### ####" maxlength="19">
                                <div class="invalid-feedback" style="font-size:0.75rem;">{{ __('Shkruani 16 shifra të vlefshme.') }}</div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label fw-semibold" style="font-size:0.8rem;">{{ __('Data e Skadimit') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" id="card_expiry" placeholder="MM/YY" maxlength="5">
                                    <div class="invalid-feedback" style="font-size:0.75rem;">{{ __('Data nuk është e vlefshme.') }}</div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold" style="font-size:0.8rem;">{{ __('CVV (3 shifra)') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" id="card_cvv" placeholder="123" maxlength="3">
                                    <div class="invalid-feedback" style="font-size:0.75rem;">{{ __('CVV duhet 3 shifra.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold" style="font-size:1rem;">{{ __('Totali') }}</span>
                        <span class="fw-bold" style="font-size:1.25rem;color:var(--gj-orange);">
                            {{ number_format($total, 2) }} €
                        </span>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="gj-btn-primary w-100 py-3" id="placeOrderBtn"
                            style="font-size:0.92rem;letter-spacing:0.3px;border-radius:10px;">
                        <i class="bi bi-bag-check me-2"></i>{{ __('Konfirmo Porosinë') }}
                    </button>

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
        </div>

    </div>
</form>

{{-- Client-side validation --}}
<script>
function toggleCardForm() {
    const cardForm = document.getElementById('simulatedCardForm');
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    if (paymentMethod === 'card') {
        cardForm.classList.remove('d-none');
    } else {
        cardForm.classList.add('d-none');
    }
}

// Formato numrin e karteles
document.getElementById('card_number').addEventListener('input', function (e) {
    let target = e.target;
    let val = target.value.replace(/\D/g, '').substring(0,16);
    target.value = val != '' ? val.match(/.{1,4}/g).join(' ') : '';
});

// Formato skadimin
document.getElementById('card_expiry').addEventListener('input', function (e) {
    let target = e.target;
    let val = target.value.replace(/\D/g, '').substring(0,4);
    if (val.length >= 3) {
        target.value = val.substring(0,2) + '/' + val.substring(2,4);
    } else {
        target.value = val;
    }
});

// Formato CVV
document.getElementById('card_cvv').addEventListener('input', function (e) {
    e.target.value = e.target.value.replace(/\D/g, '').substring(0,3);
});

document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const fields = [
        { id: 'first_name', label: 'Emri' },
        { id: 'last_name', label: 'Mbiemri' },
        { id: 'email', label: 'Email' },
        { id: 'phone', label: 'Telefoni' },
        { id: 'address', label: 'Adresa' },
    ];

    let valid = true;

    fields.forEach(function(field) {
        const input = document.getElementById(field.id);
        const value = input.value.trim();

        // Remove previous custom validation styling
        input.classList.remove('is-invalid');

        if (!value) {
            input.classList.add('is-invalid');
            valid = false;
        }
    });

    // Email format check
    const email = document.getElementById('email');
    if (email.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
        email.classList.add('is-invalid');
        valid = false;
    }

    // Card Validation
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    if (paymentMethod === 'card') {
        const cardName = document.getElementById('card_name');
        const cardNumber = document.getElementById('card_number');
        const cardExpiry = document.getElementById('card_expiry');
        const cardCvv = document.getElementById('card_cvv');

        [cardName, cardNumber, cardExpiry, cardCvv].forEach(input => input.classList.remove('is-invalid'));

        if (!cardName.value.trim()) {
            cardName.classList.add('is-invalid');
            valid = false;
        }
        if (cardNumber.value.replace(/\D/g, '').length !== 16) {
            cardNumber.classList.add('is-invalid');
            valid = false;
        }
        if (cardExpiry.value.replace(/\D/g, '').length !== 4) {
            cardExpiry.classList.add('is-invalid');
            valid = false;
        }
        if (cardCvv.value.replace(/\D/g, '').length !== 3) {
            cardCvv.classList.add('is-invalid');
            valid = false;
        }
    }

    if (!valid) {
        e.preventDefault();
        // Scroll to first error
        const firstError = document.querySelector('.is-invalid');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstError.focus();
        }
    } else {
        // Disable button to prevent double submit
        const btn = document.getElementById('placeOrderBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __('Duke procesuar...') }}';
    }
});
</script>

@endsection
