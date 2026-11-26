@extends('layouts.app')

@section('title', __('Messages'))
@section('page_header', $project->client->name . ' — ' . $project->service->name)

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <p style="display: flex; gap: 16px; flex-wrap: wrap;">
        <a href="{{ route('admin.projects.messages.index') }}" style="color: var(--text-secondary);"><i class="ri-arrow-go-back-line"></i> {{ __('Client Messages') }}</a>
        <a href="{{ route('admin.projects.edit', $project) }}" style="color: var(--text-secondary);"><i class="ri-briefcase-4-line"></i> {{ __('Project') }}</a>
    </p>
    @include('partners._messages', ['action' => route('admin.projects.messages.store', $project), 'me' => 'admin', 'partyName' => $project->client->name])
@endsection
