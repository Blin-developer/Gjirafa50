@extends('layouts.app')

@section('title', __('Rikupëro Fjalëkalimin') . ' - gjirafa50')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-lg-5 col-md-7 col-sm-10 col-12">
        <div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">

            {{-- Orange Brand bar --}}
            <div style="height:4px; background:var(--gj-orange);"></div>

            <div class="card-body p-4 p-sm-5">
                <div class="text-center mb-4">
                    <span class="gj-logo-text" style="font-size:2.2rem;">gjirafa<span>50</span></span>
                    <p class="text-muted mt-2" style="font-size:0.85rem;">{{ __('Shkruani e-mail adresën tuaj dhe do t’ju dërgojmë një link për rikuperimin e fjalëkalimit.') }}</p>
                </div>

                @if(session('success'))
                    <div class="alert gj-alert gj-alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST" class="needs-spinner" novalidate>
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
                            @enderror
                        </div>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="gj-btn-primary w-100 mb-3" style="height:44px; border-radius:8px; font-size:0.9rem;">
                        <i class="bi bi-send me-2"></i>{{ __('Dërgo linkun e rikuperimit') }}
                    </button>

                    <div class="text-center">
                        <a href="{{ route('login') }}" style="font-size:0.82rem; color:var(--gj-orange); text-decoration:none;">
                            <i class="bi bi-arrow-left me-1"></i>{{ __('Kthehu tek kyçja') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
