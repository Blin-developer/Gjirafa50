@extends('layouts.app')

@section('title', __('Për Gjirafa50 — gjirafa50'))

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="gj-page-icon-wrap">
                    <i class="bi bi-info-circle"></i>
                </div>
                <div>
                    <h1 class="gj-section-title mb-1">{{ __('Për Gjirafa50') }}</h1>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">{{ __('Kush jemi ne') }}</p>
                </div>
            </div>

            <div class="gj-info-card">
                <h5 class="gj-info-section-title">{{ __('Dyqani online më i madh në Kosovë') }}</h5>
                <p class="gj-info-text">
                    {{ __('Gjirafa50 është platforma kryesore e tregtisë elektronike në Kosovë, e themeluar me misionin për t\'u ofruar qytetarëve kosovarë akses të lehtë në mijëra produkte nga kategori të ndryshme — teknologji, pajisje shtëpiake, modë, sport, kozmetikë dhe shumë më tepër.') }}
                </p>

                <h5 class="gj-info-section-title mt-4">{{ __('Misioni ynë') }}</h5>
                <p class="gj-info-text">
                    {{ __('Ne besojmë se çdo klient meriton një përvojë blerje të thjeshtë, të sigurt dhe të shpejtë. Prandaj investojmë vazhdimisht në teknologji, logjistikë dhe shërbim ndaj klientit për të garantuar kënaqësinë tuaj.') }}
                </p>

                <div class="row g-3 mt-3">
                    <div class="col-sm-4">
                        <div class="gj-stat-card">
                            <i class="bi bi-box-seam gj-stat-icon"></i>
                            <span class="gj-stat-number">100,000+</span>
                            <span class="gj-stat-label">{{ __('Produkte') }}</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="gj-stat-card">
                            <i class="bi bi-people gj-stat-icon"></i>
                            <span class="gj-stat-number">500,000+</span>
                            <span class="gj-stat-label">{{ __('Klientë') }}</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="gj-stat-card">
                            <i class="bi bi-truck gj-stat-icon"></i>
                            <span class="gj-stat-number">{{ __('1-3 ditë') }}</span>
                            <span class="gj-stat-label">{{ __('Dërgim') }}</span>
                        </div>
                    </div>
                </div>

                <h5 class="gj-info-section-title mt-4">{{ __('Pse Gjirafa50?') }}</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Çmime konkurruese dhe oferta të vazhdueshme') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Produkte 100% origjinale me garanci') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Dërgim i shpejtë në të gjithë Kosovën') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Kthim falas brenda 14 ditësh') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Mbështetje ndaj klientit 24/7') }}</li>
                </ul>
            </div>

            <div class="gj-info-contact-bar mt-4">
                <i class="bi bi-envelope me-2"></i>
                {{ __('Keni pyetje? Na shkruani te') }}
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
