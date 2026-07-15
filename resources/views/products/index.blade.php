@extends('layouts.app')

@section('title', __('Katalogu i Produkteve') . ' - gjirafa50')

@section('content')

{{-- Page Header --}}
<div class="gj-section-header mb-3">
    <div class="d-flex align-items-center flex-wrap gap-2">
        <h1 class="gj-section-title">
            {{ __('Të rekomanduara') }}
        </h1>
        <span class="gj-count-badge">{{ $products->total() }} {{ __('produkte') }}</span>
    </div>
</div>


<div id="product-grid-container">
    @include('products.partials.grid')
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content border-0" style="border-radius:12px; overflow:hidden; box-shadow:0 12px 40px rgba(0,0,0,0.15);">
            <div class="modal-body text-center p-4 pt-5">
                <div class="mb-3">
                    <span style="width:60px;height:60px;background:#fff3ec;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size:1.7rem;color:#c4360c;"></i>
                    </span>
                </div>
                <h5 class="fw-bold mb-2">{{ __('Fshij produktin?') }}</h5>
                <p class="text-muted mb-1" style="font-size:0.88rem;">{{ __('A jeni të sigurt që doni të fshini') }}</p>
                <p class="fw-bold mb-3" id="deleteProductName" style="font-size:0.9rem;color:#1a1a1a;"></p>
                <p class="text-danger" style="font-size:0.78rem;"><i class="bi bi-info-circle me-1"></i>{{ __('Ky veprim nuk mund të zhbëhet.') }}</p>
            </div>
            <div class="modal-footer border-0 bg-light justify-content-center gap-2 pb-4">
                <button type="button" class="btn btn-secondary px-4 py-2" style="border-radius:8px;font-weight:600;" data-bs-dismiss="modal">{{ __('Anulo') }}</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4 py-2" style="border-radius:8px;font-weight:600;">
                        <i class="bi bi-trash me-1"></i>{{ __('Po, fshije') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (e) {
        const btn = e.relatedTarget;
        document.getElementById('deleteForm').setAttribute('action', btn.dataset.action);
        document.getElementById('deleteProductName').textContent = '"' + btn.dataset.name + '"';
    });

    document.addEventListener('DOMContentLoaded', function () {
        const headerSearchInputs = document.querySelectorAll('.gj-search-input');
        const headerSearchForms = document.querySelectorAll('.gj-search-form');
        const productGridContainer = document.querySelector('#product-grid-container');
        const countBadge = document.querySelector('.gj-count-badge');

        let debounceTimer;

        function performSearch(forcedBadge = null) {
            let searchValue = '';
            headerSearchInputs.forEach(input => {
                if (input.value) searchValue = input.value;
            });

            const currentUrlParams = new URLSearchParams(window.location.search);
            let badgeValue = currentUrlParams.get('badge') || '';
            if (forcedBadge !== null) {
                badgeValue = forcedBadge; 
            }

            const params = new URLSearchParams();
            if (searchValue) params.append('search', searchValue);
            if (badgeValue) params.append('badge', badgeValue);

            if (productGridContainer) {
                productGridContainer.style.opacity = '0.5';
                productGridContainer.style.pointerEvents = 'none';
                productGridContainer.style.transition = 'opacity 0.2s';
            }

            fetch(`/products/search?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (productGridContainer) {
                    productGridContainer.innerHTML = data.html;
                    productGridContainer.style.opacity = '1';
                    productGridContainer.style.pointerEvents = 'auto';
                }
                if (countBadge) {
                    countBadge.textContent = `${data.count} ` + {{ Js::from(__('produkte')) }};
                }
                const newUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
                window.history.replaceState({ path: newUrl }, '', newUrl);
            })
            .catch(error => {
                console.error('Error fetching search results:', error);
                if (productGridContainer) {
                    productGridContainer.style.opacity = '1';
                    productGridContainer.style.pointerEvents = 'auto';
                }
            });
        }

        function debouncedSearch() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => performSearch(), 300);
        }

        // Synchronize all search inputs (mobile & desktop)
        headerSearchInputs.forEach(input => {
            input.addEventListener('input', function(e) {
                headerSearchInputs.forEach(otherInput => {
                    if (otherInput !== input) otherInput.value = e.target.value;
                });
                debouncedSearch();
            });
        });

        // Intercept active filter removals dynamically
        document.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('.active-filter-remove');
            if (removeBtn) {
                e.preventDefault();
                const type = removeBtn.getAttribute('data-type');
                let forceBadge = null;
                
                if (type === 'search') {
                    headerSearchInputs.forEach(input => input.value = '');
                } else if (type === 'badge') {
                    forceBadge = '';
                }
                performSearch(forceBadge);
            }

            const clearAllBtn = e.target.closest('.active-filter-clear-all');
            if (clearAllBtn) {
                e.preventDefault();
                headerSearchInputs.forEach(input => input.value = '');
                performSearch('');
            }
        });

        // Intercept form submissions to prevent reload
        headerSearchForms.forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                performSearch();
            });
        });
    });
</script>
@endsection
