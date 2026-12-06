@extends('layouts.app')

@section('title', __('My Profile'))
@section('page_header', __('My Profile'))

@section('sidebar_menu')
    @include('layouts.sidebar_partner')
@endsection

@section('content')
    <div style="max-width: 640px; margin: 0 auto;">
        <div class="card" style="padding: 22px 24px; margin-bottom: 20px; display: flex; align-items: center; gap: 16px;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(0, 158, 253, 0.14); color: var(--color-primary); display: flex; align-items: center; justify-content: center; font-size: 1.6rem; font-weight: 700; flex-shrink: 0;">
                {{ mb_strtoupper(mb_substr($partner->name, 0, 1)) }}
            </div>
            <div>
                <h3 style="margin: 0 0 4px; font-family: var(--font-title); font-weight: 700;">{{ $partner->name }}</h3>
                <div style="color: var(--text-secondary); font-size: 0.88rem;">
                    <span>{{ __('Partner') }}</span>
                    @if($partner->username) · <span>{{ '@' . $partner->username }}</span> @endif
                </div>
            </div>
        </div>

        <div class="card" style="padding: 24px;">
            <form method="POST" action="{{ route('partner.profile.update') }}">
                @csrf @method('PUT')
                @include('partners._profile_fields', ['user' => $partner, 'fields' => [
                    ['name', __('Name'), 'text', true],
                    ['phone', __('Phone'), 'text', false],
                    ['username', __('Username'), 'text', true],
                ]])
                <div style="display: flex; justify-content: flex-end; margin-top: 22px;">
                    <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px;">
                        <i class="ri-save-line"></i> {{ __('Save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
