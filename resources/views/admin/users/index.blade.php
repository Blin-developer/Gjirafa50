@extends('layouts.app')

@section('title', __('Menaxhimi i Përdoruesve') . ' - Admin - gjirafa50')

@section('content')

{{-- Header --}}
<div class="gj-section-header mb-4">
    <div class="d-flex align-items-center gap-2">
        <h1 class="gj-section-title">
            <i class="bi bi-people-fill me-2" style="color:var(--gj-orange);"></i>{{ __('Menaxhimi i Përdoruesve') }}
        </h1>
        @if($users->total() > 0)
            <span class="gj-count-badge">{{ $users->total() }} {{ __('përdorues') }}</span>
        @endif
    </div>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-3">
        <form id="filter-form" action="{{ route('admin.users.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-end">
            {{-- Search --}}
            <div style="flex:2;min-width:200px;">
                <label class="form-label mb-1" style="font-size:0.72rem;font-weight:600;color:#999;text-transform:uppercase;">{{ __('Kërko') }}</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text" style="background:#f9f9f9;border-color:#ddd;">
                        <i class="bi bi-search" style="color:#aaa;"></i>
                    </span>
                    <input type="text" name="search" class="form-control" placeholder="{{ __('Emri, email...') }}"
                           value="{{ request('search') }}" style="border-color:#ddd;font-size:0.82rem;">
                </div>
            </div>

            {{-- Role --}}
            <div style="min-width:150px;">
                <label class="form-label mb-1" style="font-size:0.72rem;font-weight:600;color:#999;text-transform:uppercase;">{{ __('Roli') }}</label>
                <select name="role" class="form-select form-select-sm" style="border-color:#ddd;font-size:0.82rem;">
                    <option value="">{{ __('Të gjithë') }}</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>{{ __('Administrator') }}</option>
                    <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>{{ __('Klient') }}</option>
                </select>
            </div>

            {{-- Buttons --}}
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-sm px-3"
                        style="background:var(--gj-orange);color:#fff;font-weight:600;border-radius:7px;font-size:0.82rem;">
                    <i class="bi bi-funnel me-1"></i>Filtro
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm px-3"
                   style="background:#f5f5f5;color:#666;border:1px solid #ddd;border-radius:7px;font-size:0.82rem;">
                    <i class="bi bi-x-circle me-1"></i>Pastro
                </a>
            </div>
        </form>
    </div>
</div>

<div id="table-container">
@if($users->isEmpty())
    <div class="gj-empty">
        <i class="bi bi-people" style="color:#ddd;"></i>
        <h4>{{ __('Nuk u gjetën përdorues') }}</h4>
        <p>{{ __('Nuk ka përdorues që përputhen me kriteret tuaja.') }}</p>
    </div>
@else
    {{-- Users Table --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px;overflow:hidden;">

        {{-- Table Header --}}
        <div class="d-none d-lg-flex align-items-center px-4 py-2"
             style="background:#f8f8f8;border-bottom:1px solid #eee;font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#999;letter-spacing:0.4px;">
            <div style="flex:0.5;">Initials</div>
            <div style="flex:2;">{{ __('Emri') }}</div>
            <div style="flex:2;">{{ __('Email') }}</div>
            <div class="text-center" style="flex:1;">{{ __('Roli') }}</div>
            <div class="text-center" style="flex:1;">{{ __('Porosi të kryera') }}</div>
            <div class="text-center" style="flex:1.5;">{{ __('Data e Regjistrimit') }}</div>
            <div class="text-end" style="flex:1;">{{ __('Veprime') }}</div>
        </div>

        @foreach($users as $user)
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 px-4 py-3"
                 style="border-bottom:1px solid #f0f0f0;">

                {{-- Initials Badge --}}
                <div style="flex:0.5;">
                    @php
                        $initials = strtoupper(substr($user->name, 0, 2));
                        $isCurrentUser = $user->id === auth()->id();
                    @endphp
                    <div class="d-flex align-items-center justify-content-center fw-bold"
                         style="width:36px;height:36px;border-radius:50%;font-size:0.85rem;
                                background:{{ $user->isAdmin() ? '#fff3ec' : '#f5f5f5' }};
                                color:{{ $user->isAdmin() ? 'var(--gj-orange)' : '#666' }};
                                border:1.5px solid {{ $user->isAdmin() ? 'var(--gj-orange)' : '#ddd' }}">
                        {{ $initials }}
                    </div>
                </div>

                {{-- Name --}}
                <div style="flex:2;">
                    <span class="fw-semibold" style="font-size:0.85rem;">{{ $user->name }}</span>
                    @if($isCurrentUser)
                        <span class="badge bg-secondary ms-1" style="font-size:0.6rem;">{{ __('Ju') }}</span>
                    @endif
                </div>

                {{-- Email --}}
                <div style="flex:2;font-size:0.82rem;color:#555;">
                    {{ $user->email }}
                </div>

                {{-- Role --}}
                <div class="text-center" style="flex:1;">
                    @if($user->isAdmin())
                        <span class="badge rounded-pill" style="background:#fff3ec;color:var(--gj-orange);font-size:0.68rem;padding:3px 8px;border:1px solid #ffdcc5;">
                            {{ __('Administrator') }}
                        </span>
                    @else
                        <span class="badge rounded-pill" style="background:#e8f4fd;color:#1d88e5;font-size:0.68rem;padding:3px 8px;border:1px solid #cce5ff;">
                            {{ __('Klient') }}
                        </span>
                    @endif
                </div>

                {{-- Order Count --}}
                <div class="text-center" style="flex:1;font-size:0.85rem;font-weight:600;">
                    {{ $user->orders_count }}
                </div>

                {{-- Joined --}}
                <div class="text-center d-none d-lg-block" style="flex:1.5;font-size:0.78rem;color:#666;">
                    {{ $user->created_at->format('d.m.Y') }}
                    <small class="d-block" style="font-size:0.68rem;color:#aaa;">{{ $user->created_at->format('H:i') }}</small>
                </div>

                {{-- Actions --}}
                <div class="text-end d-flex gap-1 justify-content-end" style="flex:1;">
                    @if(!$isCurrentUser)
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger"
                                    style="border-radius:7px;font-size:0.75rem;padding:4px 10px;"
                                    title="{{ __('Fshi përdoruesin') }}"
                                    onclick="return confirm('{{ __('A jeni të sigurt që dëshironi ta fshini këtë përdorues? Të gjitha dhënat e tij do të shkëputen.') }}')">
                                <i class="bi bi-trash3-fill"></i> {{ __('Fshi') }}
                            </button>
                        </form>
                    @else
                        <span class="text-muted" style="font-size:0.75rem;font-style:italic;">{{ __('Nuk mund të fshihet') }}</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $users->links() }}
    </div>
@endif
</div>

@endsection
