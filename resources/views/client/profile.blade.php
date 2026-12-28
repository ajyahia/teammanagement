@extends('layouts.app')

@section('title', __('My Profile'))
@section('page_header', __('My Profile'))

@section('sidebar_menu')
    @include('layouts.sidebar_client')
@endsection

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <form method="POST" action="{{ route('client.profile.update') }}">
            @csrf @method('PUT')
            @include('partners._profile_fields', ['user' => $client, 'fields' => [
                ['name', __('Name'), 'text', true],
                ['phone', __('Phone'), 'text', false],
                ['company', __('Company'), 'text', false],
                ['username', __('Username'), 'text', true],
                ['email', __('Email'), 'email', false],
            ]])
            <button type="submit" class="btn btn-primary" style="margin-top: 20px;"><i class="ri-save-line"></i> {{ __('Save') }}</button>
        </form>
    </div>
@endsection
