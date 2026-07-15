@extends('layouts.app')

@section('title', __('Kyçu') . ' - gjirafa50')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-lg-5 col-md-7 col-sm-10 col-12">
        <div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">
            
            {{-- Orange Brand bar --}}
            <div style="height:4px; background:var(--gj-orange);"></div>
            
            <div class="card-body p-4 p-sm-5">
                <div class="text-center mb-4">
                    <span class="gj-logo-text" style="font-size:2.2rem;">gjirafa<span>50</span></span>
                    <p class="text-muted mt-2" style="font-size:0.85rem;">{{ __('Mirësevini! Kyçu në llogarinë tuaj.') }}</p>
                </div>

                @if(session('success'))
                    <div class="alert gj-alert gj-alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('verification_url'))
                    <div class="alert alert-warning border-0 shadow-sm p-3 mb-4" style="border-radius:10px; background:#fff8e6; color:#856404;">
                        <div class="d-flex gap-2 align-items-start text-start">
                            <i class="bi bi-info-circle-fill fs-5 mt-0.5" style="color:#b27d12;"></i>
                            <div>
                                <strong style="font-size:0.85rem; display:block;">{{ __('Projekt Universitar (Ambient Lokal):') }}</strong>
                                <p class="mb-2 mt-1" style="font-size:0.8rem; line-height:1.4;">
                                    {{ __('Meqenëse jemi në ambient lokal dhe dërgimi i emaileve SMTP mund të ketë vonesa ose të bllokohet nga Google, mund ta verifikoni llogarinë direkt duke klikuar butonin e mëposhtëm:') }}
                                </p>
                                <a href="{{ session('verification_url') }}" class="btn btn-sm fw-bold border-0" style="background:#e09d12; color:#fff; border-radius:6px; font-size:0.78rem; padding:6px 14px;">
                                    ✓ {{ __('Verifiko Llogarinë Tani') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="needs-validation needs-spinner" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('E-mail Adresa') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" 
                                placeholder="{{ __('p.sh. emri@shembull.com') }}" 
                                value="{{ old('email') }}" 
                                required
                                style="font-size:0.88rem; height:42px;"
                            >
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @if(str_contains($message, 'verifikoni') || session('unverified_email'))
                                    <div class="mt-2 text-start w-100">
                                        <button type="submit" form="resendForm" class="btn btn-link p-0 fw-semibold text-decoration-none" style="color:var(--gj-orange); font-size:0.8rem; border:none; background:none;">
                                            <i class="bi bi-envelope-open me-1"></i> {{ __('Nuk ju erdhi emaili? Kliko këtu për ta ridërguar verifikimin') }}
                                        </button>
                                    </div>
                                @endif
                            @enderror
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <label for="password" class="form-label fw-semibold mb-0" style="font-size:0.85rem;">{{ __('Fjalëkalimi') }}</label>
                            <a href="{{ route('password.request') }}" class="text-decoration-none" style="font-size:0.78rem; color:var(--gj-orange);">{{ __('Keni harruar fjalëkalimin?') }}</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted"></i></span>
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                                class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" 
                                placeholder="{{ __('Shkruani fjalëkalimin') }}" 
                                required
                                style="font-size:0.88rem; height:42px;"
                            >
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Remember Me --}}
                    <div class="mb-4 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input" style="cursor:pointer;">
                        <label class="form-check-label text-muted" for="remember" style="font-size:0.82rem; cursor:pointer; user-select:none;">
                            {{ __('Më mbaj mend në këtë pajisje') }}
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="gj-btn-primary w-100 py-2.5 mb-3" style="font-size:0.9rem; font-weight:700; height:44px; border-radius:8px;">
                        {{ __('Kyçu') }}
                    </button>
                    
                    <div class="text-center mt-4 pt-3 border-top" style="font-size:0.84rem;">
                        <span class="text-muted">{{ __('Nuk keni llogari?') }}</span>
                        <a href="{{ route('register') }}" class="fw-bold text-decoration-none ms-1" style="color:var(--gj-orange);">
                            {{ __('Regjistrohu këtu') }}
                        </a>
                    </div>
                </form>

                {{-- Hidden Resend Form --}}
                <form id="resendForm" action="{{ route('verification.resend') }}" method="POST" style="display:none;">
                    @csrf
                    <input type="hidden" name="email" value="{{ session('unverified_email') ?? old('email') }}">
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
