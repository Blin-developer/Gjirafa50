@extends('layouts.app')

@section('title', __('Verifikimi me Dy Faktorë (2FA)') . ' - gjirafa50')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-lg-5 col-md-7 col-sm-10 col-12">
        <div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">

            <div style="height:4px; background:var(--gj-orange);"></div>

            <div class="card-body p-4 p-sm-5">
                <div class="text-center mb-4">
                    <div style="width:60px;height:60px;border-radius:50%;background:#fff3ec;display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">
                        <i class="bi bi-shield-lock-fill" style="font-size:1.8rem;color:var(--gj-orange);"></i>
                    </div>
                    <span class="d-block gj-logo-text" style="font-size:2rem;">gjirafa<span>50</span></span>
                    <p class="text-muted mt-2 mb-0" style="font-size:0.85rem;">{{ __('Verifikimi me Dy Faktorë (2FA)') }}</p>
                    <p class="text-muted" style="font-size:0.82rem;">{{ __('Kodi 6-shifror u dërgua në e-mailin tuaj. Ai skadon pas 15 minutave.') }}</p>
                </div>

                @if(session('info'))
                    <div class="alert gj-alert gj-alert-success mb-3" role="alert">
                        <i class="bi bi-envelope-check-fill fs-5"></i>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                <form action="{{ route('admin.2fa.verify') }}" method="POST" novalidate>
                    @csrf

                    {{-- Code input --}}
                    <div class="mb-4">
                        <label for="code" class="form-label fw-semibold" style="font-size:0.85rem;">{{ __('Kodi i Sigurisë') }} <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="code"
                            id="code"
                            class="form-control text-center @error('code') is-invalid @enderror"
                            placeholder="• • • • • •"
                            maxlength="6"
                            inputmode="numeric"
                            pattern="[0-9]{6}"
                            autocomplete="one-time-code"
                            autofocus
                            style="font-size:2rem; font-weight:800; letter-spacing:10px; height:64px; border-radius:10px;"
                            value="{{ old('code') }}"
                            required
                        >
                        @error('code')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="gj-btn-primary w-100 mb-3" style="height:46px; border-radius:8px; font-size:0.92rem;">
                        <i class="bi bi-shield-check me-2"></i>{{ __('Verifiko Kodin') }}
                    </button>

                    <div class="text-center">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link text-muted p-0" style="font-size:0.82rem; text-decoration:none;">
                                <i class="bi bi-box-arrow-right me-1"></i>{{ __('Çkyçuni') }}
                            </button>
                        </form>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Auto-format: only allow digits
    const codeInput = document.getElementById('code');
    if (codeInput) {
        codeInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
        });
    }
</script>
@endsection

@endsection
