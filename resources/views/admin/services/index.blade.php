@extends('layouts.app')

@section('title', __('Services Management'))
@section('page_header', __('Services Management'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('styles')
<style>
    .svc-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .svc-kpi-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .svc-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    .svc-kpi-label {
        color: var(--text-secondary);
        font-size: 0.84rem;
        margin: 0 0 4px;
    }
    .svc-kpi-value {
        margin: 0;
        font-family: var(--font-title);
        font-size: 1.45rem;
        font-weight: 700;
    }
    .svc-search-wrap {
        position: relative;
        width: 250px;
        max-width: 100%;
    }
    .svc-search-wrap i {
        position: absolute;
        top: 50%;
        inset-inline-start: 12px;
        transform: translateY(-50%);
        color: var(--text-secondary);
        pointer-events: none;
    }
    .svc-search-input {
        width: 100%;
        box-sizing: border-box;
        padding: 8px 12px;
        padding-inline-start: 34px;
        border-radius: var(--radius-md);
        border: 1px solid var(--border-color);
        background: var(--bg-hover, rgba(255,255,255,0.04));
        color: var(--text-primary);
        font-size: 0.86rem;
        outline: none;
    }
    .svc-search-input:focus {
        border-color: var(--color-primary);
    }
    .svc-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }
    .svc-card {
        margin-bottom: 0;
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        border-top: 3px solid var(--color-primary);
        transition: border-color 0.2s, transform 0.2s, box-shadow 0.2s;
    }
    .svc-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 26px rgba(0, 0, 0, 0.22);
    }
    .svc-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
    }
    .svc-name-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .svc-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(0, 158, 253, 0.12);
        color: var(--color-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .svc-name {
        margin: 0;
        font-family: var(--font-title);
        font-weight: 700;
        font-size: 1.05rem;
        color: var(--text-primary);
    }
    .svc-price {
        font-weight: 800;
        font-size: 0.95rem;
        white-space: nowrap;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(34, 197, 94, 0.12);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.25);
        font-variant-numeric: tabular-nums;
    }
    .svc-desc {
        color: var(--text-secondary);
        font-size: 0.86rem;
        line-height: 1.65;
        margin: 0;
        min-height: 2.6em;
    }
    .svc-label {
        font-size: 0.74rem;
        color: var(--text-secondary);
        margin-bottom: 6px;
        font-weight: 600;
    }
    .svc-chip {
        display: inline-block;
        padding: 3px 10px;
        margin-inline-end: 5px;
        margin-bottom: 5px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 600;
        background: rgba(139, 92, 246, 0.12);
        color: #a78bfa;
        border: 1px solid rgba(139, 92, 246, 0.25);
    }
    .svc-stats {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 0.84rem;
        color: var(--text-secondary);
        padding-top: 14px;
        border-top: 1px solid var(--border-color);
        margin-top: auto;
    }
    .svc-stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .svc-stat-pill strong {
        color: var(--text-primary);
    }
    .svc-actions {
        display: flex;
        gap: 6px;
        margin-inline-start: auto;
    }
</style>
@endsection

