{{-- Active Filter Labels --}}
@if(request('search') || request('badge'))
    <div class="d-flex align-items-center gap-2 mb-3 flex-wrap" id="active-filters-container">
        <small class="text-muted fw-semibold">{{ __('Filtrat aktiv:') }}</small>
        @if(request('search'))
            <span class="badge rounded-pill" style="background:#fff3ec; color:#c4360c; font-size:0.78rem; font-weight:600; padding:5px 12px;">
                {{ __('Kërkimi:') }} "{{ request('search') }}"
                <a href="{{ route('products.index', array_merge(request()->except('search'), ['badge' => request('badge')])) }}" 
                   class="ms-1 text-inherit text-decoration-none active-filter-remove" 
                   data-type="search" 
                   style="color:inherit">×</a>
            </span>
        @endif
        @if(request('badge'))
            <span class="badge rounded-pill" style="background:#fff3ec; color:#c4360c; font-size:0.78rem; font-weight:600; padding:5px 12px;">
                {{ __('Kategoria:') }} {{ request('badge') }}
                <a href="{{ route('products.index', array_merge(request()->except('badge'), ['search' => request('search')])) }}" 
                   class="ms-1 text-decoration-none active-filter-remove" 
                   data-type="badge" 
                   style="color:inherit">×</a>
            </span>
        @endif
    </div>
@endif

{{-- Products Grid --}}
@if($products->isEmpty())
    {{-- Empty State --}}
    <div class="gj-empty">
        <i class="bi bi-bag-x"></i>
        <h4>{{ __('Nuk u gjet asnjë produkt') }}</h4>
        <p class="mx-auto" style="max-width:420px;">
            {{ __('Nuk kemi gjetur produkte që përputhen me kërkimin tuaj. Provoni të ndryshoni filtrat') }}{{ Auth::check() && Auth::user()->isAdmin() ? __(' ose shtoni produkte të reja.') : '.' }}
        </p>
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            @if(request('search') || request('badge'))
                <a href="{{ route('products.index') }}" class="gj-btn-filter active-filter-clear-all" style="text-decoration:none;padding:9px 20px;">
                    <i class="bi bi-arrow-left me-1"></i>{{ __('Pastro filtrat') }}
                </a>
            @endif
            @if(Auth::check() && Auth::user()->isAdmin())
                <a href="{{ route('products.create') }}" class="gj-btn-add" style="padding:9px 20px;">
                    <i class="bi bi-plus-lg me-1"></i>{{ __('Shto produkt') }}
                </a>
            @endif
        </div>
    </div>

@else

    <div class="row g-3 mb-4">
        @foreach($products as $product)
            <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6">
                <div class="gj-product-card">

                    {{-- Image Wrapper (clickable) --}}
                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                        <div class="gj-product-img-wrap">

                            {{-- Badge --}}
                            @if($product->badge)
                                <span class="gj-badge-pill badge-{{ $product->badge }}">{{ $product->badge }}</span>
                            @endif

                            {{-- Discount Chip --}}
                            @if($product->discount_percentage > 0)
                                <span class="gj-discount-chip">-{{ $product->discount_percentage }}%</span>
                            @endif

                            {{-- Image --}}
                            @if($product->image_path)
                                <img
                                    src="{{ asset('storage/' . $product->image_path) }}"
                                    alt="{{ $product->translated_name }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="gj-no-img">
                                    <i class="bi bi-image"></i>
                                    <span>{{ __('Pa foto') }}</span>
                                </div>
                            @endif

                            {{-- Wishlist Toggle Button --}}
                            <form action="{{ route('wishlist.toggle', $product) }}" method="POST"
                                  style="position:absolute;bottom:10px;right:10px;z-index:10;"
                                  onclick="event.stopPropagation();">
                                @csrf
                                <button type="submit"
                                        class="btn btn-sm"
                                        title="{{ __('Të preferuarat') }}"
                                        style="width:32px;height:32px;padding:0;border-radius:50%;background:rgba(255,255,255,0.9);border:1px solid #e8e8e8;display:flex;align-items:center;justify-content:center;font-size:0.95rem;color:{{ in_array($product->id, session('wishlist', [])) ? 'var(--gj-orange)' : '#888' }};box-shadow:0 1px 4px rgba(0,0,0,0.1);transition:all 0.2s ease;">
                                    <i class="bi bi-heart{{ in_array($product->id, session('wishlist', [])) ? '-fill' : '' }}"></i>
                                </button>
                            </form>
                        </div>
                    </a>

                    {{-- Card Body --}}
                    <div class="gj-card-body">
                        <a href="{{ route('products.show', $product) }}"
                           class="text-decoration-none">
                            <p class="gj-product-name" title="{{ $product->translated_name }}"
                               style="color:var(--gj-text);">{{ $product->translated_name }}</p>
                        </a>

                        <div class="gj-prices">
                            @if($product->discount_percentage > 0)
                                <span class="gj-price-main">{{ number_format($product->discounted_price, 2) }} €</span>
                                <span class="gj-price-old">{{ number_format($product->regular_price, 2) }} €</span>
                            @else
                                <span class="gj-price-only">{{ number_format($product->regular_price, 2) }} €</span>
                            @endif
                        </div>

                        {{-- Add to Cart --}}
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="gj-btn-primary w-100" style="padding:6px 0;font-size:0.78rem;border-radius:6px;">
                                <i class="bi bi-bag-plus me-1"></i>{{ __('Shto në shportë') }}
                            </button>
                        </form>

                        {{-- Actions for Admin only --}}
                        @if(Auth::check() && Auth::user()->isAdmin())
                            <div class="gj-card-actions">
                                <a href="{{ route('products.edit', $product) }}" class="gj-act-edit">
                                    <i class="bi bi-pencil"></i> {{ __('Edito') }}
                                </a>
                                <button
                                    class="gj-act-delete"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-action="{{ route('products.destroy', $product) }}"
                                    data-name="{{ $product->translated_name }}"
                                >
                                    <i class="bi bi-trash"></i> {{ __('Fshij') }}
                                </button>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    {{-- Load More / Pagination --}}
    @if(!request()->filled('search') && $products instanceof \Illuminate\Contracts\Pagination\Paginator && $products->hasPages())
        <div class="d-flex justify-content-center mt-2 mb-4" id="pagination-container">
            {{ $products->links() }}
        </div>
    @endif

@endif
