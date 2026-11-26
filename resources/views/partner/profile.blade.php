@extends('layouts.app')

@section('title', __('My Profile'))
@section('page_header', __('My Profile'))

@section('sidebar_menu')
    @include('layouts.sidebar_partner')
@endsection

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <form method="POST" action="{{ route('partner.profile.update') }}">
            @csrf @method('PUT')
            @include('partners._profile_fields', ['user' => $partner, 'fields' => [
                ['name', __('Name'), 'text', true],
                ['phone', __('Phone'), 'text', false],
                ['username', __('Username'), 'text', true],
            ]])
            <button type="submit" class="btn btn-primary" style="margin-top: 20px;"><i class="ri-save-line"></i> {{ __('Save') }}</button>
        </form>
    </div>
@endsection