@section('content')
    <!-- Summary KPI Cards -->
    <div class="svc-kpi-grid">
        <div class="svc-kpi-card" style="border-top: 3px solid var(--color-primary);">
            <div>
                <p class="svc-kpi-label">{{ __('Total Services') }}</p>
                <h3 class="svc-kpi-value">{{ $stats['total'] }}</h3>
            </div>
            <div class="svc-kpi-icon" style="background: rgba(0, 158, 253, 0.12); color: var(--color-primary);">
                <i class="ri-customer-service-2-line"></i>
            </div>
        </div>

        <div class="svc-kpi-card" style="border-top: 3px solid var(--green);">
            <div>
                <p class="svc-kpi-label">{{ __('Linked Projects') }}</p>
                <h3 class="svc-kpi-value" style="color: var(--green);">{{ $stats['projects'] }}</h3>
            </div>
            <div class="svc-kpi-icon" style="background: rgba(34, 197, 94, 0.12); color: var(--green);">
                <i class="ri-briefcase-4-line"></i>
            </div>
        </div>

        <div class="svc-kpi-card" style="border-top: 3px solid #8b5cf6;">
            <div>
                <p class="svc-kpi-label">{{ __('Bundled Services') }}</p>
                <h3 class="svc-kpi-value" style="color: #8b5cf6;">{{ $stats['bundles'] }}</h3>
            </div>
            <div class="svc-kpi-icon" style="background: rgba(139, 92, 246, 0.14); color: #8b5cf6;">
                <i class="ri-stack-line"></i>
            </div>
        </div>

        <div class="svc-kpi-card" style="border-top: 3px solid var(--orange);">
            <div>
                <p class="svc-kpi-label">{{ __('Average Price') }}</p>
                <h3 class="svc-kpi-value" style="color: var(--orange);">{{ number_format($stats['avg_price'], 2) }}</h3>
            </div>
            <div class="svc-kpi-icon" style="background: rgba(245, 158, 11, 0.14); color: var(--orange);">
                <i class="ri-price-tag-3-line"></i>
            </div>
        </div>
    </div>

    <!-- Header & Search Toolbar -->
    <div class="card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ __('All Services') }}</h3>
                <p style="color: var(--text-secondary); font-size: 0.85rem; margin: 4px 0 0;">{{ __('Manage services you offer to clients') }}</p>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <form method="GET" action="{{ route('admin.services.index') }}" style="display: flex; align-items: center; gap: 8px;">
                    <div class="svc-search-wrap">
                        <i class="ri-search-line"></i>
                        <input type="text" name="q" value="{{ $search }}" class="svc-search-input" placeholder="{{ __('Search service...') }}">
                    </div>
                    <button type="submit" class="btn btn-secondary" style="padding: 8px 12px; font-size: 0.85rem;">
                        <i class="ri-search-line"></i>
                    </button>
                </form>

                <a href="{{ route('admin.services.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class="ri-add-line"></i>
                    <span>{{ __('Add Service') }}</span>
                </a>
            </div>
        </div>
    </div>

    @if($services->count())
        <div class="svc-grid">
            @foreach($services as $service)
                <div class="card svc-card" style="{{ $service->components->count() ? 'border-top-color: #8b5cf6;' : '' }}">
                    <div class="svc-top">
                        <div class="svc-name-wrap">
                            <div class="svc-icon-box" style="{{ $service->components->count() ? 'background: rgba(139,92,246,0.14); color: #a78bfa;' : '' }}">
                                <i class="{{ $service->components->count() ? 'ri-stack-line' : 'ri-customer-service-2-line' }}"></i>
                            </div>
                            <h4 class="svc-name">{{ $service->name }}</h4>
                        </div>
                        <span class="svc-price">{{ number_format($service->default_price, 2) }}</span>
                    </div>

                    <p class="svc-desc">{{ Str::limit($service->description, 110) ?: __('No description added.') }}</p>

                    @if($service->components->count())
                        <div>
                            <div class="svc-label">{{ __('Made of') }}</div>
                            @foreach($service->components as $c)
                                <span class="svc-chip">{{ $c->name }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="svc-stats">
                        <span class="svc-stat-pill">
                            <i class="ri-briefcase-4-line"></i>
                            <strong>{{ $service->projects_count }}</strong> {{ __('Projects') }}
                        </span>
                        <span class="svc-stat-pill">
                            <i class="ri-team-line"></i>
                            <strong>{{ $service->users_count }}</strong> {{ __('Employees') }}
                        </span>
                        <div class="svc-actions">
                            <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-icon btn-secondary" title="{{ __('Edit Service') }}" style="text-decoration: none;">
                                <i class="ri-edit-2-line"></i>
                            </a>
                            <form id="delete-service-form-{{ $service->id }}" action="{{ route('admin.services.destroy', $service->id) }}" method="POST" style="margin: 0; display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-icon" title="{{ __('Delete Service') }}" onclick="showGlobalConfirmPopup('delete-service-form-{{ $service->id }}', '{{ __('Are you sure you want to delete this service?') }}')">
                                    <i class="ri-delete-bin-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card" style="text-align: center; padding: 48px 20px;">
            <i class="ri-customer-service-2-line" style="font-size: 3rem; color: var(--text-secondary); opacity: 0.45; margin-bottom: 10px; display: block;"></i>
            <p style="color: var(--text-secondary); margin: 0;">{{ __('No services found. Add your first service!') }}</p>
        </div>
    @endif

    @if($services->hasPages())
        <div style="margin-top: 12px;">
            {{ $services->links() }}
        </div>
    @endif
@endsection
