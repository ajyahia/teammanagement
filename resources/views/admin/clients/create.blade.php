@extends('layouts.app')

@section('title', __('Add Client'))
@section('page_header', __('Add Client'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <div class="card" style="max-width: 720px; margin: 0 auto;">
        <h3 style="font-family: var(--font-title); margin-top: 0; margin-bottom: 20px; font-weight: 700;">
            <i class="ri-user-add-line" style="color: var(--color-primary);"></i> {{ __('Client Information') }}
        </h3>

        <form method="POST" action="{{ route('admin.clients.store') }}">
            @csrf

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                <div class="form-group">
                    <label class="form-label">{{ __('Name') }} <span style="color: red;">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="{{ __('e.g. John Doe') }}" value="{{ old('name') }}">
                    @error('name')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('Company') }}</label>
                    <input type="text" name="company" class="form-control" placeholder="{{ __('e.g. Acme Corp') }}" value="{{ old('company') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('Phone') }}</label>
                    <input type="text" name="phone" class="form-control" placeholder="{{ __('e.g. +1234567890') }}" value="{{ old('phone') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" class="form-control" placeholder="{{ __('e.g. john@example.com') }}" value="{{ old('email') }}">
                    @error('email')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                </div>
            </div>

            <!-- Client Portal Account Section (just like Partner) -->
            <div style="margin-top: 20px; padding: 18px; border-radius: var(--radius-md); background: rgba(0, 158, 253, 0.06); border: 1px solid rgba(0, 158, 253, 0.22);">
                <h4 style="margin: 0 0 6px; font-family: var(--font-title); font-size: 1rem; display: flex; align-items: center; gap: 8px; color: var(--color-primary-light);">
                    <i class="ri-shield-user-line"></i> {{ __('Client Portal Account') }}
                </h4>
                <p style="margin: 0 0 14px; font-size: 0.82rem; color: var(--text-secondary);">
                    {{ __('The client will use these credentials to log in at') }}
                    <code style="color: var(--color-primary-light);">{{ url('/client/login') }}</code>
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">{{ __('Username') }} <span style="color: red;">*</span></label>
                        <input type="text" name="username" class="form-control" required value="{{ old('username') }}" autocomplete="off" placeholder="{{ __('e.g. ahmed_client') }}">
                        @error('username')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">{{ __('Password') }} <span style="color: red;">*</span></label>
                        <input type="password" name="password" class="form-control" required minlength="6" autocomplete="new-password" placeholder="{{ __('Min 6 characters') }}">
                        @error('password')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-top: 18px;">
                <label class="form-label">{{ __('Notes / Requirements') }}</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="{{ __('Any specific requirements for this client...') }}">{{ old('notes') }}</textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line"></i> {{ __('Save Client') }}
                </button>
                <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">
                    {{ __('Cancel') }}
                </a>
            </div>
        </form>
    </div>
@endsection
