@extends('layouts.app')

@section('title', $title . ' — gjirafa50')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Page header --}}
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="gj-page-icon-wrap">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <div>
                    <h1 class="gj-section-title mb-1">{{ $title }}</h1>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">{{ __('gjirafa50 — Informacion') }}</p>
                </div>
            </div>

            {{-- Card --}}
            <div class="gj-info-card">
                <p class="gj-info-lead">{{ $intro }}</p>

                <hr class="gj-info-divider">

                <div class="gj-info-placeholder">
                    <i class="bi bi-file-earmark-text gj-info-placeholder-icon"></i>
                    <p>{{ __('Faqja e plotë e këtij seksioni do të shtohet së shpejti.') }}</p>
                    <a href="{{ route('products.index') }}" class="gj-btn-outline-sm mt-2">
                        <i class="bi bi-arrow-left me-1"></i>{{ __('Kthehu te katalogu') }}
                    </a>
                </div>
            </div>

            {{-- Quick contact nudge --}}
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
<style>
    /* ── Shared info-page styles ── */
    .gj-page-icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(var(--gj-orange-rgb, 255,102,0), 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--gj-orange);
        flex-shrink: 0;
    }

    .gj-info-card {
        background: var(--gj-card-bg);
        border: 1px solid var(--gj-border);
        border-radius: 14px;
        padding: 32px 36px;
    }

    .gj-info-lead {
        font-size: 0.97rem;
        line-height: 1.75;
        color: var(--gj-text-muted, rgba(255,255,255,0.65));
        margin-bottom: 0;
    }

    .gj-info-divider {
        border-color: var(--gj-border);
        margin: 24px 0;
    }

    .gj-info-placeholder {
        text-align: center;
        padding: 32px 0 8px;
        color: var(--gj-text-muted, rgba(255,255,255,0.4));
    }

    .gj-info-placeholder-icon {
        font-size: 2.8rem;
        display: block;
        margin-bottom: 12px;
        opacity: 0.35;
    }

    .gj-info-placeholder p {
        font-size: 0.88rem;
        margin-bottom: 4px;
    }

    .gj-btn-outline-sm {
        display: inline-flex;
        align-items: center;
        padding: 6px 18px;
        border: 1px solid var(--gj-border);
        border-radius: 20px;
        font-size: 0.82rem;
        color: var(--gj-text);
        text-decoration: none;
        transition: border-color 0.2s, color 0.2s;
    }

    .gj-btn-outline-sm:hover {
        border-color: var(--gj-orange);
        color: var(--gj-orange);
    }

    .gj-info-contact-bar {
        font-size: 0.82rem;
        color: var(--gj-text-muted, rgba(255,255,255,0.45));
        border: 1px solid var(--gj-border);
        border-radius: 10px;
        padding: 12px 18px;
        text-align: center;
    }

    .gj-info-contact-bar a {
        color: var(--gj-orange);
        text-decoration: none;
    }

    .gj-info-contact-bar a:hover { text-decoration: underline; }
</style>
@endpush

@endsection
