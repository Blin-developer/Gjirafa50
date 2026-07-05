@extends('layouts.app')

@section('title', __('Regjistrohu') . ' - gjirafa50')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-lg-5 col-md-7 col-sm-10 col-12">
        <div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">
            
            {{-- Orange Brand bar --}}
            <div style="height:4px; background:var(--gj-orange);"></div>
            
            <div class="card-body p-4 p-sm-5">
                <div class="text-center mb-4">
                    <span class="gj-logo-text" style="font-size:2.2rem;">gjirafa<span>50</span></span>
                    <p class="text-muted mt-2" style="font-size:0.85rem;">{{ __('Krijoni një llogari të re falas.') }}</p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="needs-validation needs-spinner" novalidate>
                    @csrf

                    {{-- Name --}}
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Emri dhe Mbiemri') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-person text-muted"></i></span>
                            <input 
                                type="text" 
                                name="name" 
                                id="name" 
                                class="form-control border-start-0 ps-0 @error('name') is-invalid @enderror" 
                                placeholder="{{ __('p.sh. Filan Fisteku') }}" 
                                value="{{ old('name') }}" 
                                required
                                style="font-size:0.88rem; height:42px;"
                            >
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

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
                            @enderror
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Fjalëkalimi') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted"></i></span>
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                                class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" 
                                placeholder="{{ __('Së paku 8 karaktere') }}" 
                                required
                                style="font-size:0.88rem; height:42px;"
                            >
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Konfirmo Fjalëkalimin') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-shield-lock text-muted"></i></span>
                            <input 
                                type="password" 
                                name="password_confirmation" 
                                id="password_confirmation" 
                                class="form-control border-start-0 ps-0" 
                                placeholder="{{ __('Rishkruani fjalëkalimin') }}" 
                                required
                                style="font-size:0.88rem; height:42px;"
                            >
                        </div>
                    </div>

                    {{-- Register as Admin Checkbox --}}
                    <div class="mb-4 form-check">
                        <input type="checkbox" name="is_admin" id="is_admin" class="form-check-input" style="cursor:pointer;" value="1">
                        <label class="form-check-label text-muted" for="is_admin" style="font-size:0.82rem; cursor:pointer; user-select:none;">
                            {{ __('Regjistrohu si Administrator (Admin)') }}
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="gj-btn-primary w-100 py-2.5 mb-3" style="font-size:0.9rem; font-weight:700; height:44px; border-radius:8px;">
                        {{ __('Regjistrohu') }}
                    </button>
                    
                    <div class="text-center mt-4 pt-3 border-top" style="font-size:0.84rem;">
                        <span class="text-muted">{{ __('Keni llogari?') }}</span>
                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none ms-1" style="color:var(--gj-orange);">
                            {{ __('Kyçu këtu') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
