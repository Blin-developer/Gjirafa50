<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('Gjirafa - Dyqani online më i madh në Kosovë'))</title>
    
    <!-- SEO: hreflang tags for localization -->
    <link rel="alternate" hreflang="sq" href="{{ url()->current() }}?lang=sq" />
    <link rel="alternate" hreflang="en" href="{{ url()->current() }}?lang=en" />
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}" />
    <meta name="description" content="Gjirafa Product Management System - Sistemi i menaxhimit të produkteve.">
    <script>
        window.GJTranslations = {
            loading: @js(__('Loading...')),
            themeLight: @js(__('Light')),
            themeDark: @js(__('Dark')),
            themeToggleAria: @js(__('Change theme'))
        };

        (function() {
            let savedTheme = localStorage.getItem('theme');
            if (!savedTheme) {
                savedTheme = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --gj-orange:      #FF6200;
            --gj-orange-dark: #e05500;
            --gj-orange-bg:   #fff3ec;
            --gj-dark:        #111111;
            --gj-footer-bg:   #1a1a1a;
            --gj-radius:      8px;
            --gj-transition:  all 0.2s ease;

            /* Theme specific variables (Light Mode default) */
            --gj-bg:          #f5f5f5;
            --gj-text:        #1a1a1a;
            --gj-text-muted:  #777777;
            --gj-border:      #e8e8e8;
            --gj-grey-bg:     #f5f5f5;
            --gj-card-bg:     #ffffff;
            --gj-header-bg:   #ffffff;
            --gj-subnav-bg:   #ffffff;
            --gj-input-bg:    #ffffff;
            
            /* Alert specific colors */
            --gj-alert-success-bg: #edfbf2;
            --gj-alert-success-text: #0a6e35;
            --gj-alert-success-border: #22c55e;
            --gj-alert-error-bg: #fff3ec;
            --gj-alert-error-text: #c4360c;
            --gj-alert-error-border: var(--gj-orange);
            
            /* Buttons */
            --gj-btn-filter-bg: var(--gj-dark);
            --gj-btn-filter-hover: #333333;
            --gj-btn-clear-bg: #ffffff;
            --gj-btn-clear-text: var(--gj-text-muted);
            
            /* Product Specifics */
            --gj-product-img-bg: #fafafa;
            --gj-product-img-border: var(--gj-border);
            
            /* Shadows */
            --gj-shadow:      rgba(0,0,0,0.06);
            --gj-card-shadow-hover: rgba(0,0,0,0.10);
            
            /* Dropdown */
            --gj-dropdown-bg: #ffffff;
            --gj-dropdown-hover-bg: #f8f9fa;
        }

        /* Dark Mode variables override (Premium 2026 Style) */
        [data-theme="dark"] {
            --gj-bg:          #0a0a0a;
            --gj-text:        #ededed;
            --gj-text-muted:  #a1a1aa;
            --gj-border:      #27272a;
            --gj-grey-bg:     #121212;
            --gj-card-bg:     #18181b;
            --gj-header-bg:   #09090b;
            --gj-subnav-bg:   #09090b;
            --gj-input-bg:    #27272a;
            
            /* Alert specific colors */
            --gj-alert-success-bg: #064e3b;
            --gj-alert-success-text: #34d399;
            --gj-alert-success-border: #10b981;
            --gj-alert-error-bg: #450a0a;
            --gj-alert-error-text: #f87171;
            --gj-alert-error-border: #ef4444;
            
            /* Buttons */
            --gj-btn-filter-bg: #27272a;
            --gj-btn-filter-hover: #3f3f46;
            --gj-btn-clear-bg: #18181b;
            --gj-btn-clear-text: #a1a1aa;
            
            /* Product Specifics */
            --gj-product-img-bg: #ffffff;
            --gj-product-img-border: #27272a;
            
            /* Shadows */
            --gj-shadow:      rgba(0,0,0,0.5);
            --gj-card-shadow-hover: rgba(0,0,0,0.7);
            
            /* Dropdown */
            --gj-dropdown-bg: #18181b;
            --gj-dropdown-hover-bg: #27272a;
        }

        /* Dark Mode Specific Overrides */
        [data-theme="dark"] .bg-light {
            background-color: #1e1e22 !important;
            border-color: var(--gj-border) !important;
        }

        [data-theme="dark"] .alert-warning {
            background-color: #45300a !important;
            color: #fcd34d !important;
            border-color: #b45309 !important;
        }
        [data-theme="dark"] .alert-warning strong {
            color: #fde68a !important;
        }
        [data-theme="dark"] .alert-warning .bi {
            color: #fbbf24 !important;
        }

        /* Form controls in dark mode */
        [data-theme="dark"] .form-control {
            background-color: var(--gj-input-bg);
            color: var(--gj-text);
            border-color: #3f3f46;
        }
        [data-theme="dark"] .form-control::placeholder {
            color: #71717a;
        }
        [data-theme="dark"] .form-control:focus {
            background-color: #27272a;
            color: var(--gj-text);
            border-color: var(--gj-orange);
            box-shadow: 0 0 0 2px rgba(255, 98, 0, 0.15);
        }
        [data-theme="dark"] .form-label {
            color: var(--gj-text) !important;
        }
        [data-theme="dark"] .form-label .text-danger {
            color: #f87171 !important;
        }

        /* Pagination dark mode */
        [data-theme="dark"] .page-link {
            background-color: var(--gj-card-bg);
            color: var(--gj-text);
            border-color: var(--gj-border);
        }
        [data-theme="dark"] .page-link:hover {
            background-color: #27272a;
            color: var(--gj-orange);
            border-color: #3f3f46;
        }
        [data-theme="dark"] .page-item.active .page-link {
            background-color: var(--gj-orange);
            border-color: var(--gj-orange);
            color: #fff;
        }
        [data-theme="dark"] .page-item.disabled .page-link {
            background-color: #09090b;
            color: #52525b;
            border-color: var(--gj-border);
        }

        /* Pagination Spacing */
        .pagination .page-item {
            margin: 0 2px;
        }
        .pagination .page-item .page-link {
            border-radius: 6px;
            min-width: 36px;
            text-align: center;
        }

        /* Dynamic Live Search Dropdown styles */
        .gj-search-dropdown {
            background-color: var(--gj-card-bg) !important;
            border: 1px solid var(--gj-border) !important;
            box-shadow: 0 10px 25px var(--gj-shadow) !important;
            opacity: 0;
            transform: translateY(-8px);
            transition: opacity 0.2s cubic-bezier(0.16, 1, 0.3, 1), transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
            left: 0;
            right: 0;
        }
        .gj-search-dropdown.show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
        .gj-search-dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            text-decoration: none;
            color: var(--gj-text);
            border-bottom: 1px solid var(--gj-border);
            transition: background-color 0.15s ease, color 0.15s ease;
            cursor: pointer;
        }
        .gj-search-dropdown-item:last-child {
            border-bottom: none;
        }
        .gj-search-dropdown-item:hover,
        .gj-search-dropdown-item.active {
            background-color: var(--gj-grey-bg);
            color: var(--gj-text);
            outline: none;
        }
        .gj-search-dropdown-img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: #ffffff;
            border: 1px solid var(--gj-border);
            border-radius: 6px;
            padding: 3px;
            flex-shrink: 0;
        }
        .gj-search-dropdown-info {
            flex-grow: 1;
            min-width: 0;
        }
        .gj-search-dropdown-name {
            font-size: 0.85rem;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin: 0;
            color: var(--gj-text);
        }
        .gj-search-dropdown-prices {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 3px;
        }
        .gj-search-dropdown-price {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--gj-orange);
        }
        .gj-search-dropdown-old-price {
            font-size: 0.75rem;
            text-decoration: line-through;
            color: var(--gj-text-muted);
        }
        .gj-search-dropdown-badge {
            font-size: 0.62rem;
            font-weight: 800;
            padding: 1px 5px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .gj-search-highlight {
            color: var(--gj-orange);
            font-weight: 700;
            background: transparent;
            padding: 0;
        }
        .gj-search-dropdown-empty {
            padding: 20px;
            text-align: center;
            font-size: 0.85rem;
            color: var(--gj-text-muted);
        }

        * { box-sizing: border-box; }

        /* Smooth theme transitions */
        body, header, nav, main, footer, .card, .gj-info-card, .gj-stat-card, .gj-step-card, input, select, textarea, button, .gj-search-form, .gj-subnav-link, .dropdown-menu, .gj-product-card, .modal-content {
            transition: background-color 0.35s ease, color 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--gj-bg);
            color: var(--gj-text);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        /* ═══════════════════════════════════════
           ANNOUNCEMENT BAR
         ═══════════════════════════════════════ */
        .gj-announce-bar {
            background-color: var(--gj-dark);
            color: rgba(255,255,255,0.85);
            font-size: 0.78rem;
            text-align: center;
            padding: 7px 16px;
            letter-spacing: 0.2px;
        }
        .gj-announce-bar i { color: var(--gj-orange); }

        /* ═══════════════════════════════════════
           MAIN HEADER
         ═══════════════════════════════════════ */
        .gj-header {
            background: var(--gj-header-bg);
            border-bottom: 1px solid var(--gj-border);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 8px var(--gj-shadow);
        }

        .gj-logo {
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .gj-logo-text {
            font-size: 1.7rem;
            font-weight: 800;
            color: var(--gj-text);
            line-height: 1;
            letter-spacing: -1px;
        }

        .gj-logo-text span {
            color: var(--gj-orange);
        }

        /* Search Bar */
        .gj-search-wrapper {
            flex: 1;
            max-width: 580px;
            margin: 0 24px;
        }

        .gj-search-form {
            display: flex;
            align-items: center;
            border: 2px solid var(--gj-border);
            border-radius: 8px;
            overflow: hidden;
            background: var(--gj-input-bg);
            transition: border-color 0.2s;
        }

        .gj-search-form:focus-within {
            border-color: var(--gj-orange);
        }

        .gj-search-input {
            flex: 1;
            border: none;
            outline: none;
            padding: 10px 14px;
            font-size: 0.9rem;
            color: var(--gj-text);
            background: transparent;
        }

        .gj-search-input::placeholder { color: #aaa; }

        .gj-search-btn {
            background: var(--gj-orange);
            border: none;
            color: #fff;
            padding: 10px 18px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.2s;
        }

        .gj-search-btn:hover { background: var(--gj-orange-dark); }

        /* Header Actions */
        .gj-header-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .gj-icon-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: var(--gj-text);
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.65rem;
            font-weight: 600;
            transition: var(--gj-transition);
            white-space: nowrap;
            gap: 2px;
        }

        .gj-icon-btn i { font-size: 1.25rem; }
        .gj-icon-btn:hover { background: var(--gj-grey-bg); color: var(--gj-orange); }

        .gj-btn-add {
            background: var(--gj-orange);
            color: #fff !important;
            border-radius: 8px;
            padding: 9px 16px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: var(--gj-transition);
            white-space: nowrap;
        }

        .gj-btn-add:hover {
            background: var(--gj-orange-dark);
            color: #fff !important;
            transform: translateY(-1px);
        }

        /* ═══════════════════════════════════════
           SUB-NAVIGATION
         ═══════════════════════════════════════ */
        .gj-subnav {
            background: var(--gj-subnav-bg);
            border-bottom: 1px solid var(--gj-border);
            padding: 0;
        }

        .gj-subnav-inner {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .gj-subnav-link {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            font-size: 0.83rem;
            font-weight: 600;
            color: var(--gj-text);
            text-decoration: none;
            white-space: nowrap;
            border-bottom: 2px solid transparent;
            transition: var(--gj-transition);
        }

        .gj-subnav-link:hover,
        .gj-subnav-link.active {
            color: var(--gj-orange);
            border-bottom-color: var(--gj-orange);
        }

        .gj-subnav-link i { font-size: 0.95rem; }

        .gj-subnav-divider {
            width: 1px;
            height: 20px;
            background: var(--gj-border);
            margin: 0 4px;
            flex-shrink: 0;
        }

        /* ═══════════════════════════════════════
           MAIN CONTENT
         ═══════════════════════════════════════ */
        main {
            flex: 1;
            padding: 24px 0 40px;
        }

        /* ═══════════════════════════════════════
           ALERTS
         ═══════════════════════════════════════ */
        .gj-alert {
            border-radius: var(--gj-radius);
            border: none;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .gj-alert-success {
            background: var(--gj-alert-success-bg);
            color: var(--gj-alert-success-text);
            border-left: 4px solid var(--gj-alert-success-border);
        }

        .gj-alert-error {
            background: var(--gj-alert-error-bg);
            color: var(--gj-alert-error-text);
            border-left: 4px solid var(--gj-alert-error-border);
        }

        .gj-alert .btn-close,
        .alert.d-flex .btn-close {
            position: static !important;
            margin: 0 0 0 auto !important;
            flex-shrink: 0 !important;
        }

        /* ═══════════════════════════════════════
           PRODUCT CARDS  (gjirafa50 style)
         ═══════════════════════════════════════ */
        .gj-product-card {
            background: var(--gj-card-bg);
            border: 1px solid var(--gj-border);
            border-radius: var(--gj-radius);
            overflow: hidden;
            transition: box-shadow 0.2s, transform 0.2s;
            height: 100%;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .gj-product-card:hover {
            box-shadow: 0 6px 24px var(--gj-card-shadow-hover);
            transform: translateY(-3px);
        }

        .gj-product-img-wrap {
            position: relative;
            background: var(--gj-product-img-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 200px;
            overflow: hidden;
            border-bottom: 1px solid var(--gj-product-img-border);
        }

        .gj-product-img-wrap img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            padding: 12px;
            transition: transform 0.3s ease;
        }

        .gj-product-card:hover .gj-product-img-wrap img {
            transform: scale(1.04);
        }

        /* Badge pill - gjirafa50 style (top-left, orange) */
        .gj-badge-pill {
            position: absolute;
            top: 10px;
            left: 10px;
            font-size: 0.68rem;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            z-index: 2;
        }

        .badge-NEW  { background: #e8f5e9; color: #1b7a36; }
        .badge-SALE { background: #fff3ec; color: #c4360c; }
        .badge-HOT  { background: #fff8e1; color: #b45309; }
        .badge-24H  { background: #FF6200; color: #fff; }

        /* Discount chip - top right */
        .gj-discount-chip {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--gj-orange);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 4px;
            z-index: 2;
        }

        /* No image placeholder */
        .gj-no-img {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #ccc;
            height: 100%;
            width: 100%;
        }

        .gj-no-img i { font-size: 2.5rem; }
        .gj-no-img span { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }

        /* Card body */
        .gj-card-body {
            padding: 12px 14px 14px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .gj-product-name {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--gj-text);
            line-height: 1.4;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 38px;
        }

        .gj-prices {
            margin-top: auto;
            margin-bottom: 12px;
        }

        .gj-price-main {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--gj-orange);
            line-height: 1;
        }

        .gj-price-old {
            font-size: 0.78rem;
            color: var(--gj-text-muted);
            text-decoration: line-through;
            margin-left: 6px;
        }

        .gj-price-only {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--gj-text);
        }

        /* Card actions */
        .gj-card-actions {
            display: flex;
            gap: 6px;
            padding-top: 10px;
            border-top: 1px solid var(--gj-border);
        }

        .gj-act-edit {
            flex: 1;
            padding: 7px 0;
            font-size: 0.78rem;
            font-weight: 700;
            border-radius: 6px;
            border: 1.5px solid var(--gj-border);
            background: var(--gj-card-bg);
            color: var(--gj-text);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            transition: var(--gj-transition);
        }

        .gj-act-edit:hover {
            border-color: var(--gj-orange);
            color: var(--gj-orange);
        }

        .gj-act-delete {
            flex: 1;
            padding: 7px 0;
            font-size: 0.78rem;
            font-weight: 700;
            border-radius: 6px;
            border: 1.5px solid var(--gj-alert-error-border);
            background: var(--gj-alert-error-bg);
            color: var(--gj-alert-error-text);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            transition: var(--gj-transition);
        }

        .gj-act-delete:hover {
            background: var(--gj-alert-error-text);
            color: #fff;
            border-color: var(--gj-alert-error-text);
        }

        /* ═══════════════════════════════════════
           SEARCH / FILTER BAR
         ═══════════════════════════════════════ */
        .gj-filter-bar {
            background: var(--gj-card-bg);
            border: 1px solid var(--gj-border);
            border-radius: var(--gj-radius);
            padding: 14px 16px;
            margin-bottom: 20px;
        }

        .gj-filter-bar .form-control,
        .gj-filter-bar .form-select {
            border-color: var(--gj-border);
            font-size: 0.85rem;
            border-radius: 6px;
            padding: 8px 12px;
        }

        .gj-filter-bar .form-control:focus,
        .gj-filter-bar .form-select:focus {
            border-color: var(--gj-orange);
            box-shadow: 0 0 0 3px rgba(255,98,0,0.12);
        }

        .gj-btn-filter {
            background: var(--gj-btn-filter-bg);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 8px 20px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--gj-transition);
        }

        .gj-btn-filter:hover { background: var(--gj-btn-filter-hover); }

        .gj-btn-clear {
            background: var(--gj-btn-clear-bg);
            color: var(--gj-btn-clear-text);
            border: 1px solid var(--gj-border);
            border-radius: 6px;
            padding: 8px 14px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: var(--gj-transition);
        }

        .gj-btn-clear:hover { border-color: var(--gj-orange); color: var(--gj-orange); }

        /* ═══════════════════════════════════════
           FORM ELEMENTS
        ═══════════════════════════════════════ */
        .form-control:focus, .form-select:focus {
            border-color: var(--gj-orange);
            box-shadow: 0 0 0 3px rgba(255,98,0,0.12);
        }

        .gj-btn-primary {
            background: var(--gj-orange);
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 10px 24px;
            font-weight: 700;
            font-size: 0.88rem;
            cursor: pointer;
            transition: var(--gj-transition);
        }

        .gj-btn-primary:hover {
            background: var(--gj-orange-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        /* ═══════════════════════════════════════
           SECTION HEADER (Të rekomanduara style)
        ═══════════════════════════════════════ */
        .gj-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .gj-section-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--gj-text);
            margin: 0;
        }

        .gj-count-badge {
            background: var(--gj-orange-bg);
            color: var(--gj-orange);
            font-size: 0.75rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            margin-left: 10px;
        }

        /* ═══════════════════════════════════════
           EMPTY STATE
         ═══════════════════════════════════════ */
        .gj-empty {
            background: var(--gj-card-bg);
            border: 1px solid var(--gj-border);
            border-radius: var(--gj-radius);
            text-align: center;
            padding: 60px 24px;
        }

        .gj-empty i {
            font-size: 3.5rem;
            color: var(--gj-border);
            display: block;
            margin-bottom: 12px;
        }

        .gj-empty h4 { font-size: 1.05rem; font-weight: 700; color: var(--gj-text); margin-bottom: 6px; }
        .gj-empty p { font-size: 0.85rem; color: var(--gj-text-muted); margin-bottom: 20px; }

        /* ═══════════════════════════════════════
           FOOTER  (gjirafa50 dark multi-column)
        ═══════════════════════════════════════ */
        .gj-footer {
            background: var(--gj-footer-bg);
            color: rgba(255,255,255,0.75);
            padding: 40px 0 0;
            flex-shrink: 0;
            margin-top: auto;
        }

        .gj-footer-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            text-decoration: none;
        }

        .gj-footer-logo span { color: var(--gj-orange); }

        .gj-footer h6 {
            color: #fff;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 14px;
        }

        .gj-footer ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .gj-footer ul li { margin-bottom: 8px; }

        .gj-footer ul li a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.82rem;
            transition: color 0.2s;
        }

        .gj-footer ul li a:hover { color: var(--gj-orange); }

        .gj-footer-tagline {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.45);
            margin-top: 6px;
            line-height: 1.5;
        }

        .gj-footer-social { display: flex; gap: 10px; margin-top: 14px; }

        .gj-footer-social a {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
            text-decoration: none;
            transition: var(--gj-transition);
        }

        .gj-footer-social a:hover { background: var(--gj-orange); color: #fff; }

        /* Footer heading */
        .gj-footer-heading {
            color: #fff;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 14px;
        }

        /* Footer link list */
        .gj-footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .gj-footer-links li { margin-bottom: 9px; }

        .gj-footer-links li a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.82rem;
            transition: color 0.2s, padding-left 0.2s;
            display: inline-flex;
            align-items: center;
        }

        .gj-footer-links li a:hover {
            color: var(--gj-orange);
            padding-left: 3px;
        }

        /* Contact list specifics */
        .gj-footer-contact li a {
            align-items: flex-start;
        }

        .gj-footer-address {
            margin-top: 4px;
        }

        .gj-footer-address a {
            display: inline-flex;
            align-items: flex-start;
            color: rgba(255,255,255,0.45);
            font-size: 0.78rem;
            line-height: 1.5;
            text-decoration: none;
            transition: color 0.2s;
        }

        .gj-footer-address a:hover {
            color: var(--gj-orange);
        }

        .gj-footer-address i {
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* Feature badges in brand column */
        .gj-footer-features {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 0;
        }

        .gj-footer-features span {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.45);
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 3px 10px;
            display: inline-flex;
            align-items: center;
        }

        /* Copyright bar */
        .gj-footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 14px 0;
        }

        .gj-footer-copy {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.35);
            margin: 0;
        }

        .gj-footer-copy-accent { color: var(--gj-orange); }

        /* Subtle top separator line inside footer */
        .gj-footer-top-border {
            display: none;
        }

        /* ═══════════════════════════════════════
           PAGINATION
        ═══════════════════════════════════════ */
        .pagination .page-link {
            color: var(--gj-text);
            border-color: var(--gj-border);
            border-radius: 6px !important;
            margin: 0 2px;
            font-size: 0.85rem;
        }

        .pagination .page-item.active .page-link {
            background: var(--gj-orange);
            border-color: var(--gj-orange);
        }

        .pagination .page-link:hover {
            color: var(--gj-orange);
            border-color: var(--gj-orange);
        }

        /* Responsive tweaks */
        @media (max-width: 768px) {
            .gj-search-wrapper { max-width: 100%; margin: 10px 0 0; }
            .gj-header .container { flex-wrap: wrap; }
            .gj-logo-text { font-size: 1.3rem; }
        }

        /* Nav counter badge */
        .gj-nav-count {
            position: absolute;
            top: 0px;
            right: 2px;
            background: var(--gj-orange);
            color: #fff;
            font-size: 0.6rem;
            font-weight: 800;
            min-width: 16px;
            height: 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            pointer-events: none;
        }

        /* ═══════════════════════════════════════
           DARK THEME SPECIFIC OVERRIDES
         ═══════════════════════════════════════ */
        [data-theme="dark"] .card,
        [data-theme="dark"] .gj-info-card,
        [data-theme="dark"] .gj-stat-card,
        [data-theme="dark"] .gj-step-card {
            background-color: var(--gj-card-bg);
            border-color: var(--gj-border);
            color: var(--gj-text);
        }

        [data-theme="dark"] .gj-info-text,
        [data-theme="dark"] .gj-info-list li,
        [data-theme="dark"] .gj-step-desc {
            color: var(--gj-text);
            opacity: 0.85;
        }

        [data-theme="dark"] .gj-info-contact-bar {
            background: var(--gj-card-bg);
            color: var(--gj-text-muted);
            border-color: var(--gj-border);
        }

        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: var(--gj-input-bg);
            color: var(--gj-text);
            border-color: var(--gj-border);
        }

        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: var(--gj-input-bg);
            color: var(--gj-text);
            border-color: var(--gj-orange);
        }

        [data-theme="dark"] .dropdown-menu {
            background-color: var(--gj-dropdown-bg);
            border-color: var(--gj-border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3) !important;
        }

        [data-theme="dark"] .dropdown-item {
            color: var(--gj-text);
        }

        [data-theme="dark"] .dropdown-item:hover {
            background-color: var(--gj-dropdown-hover-bg);
            color: var(--gj-orange);
        }

        [data-theme="dark"] .dropdown-header {
            color: var(--gj-text-muted) !important;
        }

        [data-theme="dark"] .dropdown-divider {
            border-color: var(--gj-border);
        }

        [data-theme="dark"] .table,
        [data-theme="dark"] .table td,
        [data-theme="dark"] .table th {
            color: var(--gj-text) !important;
            border-color: var(--gj-border) !important;
            background-color: transparent !important;
        }

        [data-theme="dark"] .btn-light {
            background-color: var(--gj-grey-bg);
            border-color: var(--gj-border) !important;
            color: var(--gj-text) !important;
        }

        [data-theme="dark"] .btn-light:hover {
            background-color: var(--gj-border);
        }

        /* Inline style overrides for backgrounds */
        [data-theme="dark"] [style*="background:#f8f8f8"],
        [data-theme="dark"] [style*="background: #f8f8f8"],
        [data-theme="dark"] [style*="background:f8f8f8"],
        [data-theme="dark"] [style*="background:#fafafa"],
        [data-theme="dark"] [style*="background: #fafafa"],
        [data-theme="dark"] [style*="background:fafafa"],
        [data-theme="dark"] [style*="background:#f5f5f5"],
        [data-theme="dark"] [style*="background: #f5f5f5"],
        [data-theme="dark"] [style*="background:f5f5f5"] {
            background-color: var(--gj-grey-bg) !important;
            color: var(--gj-text) !important;
        }

        /* Inline style overrides for borders */
        [data-theme="dark"] [style*="border-bottom:1px solid #eee"],
        [data-theme="dark"] [style*="border-bottom: 1px solid #eee"],
        [data-theme="dark"] [style*="border-bottom:1px solid #f0f0f0"],
        [data-theme="dark"] [style*="border-bottom: 1px solid #f0f0f0"],
        [data-theme="dark"] [style*="border-top:1px solid #f0f0f0"],
        [data-theme="dark"] [style*="border-top: 1px solid #f0f0f0"],
        [data-theme="dark"] [style*="border:1px solid #eee"],
        [data-theme="dark"] [style*="border: 1px solid #eee"],
        [data-theme="dark"] [style*="border:1px solid #f0f0f0"],
        [data-theme="dark"] [style*="border: 1px solid #f0f0f0"],
        [data-theme="dark"] [style*="border-color:#f0f0f0"] {
            border-color: var(--gj-border) !important;
        }

        /* Text color style overrides */
        [data-theme="dark"] .text-muted {
            color: var(--gj-text-muted) !important;
        }

        [data-theme="dark"] .text-dark {
            color: var(--gj-text) !important;
        }

        [data-theme="dark"] .text-danger { color: #f87171 !important; }
        [data-theme="dark"] .text-success { color: #4ade80 !important; }
        [data-theme="dark"] .text-warning { color: #fbbf24 !important; }
        [data-theme="dark"] .text-info { color: #38bdf8 !important; }
        [data-theme="dark"] .text-primary { color: #60a5fa !important; }

        [data-theme="dark"] .page-link {
            background-color: var(--gj-card-bg);
            color: var(--gj-text);
            border-color: var(--gj-border);
        }

        [data-theme="dark"] .page-item.disabled .page-link {
            background-color: var(--gj-grey-bg);
            color: var(--gj-text-muted);
            border-color: var(--gj-border);
        }

        [data-theme="dark"] .pagination .page-item.active .page-link {
            color: #fff !important;
        }

        [data-theme="dark"] [style*="color:#999"],
        [data-theme="dark"] [style*="color: #999"],
        [data-theme="dark"] [style*="color:#888"],
        [data-theme="dark"] [style*="color: #888"],
        [data-theme="dark"] [style*="color:#aaa"],
        [data-theme="dark"] [style*="color: #aaa"] {
            color: var(--gj-text-muted) !important;
        }

        /* Modals and other Bootstrap structures */
        [data-theme="dark"] .modal-content {
            background-color: var(--gj-card-bg);
            border-color: var(--gj-border);
            color: var(--gj-text);
        }

        [data-theme="dark"] .modal-header,
        [data-theme="dark"] .modal-footer {
            border-color: var(--gj-border);
        }

        [data-theme="dark"] .modal-header .btn-close {
            filter: invert(1) grayscale(1) brightness(2);
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Announcement Bar -->
    <div class="gj-announce-bar">
        <i class="bi bi-shield-check me-1"></i>
        {{ __('Mbështetu tek ne. Dërgesa 100% të sigurta, kudo në Kosovë.') }} &nbsp;|&nbsp;
        <i class="bi bi-truck me-1"></i>
        {{ __('Mbi 100,000 produkte origjinale.') }}
    </div>

    <!-- Main Header -->
    <header class="gj-header">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-2">

                <!-- Logo -->
                <a href="{{ route('products.index') }}" class="gj-logo flex-shrink-0">
                    <span class="gj-logo-text">gjirafa<span>50</span></span>
                </a>

                <!-- Search Bar -->
                <div class="gj-search-wrapper d-none d-md-block position-relative" id="desktopSearchWrapper">
                    <form action="{{ route('products.index') }}" method="GET" class="gj-search-form">
                        <div class="position-relative d-flex align-items-center flex-grow-1">
                            <input
                                type="text"
                                name="search"
                                class="gj-search-input"
                                placeholder="{{ __('Kërko produkte...') }}"
                                value="{{ request('search') }}"
                                autocomplete="off"
                            >
                            <div class="gj-search-spinner spinner-border text-secondary position-absolute d-none" role="status" style="width: 1.1rem; height: 1.1rem; right: 14px; border-width: 0.15em;">
                                <span class="visually-hidden">{{ __('Loading...') }}</span>
                            </div>
                        </div>
                        @if(request('badge'))
                            <input type="hidden" name="badge" value="{{ request('badge') }}">
                        @endif
                        <button type="submit" class="gj-search-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                    <div class="gj-search-dropdown d-none position-absolute w-100 mt-1 shadow rounded-3 overflow-hidden" style="z-index: 1050; border: 1px solid var(--gj-border); max-height: 450px; overflow-y: auto;"></div>
                </div>

                <!-- Header Actions -->
                @php
                    $wishlistCount = count(session('wishlist', []));
                    $cartCount     = array_sum(session('cart', []));
                @endphp
                <div class="gj-header-actions flex-shrink-0">
                    <a href="{{ route('wishlist.index') }}"
                       class="gj-icon-btn d-none d-lg-flex position-relative"
                       style="{{ Route::is('wishlist.*') ? 'color:var(--gj-orange);' : '' }}">
                        <i class="bi bi-heart{{ Route::is('wishlist.*') ? '-fill' : '' }}"></i>
                        @if($wishlistCount > 0)
                            <span class="gj-nav-count">{{ $wishlistCount }}</span>
                        @endif
                        <span>{{ __('Të preferuarat') }}</span>
                    </a>
                    <a href="{{ route('cart.index') }}"
                       class="gj-icon-btn d-none d-lg-flex position-relative"
                       style="{{ Route::is('cart.*') ? 'color:var(--gj-orange);' : '' }}">
                        <i class="bi bi-bag{{ Route::is('cart.*') ? '-fill' : '' }}"></i>
                        @if($cartCount > 0)
                            <span class="gj-nav-count">{{ $cartCount }}</span>
                        @endif
                        <span>{{ __('Shporta') }}</span>
                    </a>
                    
                    <div class="gj-subnav-divider d-none d-lg-block"></div>

                    <!-- Language Switcher -->
                    <div class="dropdown">
                        <a href="#" class="gj-icon-btn dropdown-toggle border-0 bg-transparent" data-bs-toggle="dropdown" aria-expanded="false" title="{{ __('Gjuha') }}">
                            <span class="fs-5">{{ app()->getLocale() == 'en' ? '🇬🇧' : '🇦🇱' }}</span>
                            <span class="d-none d-md-inline">{{ app()->getLocale() == 'en' ? 'EN' : 'AL' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2" style="border-radius: 8px; font-size: 0.85rem; min-width: 120px; z-index:1050;">
                            <li>
                                <a class="dropdown-item py-2 {{ app()->getLocale() == 'sq' ? 'active bg-light text-dark fw-bold' : '' }}" href="{{ route('language.switch', 'sq') }}">
                                    🇦🇱 Shqip
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 {{ app()->getLocale() == 'en' ? 'active bg-light text-dark fw-bold' : '' }}" href="{{ route('language.switch', 'en') }}">
                                    🇬🇧 English
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="gj-subnav-divider d-none d-lg-block"></div>

                    <!-- Theme Toggle Button -->
                    <button type="button" id="theme-toggle" class="gj-icon-btn border-0 bg-transparent" aria-label="{{ __('Change theme') }}" title="{{ __('Change theme') }}">
                        <i class="bi bi-moon-stars"></i>
                        <span>{{ __('Tema') }}</span>
                    </button>

                    <div class="gj-subnav-divider d-none d-lg-block"></div>

                    @auth
                        <!-- Dropdown User -->
                        <div class="dropdown d-none d-lg-block">
                            <a href="#" class="gj-icon-btn dropdown-toggle border-0 bg-transparent" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-fill text-warning"></i>
                                <span>{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2" style="border-radius: 8px; font-size: 0.85rem; min-width: 160px; z-index:1050;">
                                <li>
                                    <h6 class="dropdown-header text-muted">{{ __('Llogaria ime') }}</h6>
                                </li>
                                @if(Auth::user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.orders.index') }}">
                                            <i class="bi bi-clipboard2-data me-2 text-primary"></i>{{ __('Menaxho Porositë') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.users.index') }}">
                                            <i class="bi bi-people me-2 text-info"></i>{{ __('Menaxho Përdoruesit') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('products.create') }}">
                                            <i class="bi bi-plus-circle me-2 text-success"></i>{{ __('Shto Produkt') }}
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('orders.index') }}">
                                        <i class="bi bi-bag-fill me-2 text-warning"></i>{{ __('Porositë e mia') }}
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="px-2">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger w-100 text-start" style="border-radius: 6px; font-size: 0.8rem;">
                                            <i class="bi bi-box-arrow-right me-2"></i>{{ __('Çkyçu') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <!-- Kycu Button -->
                        <a href="{{ route('login') }}" class="gj-icon-btn d-none d-lg-flex">
                            <i class="bi bi-person"></i>
                            <span>{{ __('Kyçu') }}</span>
                        </a>
                    @endauth

                    <div class="gj-subnav-divider d-none d-lg-block"></div>

                    @if(Auth::check() && Auth::user()->isAdmin())
                        <a href="{{ route('products.create') }}" class="gj-btn-add">
                            <i class="bi bi-plus-lg"></i>
                            <span class="d-none d-sm-inline">{{ __('Shto Produkt') }}</span>
                            <span class="d-inline d-sm-none">+</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Mobile Search -->
            <div class="d-block d-md-none mt-2 position-relative" id="mobileSearchWrapper">
                <form action="{{ route('products.index') }}" method="GET" class="gj-search-form">
                    <div class="position-relative d-flex align-items-center flex-grow-1">
                        <input type="text" name="search" class="gj-search-input" placeholder="{{ __('Kërko produkte...') }}" value="{{ request('search') }}" autocomplete="off">
                        <div class="gj-search-spinner spinner-border text-secondary position-absolute d-none" role="status" style="width: 1.1rem; height: 1.1rem; right: 14px; border-width: 0.15em;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <button type="submit" class="gj-search-btn"><i class="bi bi-search"></i></button>
                </form>
                <div class="gj-search-dropdown d-none position-absolute w-100 mt-1 shadow rounded-3 overflow-hidden" style="z-index: 1050; border: 1px solid var(--gj-border); max-height: 450px; overflow-y: auto;"></div>
            </div>
        </div>
    </header>

    <!-- Sub Navigation -->
    <nav class="gj-subnav">
        <div class="container">
            <div class="gj-subnav-inner">
                <a href="{{ route('products.index') }}" class="gj-subnav-link {{ Route::is('products.index') && !request('badge') ? 'active' : '' }}">
                    <i class="bi bi-grid-3x3-gap-fill"></i> {{ __('Të gjitha') }}
                </a>
                <div class="gj-subnav-divider"></div>
                <a href="{{ route('products.index', ['badge' => 'NEW']) }}" class="gj-subnav-link {{ request('badge') == 'NEW' ? 'active' : '' }}">
                    <i class="bi bi-stars"></i> {{ __('I Ri') }}
                </a>
                <a href="{{ route('products.index', ['badge' => 'SALE']) }}" class="gj-subnav-link {{ request('badge') == 'SALE' ? 'active' : '' }}">
                    <i class="bi bi-tag-fill"></i> {{ __('Sale') }}
                </a>
                <a href="{{ route('products.index', ['badge' => 'HOT']) }}" class="gj-subnav-link {{ request('badge') == 'HOT' ? 'active' : '' }}">
                    <i class="bi bi-fire"></i> {{ __('Hot') }}
                </a>
                <a href="{{ route('products.index', ['badge' => '24H']) }}" class="gj-subnav-link {{ request('badge') == '24H' ? 'active' : '' }}">
                    <i class="bi bi-lightning-charge-fill"></i> {{ __('24H') }}
                </a>
                <div class="gj-subnav-divider ms-auto"></div>
                <a href="{{ route('wishlist.index') }}"
                   class="gj-subnav-link d-none d-md-flex {{ Route::is('wishlist.*') ? 'active' : '' }}"
                   style="color:{{ Route::is('wishlist.*') ? 'var(--gj-orange)' : '' }}">
                    <i class="bi bi-heart{{ Route::is('wishlist.*') ? '-fill' : '' }}"></i>
                    {{ __('Të preferuarat') }}
                    @if($wishlistCount > 0)
                        <span style="background:var(--gj-orange);color:#fff;font-size:0.65rem;font-weight:800;padding:1px 6px;border-radius:10px;margin-left:4px;">{{ $wishlistCount }}</span>
                    @endif
                </a>
                <a href="{{ route('cart.index') }}"
                   class="gj-subnav-link d-none d-md-flex {{ Route::is('cart.*') ? 'active' : '' }}"
                   style="color:{{ Route::is('cart.*') ? 'var(--gj-orange)' : '' }}">
                    <i class="bi bi-bag{{ Route::is('cart.*') ? '-fill' : '' }}"></i>
                    {{ __('Shporta') }}
                    @if($cartCount > 0)
                        <span style="background:var(--gj-orange);color:#fff;font-size:0.65rem;font-weight:800;padding:1px 6px;border-radius:10px;margin-left:4px;">{{ $cartCount }}</span>
                    @endif
                </a>
                <div class="gj-subnav-divider"></div>
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.orders.index') }}" class="gj-subnav-link text-primary d-none d-md-flex {{ Route::is('admin.orders.*') ? 'active' : '' }}">
                            <i class="bi bi-clipboard2-data"></i> {{ __('Porositë') }}
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="gj-subnav-link text-info d-none d-md-flex {{ Route::is('admin.users.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i> {{ __('Përdoruesit') }}
                        </a>
                    @endif
                    <a href="{{ route('orders.index') }}" class="gj-subnav-link text-warning d-none d-md-flex {{ Route::is('orders.*') ? 'active' : '' }}">
                        <i class="bi bi-bag-fill"></i> {{ __('Porositë e mia') }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-none d-md-flex align-items-center">
                        @csrf
                        <button type="submit" class="gj-subnav-link border-0 bg-transparent text-danger fw-bold" style="cursor:pointer; padding: 8px 12px;">
                            <i class="bi bi-box-arrow-right"></i> {{ __('Çkyçu') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="gj-subnav-link text-primary d-none d-md-flex">
                        <i class="bi bi-box-arrow-in-right"></i> {{ __('Kyçu') }}
                    </a>
                    <a href="{{ route('register') }}" class="gj-subnav-link text-success d-none d-md-flex">
                        <i class="bi bi-person-plus"></i> {{ __('Regjistrohu') }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <div class="container">

            @if(session('success'))
                <div class="alert gj-alert gj-alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert gj-alert gj-alert-error alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span>{{ session('error') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-dismissible fade show d-flex align-items-center gap-3"
                     role="alert"
                     style="background:var(--gj-card-bg);border:1.5px solid var(--gj-orange);border-radius:10px;padding:14px 18px;color:var(--gj-text);font-size:0.88rem;font-weight:500;margin-bottom:16px;">
                    <i class="bi bi-lock-fill flex-shrink-0" style="font-size:1.2rem;color:var(--gj-orange);"></i>
                    <span style="flex:1;">{{ session('info') }}</span>
                    <div class="d-flex gap-2 flex-shrink-0">
                        <a href="{{ route('login') }}"
                           style="background:var(--gj-orange);color:#fff;padding:5px 14px;border-radius:6px;font-size:0.8rem;font-weight:700;text-decoration:none;">
                            <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('Kyçu') }}
                        </a>
                        <a href="{{ route('register') }}"
                           style="background:transparent;color:var(--gj-orange);border:1.5px solid var(--gj-orange);padding:5px 14px;border-radius:6px;font-size:0.8rem;font-weight:700;text-decoration:none;">
                            <i class="bi bi-person-plus me-1"></i>{{ __('Regjistrohu') }}
                        </a>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="flex-shrink:0;"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Loading Spinner for form submissions -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.needs-spinner').forEach(form => {
                form.addEventListener('submit', function () {
                    if (form.checkValidity()) {
                        form.querySelectorAll('[type="submit"]').forEach(btn => {
                            btn.disabled = true;
                            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __('Duke procesuar...') }}';
                        });
                    }
                });
            });
        });
    </script>

    <!-- Wishlist AJAX toggling -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (form.action && form.action.includes('/wishlist/') && form.action.includes('/toggle')) {
                    e.preventDefault();

                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
                        }
                    })
                    .then(response => {
                        if (response.redirected) {
                            window.location.href = response.url;
                            return;
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (!data) return;

                        // Update the heart buttons on the page for this action URL
                        const allForms = document.querySelectorAll(`form[action="${form.getAttribute('action')}"]`);
                        allForms.forEach(f => {
                            const btn = f.querySelector('button');
                            if (btn) {
                                const icon = btn.querySelector('i');
                                if (data.added) {
                                    btn.style.color = 'var(--gj-orange)';
                                    if (icon) {
                                        icon.classList.remove('bi-heart');
                                        icon.classList.add('bi-heart-fill');
                                    }
                                } else {
                                    // Reset color based on button size (catalog grid has specific style vs details page)
                                    btn.style.color = btn.style.width === '42px' ? '#aaa' : '#888';
                                    if (icon) {
                                        icon.classList.remove('bi-heart-fill');
                                        icon.classList.add('bi-heart');
                                    }
                                }
                            }
                        });

                        // Update all wishlist count badges
                        const countBadges = document.querySelectorAll('.gj-nav-count');
                        countBadges.forEach(badge => {
                            // If it's a numeric badge, update it
                            if (badge.closest('a[href*="wishlist"]')) {
                                if (data.wishlist_count > 0) {
                                    badge.textContent = data.wishlist_count;
                                    badge.classList.remove('d-none');
                                    badge.style.display = ''; // Restore inline if hidden
                                } else {
                                    badge.classList.add('d-none');
                                    badge.textContent = '0';
                                }
                            }
                        });

                        // Also handle subnav wishlist badge
                        const subnavLink = document.querySelector('.gj-subnav-inner a[href*="wishlist"]');
                        if (subnavLink) {
                            let span = subnavLink.querySelector('span');
                            if (data.wishlist_count > 0) {
                                if (span) {
                                    span.textContent = data.wishlist_count;
                                    span.style.display = '';
                                } else {
                                    span = document.createElement('span');
                                    span.style.cssText = 'background:var(--gj-orange);color:#fff;font-size:0.65rem;font-weight:800;padding:1px 6px;border-radius:10px;margin-left:4px;';
                                    span.textContent = data.wishlist_count;
                                    subnavLink.appendChild(span);
                                }
                            } else {
                                if (span) {
                                    span.style.display = 'none';
                                }
                            }
                        }

                        // Show dynamic success alert with a working close "X" button
                        const mainContainer = document.querySelector('main .container');
                        if (mainContainer) {
                            // Remove any existing dynamic AJAX alerts
                            mainContainer.querySelectorAll('.gj-ajax-alert').forEach(el => el.remove());

                            const alertDiv = document.createElement('div');
                            alertDiv.className = 'alert gj-alert gj-alert-success alert-dismissible fade show gj-ajax-alert';
                            alertDiv.setAttribute('role', 'alert');
                            alertDiv.innerHTML = `
                                <i class="bi bi-check-circle-fill fs-5"></i>
                                <span>${data.message}</span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                            `;
                            // Insert at the top of the main container
                            mainContainer.insertBefore(alertDiv, mainContainer.firstChild);
                        }
                    })
                    .catch(err => console.error('Error toggling wishlist:', err));
                }
            });

            // Global click fallback to dismiss alerts
            document.addEventListener('click', function (e) {
                const dismissBtn = e.target.closest('[data-bs-dismiss="alert"]');
                if (dismissBtn) {
                    const alertEl = dismissBtn.closest('.gj-alert, .alert');
                    if (alertEl) {
                        e.preventDefault();
                        if (window.bootstrap && window.bootstrap.Alert) {
                            const bsAlert = window.bootstrap.Alert.getOrCreateInstance(alertEl);
                            if (bsAlert) {
                                bsAlert.close();
                                return;
                            }
                        }
                        // Manual fade out fallback if Bootstrap JS isn't loaded
                        alertEl.classList.remove('show');
                        setTimeout(() => alertEl.remove(), 150);
                    }
                }
            });
        });
    </script>

    <!-- Dynamic PJAX Live Search and Filters -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterForm = document.getElementById('filter-form');
            const tableContainer = document.getElementById('table-container');
            if (!filterForm || !tableContainer) return;

            let debounceTimeout;

            // Trigger dynamic search on text/search input keyup/input (debounced)
            filterForm.addEventListener('input', function (e) {
                const isTextInput = e.target.type === 'text' || e.target.type === 'search';
                clearTimeout(debounceTimeout);

                if (isTextInput) {
                    debounceTimeout = setTimeout(() => fetchFilteredData(), 300);
                } else {
                    fetchFilteredData();
                }
            });

            // Trigger dynamic search on select dropdown option change (immediate)
            filterForm.addEventListener('change', function (e) {
                if (e.target.tagName === 'SELECT') {
                    fetchFilteredData();
                }
            });

            // Prevent default full page reload on submit
            filterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                fetchFilteredData();
            });

            // Make pagination links work dynamically via AJAX
            document.addEventListener('click', function (e) {
                const pageLink = e.target.closest('#table-container .pagination a');
                if (pageLink) {
                    e.preventDefault();
                    const url = pageLink.getAttribute('href');
                    fetchFilteredData(url);
                }
            });

            function fetchFilteredData(customUrl = null) {
                // Apply loading feedback opacity
                tableContainer.style.opacity = '0.5';
                tableContainer.style.transition = 'opacity 0.15s ease';

                // Build target URL
                let url = customUrl || filterForm.getAttribute('action') || window.location.pathname;
                
                if (!customUrl) {
                    const formData = new FormData(filterForm);
                    const params = new URLSearchParams();
                    for (const [key, value] of formData.entries()) {
                        if (value !== '') {
                            params.append(key, value);
                        }
                    }
                    const separator = url.includes('?') ? '&' : '?';
                    url = url + separator + params.toString();
                }

                // Execute dynamic fetch
                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newTable = doc.getElementById('table-container');
                    const newHeader = doc.querySelector('.gj-section-header');

                    if (newTable) {
                        tableContainer.innerHTML = newTable.innerHTML;
                    }
                    if (newHeader && document.querySelector('.gj-section-header')) {
                        document.querySelector('.gj-section-header').innerHTML = newHeader.innerHTML;
                    }

                    // Update URL in address bar
                    window.history.pushState({ path: url }, '', url);
                    tableContainer.style.opacity = '1';
                })
                .catch(err => {
                    console.error('Error loading dynamic search results:', err);
                    tableContainer.style.opacity = '1';
                });
            }
        });
    </script>

    <!-- Theme Toggle Handler Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('theme-toggle');
            if (toggleBtn) {
                const icon = toggleBtn.querySelector('i');
                const text = toggleBtn.querySelector('span');

                function updateToggleButton(theme) {
                    if (theme === 'dark') {
                        icon.className = 'bi bi-sun-fill text-warning';
                        text.textContent = window.GJTranslations.themeLight;
                    } else {
                        icon.className = 'bi bi-moon-stars';
                        text.textContent = window.GJTranslations.themeDark;
                    }
                }

                // Initial UI state update based on current theme
                const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
                updateToggleButton(currentTheme);

                toggleBtn.addEventListener('click', function () {
                    const theme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-theme', theme);
                    localStorage.setItem('theme', theme);
                    updateToggleButton(theme);
                });
            }
        });
    </script>

    <!-- Dynamic Website Live Search -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchConfigs = [
                {
                    wrapper: document.getElementById('desktopSearchWrapper'),
                    input: document.querySelector('#desktopSearchWrapper .gj-search-input'),
                    dropdown: document.querySelector('#desktopSearchWrapper .gj-search-dropdown'),
                    spinner: document.querySelector('#desktopSearchWrapper .gj-search-spinner')
                },
                {
                    wrapper: document.getElementById('mobileSearchWrapper'),
                    input: document.querySelector('#mobileSearchWrapper .gj-search-input'),
                    dropdown: document.querySelector('#mobileSearchWrapper .gj-search-dropdown'),
                    spinner: document.querySelector('#mobileSearchWrapper .gj-search-spinner')
                }
            ];

            searchConfigs.forEach(cfg => {
                if (!cfg.wrapper || !cfg.input || !cfg.dropdown) return;

                let debounceTimer;
                let activeIndex = -1;

                cfg.input.addEventListener('input', function () {
                    clearTimeout(debounceTimer);
                    const query = cfg.input.value.trim();

                    if (query.length < 1) {
                        closeDropdown(cfg.dropdown);
                        if (cfg.spinner) cfg.spinner.classList.add('d-none');
                        return;
                    }

                    if (cfg.spinner) cfg.spinner.classList.remove('d-none');

                    debounceTimer = setTimeout(() => {
                        fetch(`{{ route('products.live-search') }}?search=${encodeURIComponent(query)}`)
                            .then(res => res.json())
                            .then(data => {
                                if (cfg.spinner) cfg.spinner.classList.add('d-none');
                                renderDropdown(cfg.dropdown, data, query);
                            })
                            .catch(err => {
                                console.error('Error fetching live search results:', err);
                                if (cfg.spinner) cfg.spinner.classList.add('d-none');
                            });
                    }, 250);
                });

                // Keyboard navigation
                cfg.input.addEventListener('keydown', function (e) {
                    const items = cfg.dropdown.querySelectorAll('.gj-search-dropdown-item');
                    if (!cfg.dropdown.classList.contains('show') || items.length === 0) return;

                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        activeIndex = (activeIndex + 1) % items.length;
                        highlightActiveItem(items, activeIndex);
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        activeIndex = (activeIndex - 1 + items.length) % items.length;
                        highlightActiveItem(items, activeIndex);
                    } else if (e.key === 'Enter') {
                        if (activeIndex > -1 && items[activeIndex]) {
                            e.preventDefault();
                            items[activeIndex].click();
                        }
                    } else if (e.key === 'Escape') {
                        closeDropdown(cfg.dropdown);
                        cfg.input.blur();
                    }
                });

                // Clear active index when input is focused or mouse moves
                cfg.input.addEventListener('focus', function () {
                    if (cfg.input.value.trim().length > 0 && !cfg.dropdown.classList.contains('show')) {
                        cfg.input.dispatchEvent(new Event('input'));
                    }
                });
            });

            // Highlight active key item
            function highlightActiveItem(items, index) {
                items.forEach((item, i) => {
                    if (i === index) {
                        item.classList.add('active');
                        item.scrollIntoView({ block: 'nearest' });
                    } else {
                        item.classList.remove('active');
                    }
                });
            }

            // Render live search dropdown HTML
            function renderDropdown(dropdown, products, query) {
                dropdown.innerHTML = '';
                
                if (products.length === 0) {
                    const emptyDiv = document.createElement('div');
                    emptyDiv.className = 'gj-search-dropdown-empty';
                    emptyDiv.textContent = 'Nuk u gjet asnjë produkt.';
                    dropdown.appendChild(emptyDiv);
                } else {
                    products.forEach(p => {
                        const item = document.createElement('a');
                        item.className = 'gj-search-dropdown-item';
                        item.href = p.url;

                        // Image
                        const img = document.createElement('img');
                        img.className = 'gj-search-dropdown-img';
                        img.src = p.image_url ? p.image_url : '/images/placeholder.png'; // Fallback
                        img.alt = p.name;
                        item.appendChild(img);

                        // Info container
                        const info = document.createElement('div');
                        info.className = 'gj-search-dropdown-info';

                        // Highlight name match
                        const nameEl = document.createElement('p');
                        nameEl.className = 'gj-search-dropdown-name';
                        nameEl.innerHTML = highlightMatch(p.name, query);
                        info.appendChild(nameEl);

                        // Price and Badge Container
                        const pricesAndBadge = document.createElement('div');
                        pricesAndBadge.className = 'gj-search-dropdown-prices';

                        const priceSpan = document.createElement('span');
                        priceSpan.className = 'gj-search-dropdown-price';
                        priceSpan.textContent = p.discounted_price;
                        pricesAndBadge.appendChild(priceSpan);

                        if (p.discount_percentage > 0) {
                            const oldPriceSpan = document.createElement('span');
                            oldPriceSpan.className = 'gj-search-dropdown-old-price';
                            oldPriceSpan.textContent = p.regular_price;
                            pricesAndBadge.appendChild(oldPriceSpan);
                        }

                        if (p.badge) {
                            const badgeSpan = document.createElement('span');
                            badgeSpan.className = 'gj-search-dropdown-badge';
                            
                            // Style badge based on value
                            let bg = '#71717a';
                            let text = '#ffffff';
                            if (p.badge === 'NEW') { bg = '#22c55e'; }
                            else if (p.badge === 'SALE') { bg = '#ef4444'; }
                            else if (p.badge === 'HOT') { bg = '#f97316'; }
                            else if (p.badge === '24H') { bg = '#3b82f6'; }
                            
                            badgeSpan.style.backgroundColor = bg;
                            badgeSpan.style.color = text;
                            badgeSpan.textContent = p.badge;
                            pricesAndBadge.appendChild(badgeSpan);
                        }

                        info.appendChild(pricesAndBadge);
                        item.appendChild(info);
                        dropdown.appendChild(item);
                    });
                }

                dropdown.classList.remove('d-none');
                // Force layout reflow before adding animation class
                void dropdown.offsetWidth;
                dropdown.classList.add('show');
            }

            // Highlight helper (case insensitive match)
            function highlightMatch(text, query) {
                if (!query) return text;
                const escapedQuery = query.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
                const regex = new RegExp(`(${escapedQuery})`, 'gi');
                return text.replace(regex, '<span class="gj-search-highlight">$1</span>');
            }

            function closeDropdown(dropdown) {
                dropdown.classList.remove('show');
                // Wait for animation to finish before adding d-none
                setTimeout(() => {
                    if (!dropdown.classList.contains('show')) {
                        dropdown.classList.add('d-none');
                    }
                }, 200);
            }

            // Close dropdowns when clicking outside
            document.addEventListener('click', function (e) {
                searchConfigs.forEach(cfg => {
                    if (!cfg.wrapper.contains(e.target)) {
                        closeDropdown(cfg.dropdown);
                    }
                });
            });
        });
    </script>

    @yield('scripts')
</body>
</html>
