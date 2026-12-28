@extends('layouts.app')

@section('title', __('Edit Client'))
@section('page_header', __('Edit Client'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <div class="card" style="max-width: 720px; margin: 0 auto;">
        <h3 style="font-family: var(--font-title); margin-top: 0; margin-bottom: 20px; font-weight: 700;">
            <i class="ri-edit-2-line" style="color: var(--color-primary);"></i> {{ __('Edit Client Information') }}
        </h3>

        <form method="POST" action="{{ route('admin.clients.update', $client->id) }}">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                <div class="form-group">
                    <label class="form-label">{{ __('Name') }} <span style="color: red;">*</span></label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name', $client->name) }}">
                    @error('name')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('Company') }}</label>
                    <input type="text" name="company" class="form-control" value="{{ old('company', $client->company) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('Phone') }}</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $client->phone) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $client->email) }}">
                    @error('email')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                </div>
            </div>

            <!-- Client Portal Account Section -->
            <div style="margin-top: 20px; padding: 18px; border-radius: var(--radius-md); background: rgba(0, 158, 253, 0.06); border: 1px solid rgba(0, 158, 253, 0.22);">
                <h4 style="margin: 0 0 6px; font-family: var(--font-title); font-size: 1rem; display: flex; align-items: center; gap: 8px; color: var(--color-primary-light);">
                    <i class="ri-shield-user-line"></i> {{ __('Client Portal Account') }}
                </h4>
                <p style="margin: 0 0 14px; font-size: 0.82rem; color: var(--text-secondary);">
                    {{ __('Client Portal Login URL') }}:
                    <code style="color: var(--color-primary-light);">{{ url('/client/login') }}</code>
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">{{ __('Username') }} <span style="color: red;">*</span></label>
                        <input type="text" name="username" class="form-control" required value="{{ old('username', $client->username) }}" autocomplete="off">
                        @error('username')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">{{ __('Password') }}</label>
                        <input type="password" name="password" class="form-control" minlength="6" autocomplete="new-password" placeholder="{{ $client->password ? __('Leave empty to keep the current password') : __('Set a password (min 6 characters)') }}">
                        @error('password')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-top: 18px;">
                <label class="form-label">{{ __('Notes / Requirements') }}</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $client->notes) }}</textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line"></i> {{ __('Update Client') }}
                </button>
                <a href="{{ route('admin.clients.show', $client->id) }}" class="btn btn-secondary">
                    {{ __('Cancel') }}
                </a>
            </div>
        </form>
    </div>
@endsection
