@extends('layouts.app')

@section('title', __('Ndrysho Fjalëkalimin') . ' - gjirafa50')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-lg-5 col-md-7 col-sm-10 col-12">
        <div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">

            <div style="height:4px; background:var(--gj-orange);"></div>

            <div class="card-body p-4 p-sm-5">
                <div class="text-center mb-4">
                    <span class="gj-logo-text" style="font-size:2.2rem;">gjirafa<span>50</span></span>
                    <p class="text-muted mt-2" style="font-size:0.85rem;">{{ __('Vendosni fjalëkalimin tuaj të ri.') }}</p>
                </div>

                <form action="{{ route('password.update') }}" method="POST" class="needs-spinner" novalidate>
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email }}">

                    {{-- New Password --}}
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Fjalëkalimi i Ri') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted"></i></span>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror"
                                placeholder="{{ __('Fjalëkalimi i ri (min. 8 karaktere)') }}"
                                required
                                style="font-size:0.88rem; height:42px;"
                            >
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Konfirmo Fjalëkalimin') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock-fill text-muted"></i></span>
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control border-start-0 ps-0"
                                placeholder="{{ __('Përsëritni fjalëkalimin') }}"
                                required
                                style="font-size:0.88rem; height:42px;"
                            >
                        </div>
                    </div>

                    @error('email')
                        <div class="alert alert-danger" style="font-size:0.82rem;">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="gj-btn-primary w-100 mb-3" style="height:44px; border-radius:8px; font-size:0.9rem;">
                        <i class="bi bi-check-lg me-2"></i>{{ __('Ndrysho Fjalëkalimin') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
