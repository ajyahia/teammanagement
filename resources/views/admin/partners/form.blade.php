@extends('layouts.app')

@php $editing = $partner->exists; @endphp
@section('title', $editing ? __('Edit Partner') : __('Add Partner'))
@section('page_header', $editing ? __('Edit Partner') : __('Add Partner'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <form method="POST" action="{{ $editing ? route('admin.partners.update', $partner) : route('admin.partners.store') }}">
            @csrf
            @if($editing) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">{{ __('Name') }} <span style="color: red;">*</span></label>
                <input type="text" name="name" class="form-control" required value="{{ old('name', $partner->name) }}">
                @error('name')<span style="color: var(--red); font-size: 0.85rem;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Phone') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $partner->phone) }}">
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Username') }} <span style="color: red;">*</span></label>
                <input type="text" name="username" class="form-control" required value="{{ old('username', $partner->username) }}" autocomplete="off">
                @error('username')<span style="color: var(--red); font-size: 0.85rem;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Password') }} @unless($editing)<span style="color: red;">*</span>@endunless</label>
                <input type="password" name="password" class="form-control" {{ $editing ? '' : 'required' }} minlength="6" autocomplete="new-password" placeholder="{{ $editing ? __('Leave empty to keep the current password') : '' }}">
                @error('password')<span style="color: var(--red); font-size: 0.85rem;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Notes') }}</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $partner->notes) }}</textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> {{ __('Save') }}</button>
                <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
