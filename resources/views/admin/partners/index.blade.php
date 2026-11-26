@extends('layouts.app')

@section('title', __('Partners'))
@section('page_header', __('Partners'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <div class="card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; font-weight: 700;">{{ __('All Partners') }}</h3>
                <p style="color: var(--text-secondary); font-size: 0.85rem; margin-top: 4px;">{{ __('Partners who share products with the company') }}</p>
            </div>
            <a href="{{ route('admin.partners.create') }}" class="btn btn-primary"><i class="ri-add-line"></i> {{ __('Add Partner') }}</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Phone') }}</th>
                        <th>{{ __('Username') }}</th>
                        <th>{{ __('Projects') }}</th>
                        <th style="text-align: center;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partners as $partner)
                        <tr>
                            <td><strong>{{ $partner->name }}</strong></td>
                            <td>{{ $partner->phone ?: '-' }}</td>
                            <td>{{ $partner->username }}</td>
                            <td>{{ $partner->projects_count }}</td>
                            <td>
                                <div style="display: flex; justify-content: center; gap: 8px;">
                                    <a href="{{ route('admin.partners.show', $partner) }}" class="btn-icon btn-primary"><i class="ri-eye-fill"></i></a>
                                    <a href="{{ route('admin.partners.edit', $partner) }}" class="btn-icon btn-secondary"><i class="ri-edit-2-line"></i></a>
                                    <form id="delete-partner-{{ $partner->id }}" action="{{ route('admin.partners.destroy', $partner) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-icon" onclick="showGlobalConfirmPopup('delete-partner-{{ $partner->id }}', '{{ __('Are you sure you want to delete this partner?') }}')"><i class="ri-delete-bin-fill"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align: center; padding: 30px; color: var(--text-secondary);">{{ __('No partners yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($partners->hasPages())<div style="margin-top: 20px;">{{ $partners->links() }}</div>@endif
    </div>
@endsection
