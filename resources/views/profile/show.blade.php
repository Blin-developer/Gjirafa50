@extends('layouts.app')

@section('title', __('Llogaria ime') . ' — gjirafa50')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            {{-- Header --}}
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="gj-page-icon-wrap">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div>
                    <h1 class="gj-section-title mb-1">{{ __('Llogaria ime') }}</h1>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">
                        {{ __('Mirë se keni ardhur,') }} <strong>{{ Auth::user()->name }}</strong>
                    </p>
                </div>
            </div>

            {{-- Profile card --}}
            <div class="gj-info-card">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="gj-profile-label">{{ __('Emri') }}</label>
                        <p class="gj-profile-value">{{ Auth::user()->name }}</p>
                    </div>
                    <div class="col-sm-6">
                        <label class="gj-profile-label">{{ __('Email') }}</label>
                        <p class="gj-profile-value">{{ Auth::user()->email }}</p>
                    </div>
                    <div class="col-sm-6">
                        <label class="gj-profile-label">{{ __('Roli') }}</label>
                        <p class="gj-profile-value">
                            @if(Auth::user()->isAdmin())
                                <span class="badge" style="background:var(--gj-orange);">{{ __('Administrator') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('Klient') }}</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <label class="gj-profile-label">{{ __('Anëtar që nga') }}</label>
                        <p class="gj-profile-value">{{ Auth::user()->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                <hr class="gj-info-divider">

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('orders.index') }}" class="gj-btn-outline-sm">
                        <i class="bi bi-box-seam me-1"></i>{{ __('Porositë e mia') }}
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="gj-btn-outline-sm">
                        <i class="bi bi-heart me-1"></i>{{ __('Lista e dëshirave') }}
                    </a>
                    <a href="{{ route('cart.index') }}" class="gj-btn-outline-sm">
                        <i class="bi bi-bag me-1"></i>{{ __('Shporta') }}
                    </a>
                </div>
            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}" class="mt-3 text-end">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right me-1"></i>{{ __('Çkyçu') }}
                </button>
            </form>

        </div>
    </div>
</div>

@push('styles')
<style>
    .gj-page-icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(255,102,0,0.12);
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

    .gj-info-divider { border-color: var(--gj-border); margin: 24px 0; }

    .gj-profile-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--gj-text-muted, rgba(255,255,255,0.4));
        margin-bottom: 3px;
    }

    .gj-profile-value {
        font-size: 0.92rem;
        color: var(--gj-text);
        margin-bottom: 0;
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
</style>
@endpush

@endsection
