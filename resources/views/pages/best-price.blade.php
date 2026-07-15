@extends('layouts.app')

@section('title', __('Çmimi më i mirë — gjirafa50'))

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="gj-page-icon-wrap">
                    <i class="bi bi-tag"></i>
                </div>
                <div>
                    <h1 class="gj-section-title mb-1">{{ __('Çmimi më i mirë') }}</h1>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">{{ __('Garancia jonë e çmimit') }}</p>
                </div>
            </div>

            <div class="gj-info-card">
                <h5 class="gj-info-section-title">{{ __('Garancia e çmimit më të mirë') }}</h5>
                <p class="gj-info-text">
                    {{ __('Në Gjirafa50 jemi të përkushtuar t\'ju ofrojmë çmimet më konkurruese në treg. Nëse gjeni të njëjtin produkt me çmim më të ulët në ndonjë dyqan tjetër në Kosovë, na kontaktoni dhe ne do të përputhemi me atë çmim.') }}
                </p>

                <div class="row g-3 mt-3">
                    <div class="col-sm-4">
                        <div class="gj-step-card">
                            <div class="gj-step-number">1</div>
                            <div class="gj-step-title">{{ __('Gjej') }}</div>
                            <p class="gj-step-desc">{{ __('Gjeni produktin me çmim më të ulët') }}</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="gj-step-card">
                            <div class="gj-step-number">2</div>
                            <div class="gj-step-title">{{ __('Dërgo') }}</div>
                            <p class="gj-step-desc">{{ __('Na dërgoni dëshminë me email') }}</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="gj-step-card">
                            <div class="gj-step-number">3</div>
                            <div class="gj-step-title">{{ __('Përfito') }}</div>
                            <p class="gj-step-desc">{{ __('Merrni çmimin më të mirë') }}</p>
                        </div>
                    </div>
                </div>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Kushtet') }}</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Produkti duhet të jetë identik (i njëjti model, ngjyrë, kapacitet)') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Dyqani tjetër duhet të jetë i regjistruar në Kosovë') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Çmimi duhet të jetë aktualisht i disponueshëm (jo ofertë e skaduar)') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Produkti duhet të jetë në gjendje (in stock) tek dyqani tjetër') }}</li>
                </ul>

                <div class="gj-info-card mt-3" style="background:rgba(255,255,255,0.02); padding:16px 20px;">
                    <p class="gj-info-text" style="font-size:0.84rem;">
                        <i class="bi bi-trophy me-2" style="color:var(--gj-orange);"></i>
                        <strong>{{ __('Premtimi ynë:') }}</strong> {{ __('Çmimi më i mirë ose paratë mbrapa. Kaq thjeshtë.') }}
                    </p>
                </div>
            </div>

            <div class="gj-info-contact-bar mt-4">
                <i class="bi bi-envelope me-2"></i>
                {{ __('Gjetët çmim më të mirë? Na shkruani te') }}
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
