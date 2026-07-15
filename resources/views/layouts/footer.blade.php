{{-- ═══════════════════════════════════════════
     GJIRAFA50 FOOTER PARTIAL
     resources/views/layouts/footer.blade.php
═══════════════════════════════════════════ --}}

<footer class="gj-footer" role="contentinfo">
    <div class="container">

        {{-- Top divider --}}
        <div class="gj-footer-top-border"></div>

        <div class="row g-4 py-5">

            {{-- ── Brand Column ───────────────────── --}}
            <div class="col-lg-3 col-md-6 col-12">
                <a href="{{ route('products.index') }}" class="gj-footer-logo" aria-label="Gjirafa50 - Kthehu në faqen kryesore">
                    gjirafa<span>50</span>
                </a>
                <p class="gj-footer-tagline mt-3">
                    {{ __('Rri i lidhur me Gjirafa50.') }}<br>
                    {{ __('Dyqani online më i madh në Kosovë.') }}
                </p>
                <p class="gj-footer-features mt-2">
                    <span><i class="bi bi-shield-check me-1"></i>{{ __('Blerje të sigurta') }}</span>
                    <span><i class="bi bi-truck me-1"></i>{{ __('Dërgim falas') }}</span>
                </p>
                <div class="gj-footer-social mt-3" aria-label="Rrjetet sociale">
                    <a href="https://www.facebook.com/gjirafa50" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="{{ __('Facebook') }}">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://www.instagram.com/gjirafa50" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="{{ __('Instagram') }}">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://twitter.com/gjirafa50" target="_blank" rel="noopener noreferrer" aria-label="Twitter / X" title="Twitter / X">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                    <a href="https://www.tiktok.com/@gjirafa50" target="_blank" rel="noopener noreferrer" aria-label="TikTok" title="TikTok">
                        <i class="bi bi-tiktok"></i>
                    </a>
                    <a href="https://www.youtube.com/@gjirafa50" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                </div>
            </div>

            {{-- ── Llogaria ────────────────────────── --}}
            <div class="col-lg-2 col-md-3 col-6">
                <h6 class="gj-footer-heading">{{ __('Llogaria') }}</h6>
                <ul class="gj-footer-links">
                    <li>
                        <a href="{{ route('cart.index') }}">
                            <i class="bi bi-bag me-1"></i>{{ __('Shporta ime') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ auth()->check() ? route('orders.index') : route('login') }}">
                            <i class="bi bi-box-seam me-1"></i>{{ __('Porositë') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('wishlist.index') }}">
                            <i class="bi bi-heart me-1"></i>{{ __('Lista e dëshirave') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ auth()->check() ? route('profile.show') : route('login') }}">
                            <i class="bi bi-person me-1"></i>{{ __('Llogaria ime') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- ── Pyetje të shpeshta ──────────────── --}}
            <div class="col-lg-2 col-md-3 col-6">
                <h6 class="gj-footer-heading">{{ __('Pyetje të shpeshta') }}</h6>
                <ul class="gj-footer-links">
                    <li><a href="{{ route('page.about') }}">{{ __('Për Gjirafa50') }}</a></li>
                    <li><a href="{{ route('page.payments') }}">{{ __('Pagesat') }}</a></li>
                    <li><a href="{{ route('page.technical') }}">{{ __('Çështje teknike') }}</a></li>
                    <li><a href="{{ route('page.transport') }}">{{ __('Transporti') }}</a></li>
                    <li><a href="{{ route('page.orders-faq') }}">{{ __('Porositë') }}</a></li>
                </ul>
            </div>

            {{-- ── Ligjore ─────────────────────────── --}}
            <div class="col-lg-2 col-md-3 col-6">
                <h6 class="gj-footer-heading">{{ __('Ligjore') }}</h6>
                <ul class="gj-footer-links">
                    <li><a href="{{ route('page.terms') }}">{{ __('Kushtet e Përdorimit') }}</a></li>
                    <li><a href="{{ route('page.best-price') }}">{{ __('Çmimi më i mirë') }}</a></li>
                    <li><a href="{{ route('page.privacy') }}">{{ __('Politika e Privatësisë') }}</a></li>
                </ul>
            </div>

            {{-- ── Kontakti ─────────────────────────── --}}
            <div class="col-lg-3 col-md-3 col-6">
                <h6 class="gj-footer-heading">{{ __('Kontakti') }}</h6>
                <ul class="gj-footer-links gj-footer-contact">
                    <li>
                        <a href="mailto:contact@gjirafa50.com">
                            <i class="bi bi-envelope me-2"></i>contact@gjirafa50.com
                        </a>
                    </li>
                    <li>
                        <a href="tel:+38338616161">
                            <i class="bi bi-telephone me-2"></i>+383 38 616 161
                        </a>
                    </li>
                    <li class="gj-footer-address">
                        <a href="https://www.google.com/maps/search/Magjistralja+Prishtinë–Ferizaj+km+6,+Kosovo" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-geo-alt me-2"></i>
                            <span>{{ __('Magjistralja Prishtinë–Ferizaj, km 6-të, Kosovë') }}</span>
                        </a>
                    </li>
                </ul>
            </div>

        </div>{{-- /.row --}}

        {{-- ── Bottom copyright bar ──────────────── --}}
        <div class="gj-footer-bottom">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <p class="gj-footer-copy">
                    &copy; {{ date('Y') }} gjirafa<span class="gj-footer-copy-accent">50</span>
                    &mdash; {{ __('Të gjitha të drejtat e rezervuara') }}
                </p>
            </div>
        </div>

    </div>{{-- /.container --}}
</footer>
