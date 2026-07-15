@extends('layouts.app')

@section('title', __('Transporti — gjirafa50'))

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="gj-page-icon-wrap">
                    <i class="bi bi-truck"></i>
                </div>
                <div>
                    <h1 class="gj-section-title mb-1">{{ __('Transporti') }}</h1>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">{{ __('Dërgesa dhe afate') }}</p>
                </div>
            </div>

            <div class="gj-info-card">
                <h5 class="gj-info-section-title">{{ __('Dërgim në të gjithë Kosovën') }}</h5>
                <p class="gj-info-text">
                    {{ __('Gjirafa50 dërgon produkte në çdo cep të Kosovës. Bashkëpunojmë me kompani transporti të besueshme për të garantuar që porosia juaj të arrijë në kohë dhe në gjendje të përsosur.') }}
                </p>

                <div class="row g-3 mt-3">
                    <div class="col-sm-4">
                        <div class="gj-step-card">
                            <div class="gj-step-number">1</div>
                            <div class="gj-step-title">{{ __('Porosit') }}</div>
                            <p class="gj-step-desc">{{ __('Zgjidh produktet dhe përfundo porosinë') }}</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="gj-step-card">
                            <div class="gj-step-number">2</div>
                            <div class="gj-step-title">{{ __('Përgatitje') }}</div>
                            <p class="gj-step-desc">{{ __('Porosia paketohet brenda 24 orësh') }}</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="gj-step-card">
                            <div class="gj-step-number">3</div>
                            <div class="gj-step-title">{{ __('Dërgim') }}</div>
                            <p class="gj-step-desc">{{ __('Dorëzim brenda 1-3 ditësh pune') }}</p>
                        </div>
                    </div>
                </div>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Informacione shtesë') }}</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Dërgim falas për porosi mbi 50€') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Dërgim standard: 1-3 ditë pune') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Dërgim ekspres: brenda 24 orësh (në Prishtinë)') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Gjurmim i porosisë në kohë reale') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Pagesa me para në dorë gjatë dërgimit') }}</li>
                </ul>

                <div class="gj-info-card mt-3" style="background:rgba(255,255,255,0.02); padding:16px 20px;">
                    <p class="gj-info-text" style="font-size:0.84rem;">
                        <i class="bi bi-geo-alt me-2" style="color:var(--gj-orange);"></i>
                        <strong>{{ __('Zona e mbulimit:') }}</strong> {{ __('Dërgojmë në të gjitha qytetet dhe fshatrat e Kosovës, përfshirë Prishtinën, Prizrenin, Pejën, Gjakovën, Mitrovicën, Ferizajn dhe më shumë.') }}
                    </p>
                </div>
            </div>

            <div class="gj-info-contact-bar mt-4">
                <i class="bi bi-envelope me-2"></i>
                {{ __('Keni pyetje për dërgimin? Na shkruani te') }}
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
