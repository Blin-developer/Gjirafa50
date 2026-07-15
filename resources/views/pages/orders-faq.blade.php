@extends('layouts.app')

@section('title', __('Porositë — Pyetje të shpeshta — gjirafa50'))

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="gj-page-icon-wrap">
                    <i class="bi bi-bag-check"></i>
                </div>
                <div>
                    <h1 class="gj-section-title mb-1">{{ __('Porositë — Pyetje të shpeshta') }}</h1>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">{{ __('Gjithçka rreth porosive tuaja') }}</p>
                </div>
            </div>

            <div class="gj-info-card">
                <h5 class="gj-info-section-title">{{ __('Si të porosit?') }}</h5>
                <div class="row g-3 mt-2">
                    <div class="col-sm-3 col-6">
                        <div class="gj-step-card">
                            <div class="gj-step-number">1</div>
                            <div class="gj-step-title">{{ __('Zgjidh') }}</div>
                            <p class="gj-step-desc">{{ __('Shto produktet në shportë') }}</p>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="gj-step-card">
                            <div class="gj-step-number">2</div>
                            <div class="gj-step-title">{{ __('Checkout') }}</div>
                            <p class="gj-step-desc">{{ __('Plotëso të dhënat') }}</p>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="gj-step-card">
                            <div class="gj-step-number">3</div>
                            <div class="gj-step-title">{{ __('Paguaj') }}</div>
                            <p class="gj-step-desc">{{ __('Zgjidh mënyrën e pagesës') }}</p>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="gj-step-card">
                            <div class="gj-step-number">4</div>
                            <div class="gj-step-title">{{ __('Merr') }}</div>
                            <p class="gj-step-desc">{{ __('Prit dërgimin 1-3 ditë') }}</p>
                        </div>
                    </div>
                </div>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Pyetje të shpeshta') }}</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-question-circle me-2"></i>{{ __('Si ta gjurmoj porosinë time? — Shkoni te') }} <a href="{{ route('orders.index') }}" style="color:var(--gj-orange);">{{ __('Porositë e mia') }}</a></li>
                    <li><i class="bi bi-question-circle me-2"></i>{{ __('A mund ta anuloj porosinë? — Po, brenda 2 orësh pas porosisë') }}</li>
                    <li><i class="bi bi-question-circle me-2"></i>{{ __('Sa zgjat dërgimi? — Zakonisht 1-3 ditë pune') }}</li>
                    <li><i class="bi bi-question-circle me-2"></i>{{ __('A mund ta kthej produktin? — Po, brenda 14 ditësh') }}</li>
                    <li><i class="bi bi-question-circle me-2"></i>{{ __('Çfarë ndodh nëse produkti është i dëmtuar? — Na kontaktoni dhe do t\'ju dërgojmë produkt të ri') }}</li>
                </ul>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Statuset e porosisë') }}</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-hourglass-split me-2"></i><strong class="me-1">{{ __('Në pritje') }}</strong> — {{ __('Porosia juaj po verifikohet') }}</li>
                    <li><i class="bi bi-gear me-2"></i><strong class="me-1">{{ __('Në procesim') }}</strong> — {{ __('Porosia po përgatitet') }}</li>
                    <li><i class="bi bi-truck me-2"></i><strong class="me-1">{{ __('Dërguar') }}</strong> — {{ __('Paketa është nisur') }}</li>
                    <li><i class="bi bi-check-circle me-2"></i><strong class="me-1">{{ __('Dorëzuar') }}</strong> — {{ __('Porosia u dorëzua me sukses') }}</li>
                </ul>
            </div>

            <div class="gj-info-contact-bar mt-4">
                <i class="bi bi-envelope me-2"></i>
                {{ __('Keni pyetje për porositë? Na shkruani te') }}
                <a href="mailto:contact@gjirafa50.com">contact@gjirafa50.com</a>
                {{ __('ose telefononi') }} <a href="tel:+38338616161">+383 38 616 161</a>
            </div>

        </div>
    </div>
</div>

@push('styles')
@include('pages.partials.info-styles')
@endpush

@endsection
