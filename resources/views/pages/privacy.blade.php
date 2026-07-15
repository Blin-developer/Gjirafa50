@extends('layouts.app')

@section('title', __('Politika e Privatësisë — gjirafa50'))

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="gj-page-icon-wrap">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <div>
                    <h1 class="gj-section-title mb-1">{{ __('Politika e Privatësisë') }}</h1>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">{{ __('Përditësuar: Janar 2025') }}</p>
                </div>
            </div>

            <div class="gj-info-card">
                <h5 class="gj-info-section-title">{{ __('Të dhënat që mbledhim') }}</h5>
                <p class="gj-info-text">
                    {{ __('Gjatë përdorimit të platformës sonë, mund të mbledhim informacione si: emrin, email-in, adresën e dërgimit, numrin e telefonit dhe historinë e blerjeve. Këto të dhëna përdoren vetëm për të procesuar porositë dhe për të përmirësuar shërbimin tonë.') }}
                </p>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Si i përdorim të dhënat') }}</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Procesimi dhe dërgimi i porosive') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Komunikimi lidhur me porositë tuaja') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Përmirësimi i përvojës së përdoruesit') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Dërgimi i njoftimeve për oferta (me pëlqimin tuaj)') }}</li>
                </ul>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Mbrojtja e të dhënave') }}</h5>
                <p class="gj-info-text">
                    {{ __('Përdorim masa të avancuara sigurie, përfshirë enkriptimin SSL, për të mbrojtur të dhënat tuaja personale. Nuk i shesim, tregëtojmë ose ndajmë informacionet tuaja me palë të treta pa pëlqimin tuaj.') }}
                </p>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Cookies') }}</h5>
                <p class="gj-info-text">
                    {{ __('Platforma jonë përdor cookies për të përmirësuar përvojën tuaj të shfletimit, për të mbajtur mend preferencat tuaja dhe për të ofruar përmbajtje të personalizuar. Mund t\'i menaxhoni cookies përmes cilësimeve të shfletuesit tuaj.') }}
                </p>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Të drejtat tuaja') }}</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-person-check me-2"></i>{{ __('Të drejtën për të aksesuar të dhënat tuaja personale') }}</li>
                    <li><i class="bi bi-pencil-square me-2"></i>{{ __('Të drejtën për të korrigjuar të dhënat e pasakta') }}</li>
                    <li><i class="bi bi-trash me-2"></i>{{ __('Të drejtën për të kërkuar fshirjen e të dhënave') }}</li>
                    <li><i class="bi bi-x-circle me-2"></i>{{ __('Të drejtën për të tërhequr pëlqimin në çdo kohë') }}</li>
                </ul>

                <div class="gj-info-card mt-3" style="background:rgba(255,255,255,0.02); padding:16px 20px;">
                    <p class="gj-info-text" style="font-size:0.84rem;">
                        <i class="bi bi-shield-check me-2" style="color:var(--gj-orange);"></i>
                        <strong>{{ __('Angazhimi ynë:') }}</strong> {{ __('Privatësia juaj është prioriteti ynë. Gjirafa50 respekton të gjitha ligjet në fuqi për mbrojtjen e të dhënave personale.') }}
                    </p>
                </div>
            </div>

            <div class="gj-info-contact-bar mt-4">
                <i class="bi bi-envelope me-2"></i>
                {{ __('Keni pyetje për privatësinë? Na shkruani te') }}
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
