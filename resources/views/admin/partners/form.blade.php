@extends('layouts.app')

@php $editing = $partner->exists; @endphp
@section('title', $editing ? __('Edit Partner') : __('Add Partner'))
@section('page_header', $editing ? __('Edit Partner') : __('Add Partner'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <div class="card" style="max-width: 720px; margin: 0 auto;">
        <h3 style="font-family: var(--font-title); margin-top: 0; margin-bottom: 20px; font-weight: 700;">
            <i class="{{ $editing ? 'ri-edit-2-line' : 'ri-user-add-line' }}" style="color: var(--color-primary);"></i>
            {{ $editing ? __('Edit Partner') : __('Add Partner') }}
        </h3>

        <form method="POST" action="{{ $editing ? route('admin.partners.update', $partner) : route('admin.partners.store') }}">
            @csrf
            @if($editing) @method('PUT') @endif

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                <div class="form-group">
                    <label class="form-label">{{ __('Name') }} <span style="color: red;">*</span></label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name', $partner->name) }}">
                    @error('name')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('Phone') }}</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $partner->phone) }}">
                </div>
            </div>

            <!-- Partner Portal Account Section -->
            <div style="margin-top: 20px; padding: 18px; border-radius: var(--radius-md); background: rgba(0, 158, 253, 0.06); border: 1px solid rgba(0, 158, 253, 0.22);">
                <h4 style="margin: 0 0 6px; font-family: var(--font-title); font-size: 1rem; display: flex; align-items: center; gap: 8px; color: var(--color-primary-light);">
                    <i class="ri-shield-user-line"></i> {{ __('Partner Portal Account') }}
                </h4>
                <p style="margin: 0 0 14px; font-size: 0.82rem; color: var(--text-secondary);">
                    {{ __('Partner Portal Login URL') }}:
                    <code style="color: var(--color-primary-light);">{{ url('/partner/login') }}</code>
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">{{ __('Username') }} <span style="color: red;">*</span></label>
                        <input type="text" name="username" class="form-control" required value="{{ old('username', $partner->username) }}" autocomplete="off">
                        @error('username')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">{{ __('Password') }} @unless($editing)<span style="color: red;">*</span>@endunless</label>
                        <input type="password" name="password" class="form-control" {{ $editing ? '' : 'required' }} minlength="6" autocomplete="new-password" placeholder="{{ $editing ? __('Leave empty to keep the current password') : __('Min 6 characters') }}">
                        @error('password')<span style="color: var(--red); font-size: 0.82rem; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-top: 18px;">
                <label class="form-label">{{ __('Notes') }}</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $partner->notes) }}</textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> {{ __('Save') }}</button>
                <a href="{{ $editing ? route('admin.partners.show', $partner) : route('admin.partners.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
