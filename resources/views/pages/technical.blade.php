@extends('layouts.app')

@section('title', 'Çështje teknike — gjirafa50')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="gj-page-icon-wrap">
                    <i class="bi bi-tools"></i>
                </div>
                <div>
                    <h1 class="gj-section-title mb-1">{{ __('Çështje teknike') }}</h1>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">Ndihmë dhe zgjidhje</p>
                </div>
            </div>

            <div class="gj-info-card">
                <h5 class="gj-info-section-title">Problemet më të shpeshta</h5>
                <p class="gj-info-text">
                    Nëse hasni ndonjë problem teknik gjatë përdorimit të platformës sonë, këtu do të gjeni zgjidhjet
                    më të shpeshta. Nëse problemi vazhdon, mos hezitoni të na kontaktoni.
                </p>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">Zgjidhje të shpejta</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-arrow-clockwise me-2"></i>Rifreskoni faqen (Ctrl + F5) për të pastruar cache-in</li>
                    <li><i class="bi bi-trash me-2"></i>Pastroni cookies dhe cache-in e shfletuesit</li>
                    <li><i class="bi bi-globe me-2"></i>Provoni me një shfletues tjetër (Chrome, Firefox, Edge)</li>
                    <li><i class="bi bi-phone me-2"></i>Nëse jeni në celular, përditësoni aplikacionin</li>
                    <li><i class="bi bi-wifi me-2"></i>Kontrolloni lidhjen tuaj të internetit</li>
                </ul>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">Probleme me llogarinë</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-key me-2"></i>Nuk mund të kyçem — provoni të rivendosni fjalëkalimin</li>
                    <li><i class="bi bi-envelope me-2"></i>Nuk mora emailin e konfirmimit — kontrolloni dosjen spam</li>
                    <li><i class="bi bi-person-x me-2"></i>Dëshiroj të fshij llogarinë — na kontaktoni përmes emailit</li>
                </ul>

                <div class="gj-info-card mt-3" style="background:rgba(255,255,255,0.02); padding:16px 20px;">
                    <p class="gj-info-text" style="font-size:0.84rem;">
                        <i class="bi bi-headset me-2" style="color:var(--gj-orange);"></i>
                        <strong>Mbështetje teknike:</strong> Ekipi ynë i mbështetjes është i disponueshëm çdo ditë
                        pune nga ora 08:00 deri në 20:00.
                    </p>
                </div>
            </div>

            <div class="gj-info-contact-bar mt-4">
                <i class="bi bi-envelope me-2"></i>
                Keni problem teknik? Na shkruani te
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
