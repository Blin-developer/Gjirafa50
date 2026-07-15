@extends('layouts.app')

@section('title', __('Kushtet e Përdorimit — gjirafa50'))

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="gj-page-icon-wrap">
                    <i class="bi bi-file-text"></i>
                </div>
                <div>
                    <h1 class="gj-section-title mb-1">{{ __('Kushtet e Përdorimit') }}</h1>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">{{ __('Përditësuar: Janar 2025') }}</p>
                </div>
            </div>

            <div class="gj-info-card">
                <h5 class="gj-info-section-title">{{ __('Pranueshmëria') }}</h5>
                <p class="gj-info-text">
                    {{ __('Duke përdorur platfomën Gjirafa50, ju pranoni kushtet e mëposhtme. Nëse nuk pajtoheni me këto kushte, ju lutemi mos e përdorni platformën tonë.') }}
                </p>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Llogaritë e përdoruesve') }}</h5>
                <p class="gj-info-text">
                    {{ __('Për të bërë blerje, duhet të krijoni një llogari me informacione të sakta. Jeni përgjegjës për ruajtjen e konfidencialitetit të fjalëkalimit tuaj dhe çdo aktivitet nën llogarinë tuaj.') }}
                </p>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Porositë dhe çmimet') }}</h5>
                <ul class="gj-info-list">
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Çmimet janë në Euro (€) dhe përfshijnë TVSH-në') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Gjirafa50 rezervon të drejtën të ndryshojë çmimet pa njoftim paraprak') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Porosia konsiderohet e konfirmuar pasi të merrni email konfirmimi') }}</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>{{ __('Anulimi i porosisë është i mundur brenda 2 orësh') }}</li>
                </ul>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Kthimet dhe rimbursimet') }}</h5>
                <p class="gj-info-text">
                    {{ __('Keni të drejtë të ktheni produktin brenda 14 ditësh nga data e pranimit, me kusht që produkti të jetë në gjendjen origjinale dhe me paketimin e plotë. Rimbursimet procesohen brenda 5-7 ditësh pune.') }}
                </p>

                <hr class="gj-info-divider">

                <h5 class="gj-info-section-title">{{ __('Pronësia intelektuale') }}</h5>
                <p class="gj-info-text">
                    {{ __('I gjithë përmbajtja e platformës, përfshirë logon, dizajnin, tekstet dhe imazhet, janë pronë e Gjirafa50 dhe mbrohen nga ligjet e pronësisë intelektuale.') }}
                </p>

                <div class="gj-info-card mt-3" style="background:rgba(255,255,255,0.02); padding:16px 20px;">
                    <p class="gj-info-text" style="font-size:0.84rem;">
                        <i class="bi bi-info-circle me-2" style="color:var(--gj-orange);"></i>
                        {{ __('Këto kushte mund të përditësohen herë pas here. Ju rekomandojmë t\'i rishikoni rregullisht.') }}
                    </p>
                </div>
            </div>

            <div class="gj-info-contact-bar mt-4">
                <i class="bi bi-envelope me-2"></i>
                {{ __('Keni pyetje ligjore? Na shkruani te') }}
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
