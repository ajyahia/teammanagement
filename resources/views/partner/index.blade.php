@extends('layouts.app')

@section('title', __('My Projects'))
@section('page_header', __('My Projects'))

@section('sidebar_menu')
    @include('layouts.sidebar_partner')
@endsection

@section('content')
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; align-items: start;">
        @forelse($projects as $project)
            <div class="card" style="padding: 24px;">
                <h4 style="margin: 0 0 14px; color: var(--color-primary-light);"><i class="ri-briefcase-4-fill"></i> {{ $project->name }}</h4>
                <div style="font-size: 0.9rem; line-height: 2;">
                    <div>{{ __('Your Share') }}: <strong>{{ $project->partner_percent }}%</strong></div>
                    <div>{{ __('Total Sales Income') }}: <strong>{{ number_format($project->total_sales, 2) }}</strong></div>
                    <div>{{ __('Partner Net After Charity') }}: <strong style="color: var(--green);">{{ number_format($project->partner_net, 2) }}</strong></div>
                    <div>{{ __('Remaining') }}: <strong>{{ number_format($project->installments_remaining, 2) }}</strong></div>
                </div>
                <a href="{{ route('partner.projects.show', $project) }}" class="btn btn-secondary" style="width: 100%; text-align: center; margin-top: 16px;">{{ __('View Details') }}</a>
            </div>
        @empty
            <div class="card"><p style="margin: 0; color: var(--text-secondary);">{{ __('No projects yet.') }}</p></div>
        @endforelse
    </div>
@endsection
