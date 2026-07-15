@extends('layouts.app')

@section('title', __('Pagesat — gjirafa50'))

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="gj-page-icon-wrap">
                    <i class="bi bi-credit-card"></i>
                </div>
                <div>
                    <h1 class="gj-section-title mb-1">{{ __('Pagesat') }}</h1>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">{{ __('Mënyrat e pagesës') }}</p>
                </div>
            </div>

            <div class="gj-info-card">
                <h5 class="gj-info-section-title">{{ __('Mënyrat e pagesës të pranuara') }}</h5>
                <p class="gj-info-text">
                    {{ __('Gjirafa50 ofron mundësi të ndryshme pagese për komoditetin tuaj. Të gjitha transaksionet janë të sigurta dhe të mbrojtura me enkriptim SSL.') }}
                </p>

                <div class="row g-3 mt-3">
                    <div class="col-sm-4">
                        <div class="gj-stat-card">
                            <i class="bi bi-credit-card-2-front gj-stat-icon"></i>
                            <span class="gj-stat-number">{{ __('Kartë') }}</span>
                            <span class="gj-stat-label">{{ __('Visa / Mastercard') }}</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="gj-stat-card">
                            <i class="bi bi-cash-stack gj-stat-icon"></i>
                            <span class="gj-stat-number">{{ __('Para në dorë') }}</span>
                            <span class="gj-stat-label">{{ __('Gjatë dërgimit') }}</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="gj-stat-card">
                            <i class="bi bi-bank gj-stat-icon"></i>
                            <span class="gj-stat-number">{{ __('Transfer') }}</span>
                            <span class="gj-stat-label">{{ __('Bankar') }}</span>
                        </div>
                    </div>
                </div>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Pyetje të shpeshta për pagesat') }}</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-shield-check me-2"></i>{{ __('A janë të sigurta pagesat online?') }}</li>
                    <li><i class="bi bi-arrow-repeat me-2"></i>{{ __('A mund të paguaj me këste?') }}</li>
                    <li><i class="bi bi-receipt me-2"></i>{{ __('Si ta marr faturën time?') }}</li>
                </ul>

                <div class="gj-info-card mt-3" style="background:rgba(255,255,255,0.02); padding:16px 20px;">
                    <p class="gj-info-text" style="font-size:0.84rem;">
                        <i class="bi bi-shield-lock me-2" style="color:var(--gj-orange);"></i>
                        <strong>{{ __('Siguria:') }}</strong> {{ __('Të gjitha pagesat procesohen përmes sistemeve të sigurta bankare. Gjirafa50 nuk ruan të dhënat e kartës suaj.') }}
                    </p>
                </div>
            </div>

            <div class="gj-info-contact-bar mt-4">
                <i class="bi bi-envelope me-2"></i>
                {{ __('Keni pyetje për pagesat? Na shkruani te') }}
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
