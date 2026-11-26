@extends('layouts.app')

@section('title', $project->name)
@section('page_header', $project->partner->name . ' — ' . $project->name)

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <p><a href="{{ route('admin.partners.show', $project->partner) }}" style="color: var(--text-secondary);"><i class="ri-arrow-go-back-line"></i> {{ $project->partner->name }}</a></p>

    @include('partners._tabs', ['scope' => 'admin', 'section' => $section])

    @if($section === 'overview') @include('partners._summary') @include('partners._charts') @endif

    @if($section === 'installments')
    {{-- Payments: the partner pays any amount at any time --}}
    <div class="card" style="margin-bottom: 24px;">
        <h4 style="margin: 0 0 12px;">{{ __('Payments') }}</h4>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>{{ __('Amount') }}</th><th>{{ __('Payment Date') }}</th><th>{{ __('Notes') }}</th><th></th></tr></thead>
                <tbody>
                    @forelse($project->installments->sortByDesc('paid_at') as $i)
                        <tr>
                            <td><strong style="color: var(--green);">{{ number_format($i->amount, 2) }}</strong></td>
                            <td>{{ $i->paid_at?->format('Y-m-d') }}</td>
                            <td>{{ $i->notes ?: '-' }}</td>
                            <td>
                                <form id="del-inst-{{ $i->id }}" method="POST" action="{{ route('admin.partner-projects.installments.destroy', $i) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-icon" onclick="showGlobalConfirmPopup('del-inst-{{ $i->id }}', '{{ __('Are you sure?') }}')"><i class="ri-delete-bin-fill"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align: center; color: var(--text-secondary);">{{ __('No payments yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <form method="POST" action="{{ route('admin.partner-projects.installments.store', $project) }}" class="inline-form">
            @csrf
            <div class="form-group"><label class="form-label">{{ __('Amount') }}</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
            <div class="form-group"><label class="form-label">{{ __('Payment Date') }}</label><input type="date" name="paid_at" class="form-control" required value="{{ now()->toDateString() }}"></div>
            <div class="form-group"><label class="form-label">{{ __('Notes') }}</label><input type="text" name="notes" class="form-control"></div>
            <button class="btn btn-primary"><i class="ri-add-line"></i> {{ __('Add Payment') }}</button>
        </form>
    </div>
    @endif

    @if($section === 'sales')
    {{-- Sales --}}
    <div class="card" style="margin-bottom: 24px;">
        <h4 style="margin: 0 0 12px;">{{ __('Sales') }}</h4>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Edition') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Price') }}</th><th>{{ __('Paid') }}</th><th>{{ __('Remaining') }}</th><th></th></tr></thead>
                <tbody>
                    @forelse($project->sales as $s)
                        <tr>
                            <td>{{ $s->sold_at->format('Y-m-d') }}</td>
                            <td>{{ $s->edition }}</td>
                            <td>{{ $s->customer_name ?: '-' }}</td>
                            <td>{{ number_format($s->amount, 2) }}</td>
                            <td style="color: var(--green);">{{ number_format($s->paid_total, 2) }}</td>
                            <td style="color: {{ $s->remaining > 0 ? 'var(--orange)' : 'var(--green)' }};">{{ number_format($s->remaining, 2) }}</td>
                            <td>
                                <form id="del-sale-{{ $s->id }}" method="POST" action="{{ route('admin.partner-projects.sales.destroy', $s) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-icon" onclick="showGlobalConfirmPopup('del-sale-{{ $s->id }}', '{{ __('Are you sure?') }}')"><i class="ri-delete-bin-fill"></i></button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="7" style="padding-top: 0;">
                                <details>
                                    <summary style="cursor: pointer; color: var(--color-primary-light); font-size: 0.85rem;">{{ __('Payments') }} ({{ $s->payments->count() }})</summary>
                                    @foreach($s->payments as $pay)
                                        <div style="display: flex; gap: 14px; align-items: center; padding: 6px 0;">
                                            <span>{{ $pay->paid_at->format('Y-m-d') }}</span>
                                            <strong>{{ number_format($pay->amount, 2) }}</strong>
                                            <span style="color: var(--text-secondary);">{{ $pay->notes }}</span>
                                            <form id="del-pay-{{ $pay->id }}" method="POST" action="{{ route('admin.partner-projects.sales.payments.destroy', $pay) }}">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-icon" onclick="showGlobalConfirmPopup('del-pay-{{ $pay->id }}', '{{ __('Are you sure?') }}')"><i class="ri-delete-bin-fill"></i></button>
                                            </form>
                                        </div>
                                    @endforeach
                                    @if($s->remaining > 0)
                                        <form method="POST" action="{{ route('admin.partner-projects.sales.payments.store', $s) }}" class="inline-form" style="margin-top: 10px; padding-top: 12px;">
                                            @csrf
                                            <div class="form-group"><label class="form-label">{{ __('Amount') }}</label><input type="number" step="0.01" min="0.01" max="{{ $s->remaining }}" name="amount" class="form-control" required value="{{ $s->remaining }}"></div>
                                            <div class="form-group"><label class="form-label">{{ __('Date') }}</label><input type="date" name="paid_at" class="form-control" required value="{{ now()->toDateString() }}"></div>
                                            <div class="form-group"><label class="form-label">{{ __('Notes') }}</label><input type="text" name="notes" class="form-control"></div>
                                            <button class="btn btn-primary"><i class="ri-add-line"></i> {{ __('Add Payment') }}</button>
                                        </form>
                                    @endif
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align: center; color: var(--text-secondary);">{{ __('No sales yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <form method="POST" action="{{ route('admin.partner-projects.sales.store', $project) }}" class="inline-form">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('Edition') }}</label>
                <input type="text" name="edition" list="editions" class="form-control" required>
                <datalist id="editions">@foreach(\App\Models\PartnerProject::EDITIONS as $e)<option value="{{ $e }}">@endforeach</datalist>
            </div>
            <div class="form-group"><label class="form-label">{{ __('Customer') }}</label><input type="text" name="customer_name" class="form-control"></div>
            <div class="form-group"><label class="form-label">{{ __('Price') }}</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
            <div class="form-group"><label class="form-label">{{ __('Paid Now') }}</label><input type="number" step="0.01" min="0" name="paid_now" class="form-control" placeholder="0"></div>
            <div class="form-group"><label class="form-label">{{ __('Date') }}</label><input type="date" name="sold_at" class="form-control" required value="{{ now()->toDateString() }}"></div>
            <button class="btn btn-primary"><i class="ri-add-line"></i> {{ __('Add Sale') }}</button>
        </form>
    </div>
    @endif


    @if($section === 'settings')
    {{-- Terms and contract --}}
    <div class="card" style="margin-bottom: 24px;">
        <h4 style="margin: 0 0 16px;">{{ __('Project Terms & Contract') }}</h4>
        <form method="POST" action="{{ route('admin.partner-projects.update', $project) }}">
            @csrf @method('PUT')
            @include('admin.partners._project_fields', ['p' => $project])
            <button type="submit" class="btn btn-primary" style="margin-top: 16px;"><i class="ri-save-line"></i> {{ __('Save') }}</button>
        </form>
        <form id="del-project" method="POST" action="{{ route('admin.partner-projects.destroy', $project) }}" style="margin-top: 12px;">
            @csrf @method('DELETE')
            <button type="button" class="btn btn-danger" onclick="showGlobalConfirmPopup('del-project', '{{ __('Are you sure you want to delete this project?') }}')"><i class="ri-delete-bin-fill"></i> {{ __('Delete Project') }}</button>
        </form>
    </div>
    @endif
@endsection
