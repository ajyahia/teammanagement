@extends('layouts.app')

@section('title', __('Messages'))
@section('page_header', $project->partner->name . ' — ' . $project->name)

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <p style="display: flex; gap: 16px; flex-wrap: wrap;">
        <a href="{{ route('admin.partner-messages.index') }}" style="color: var(--text-secondary);"><i class="ri-arrow-go-back-line"></i> {{ __('Partner Messages') }}</a>
        <a href="{{ route('admin.partner-projects.show', $project) }}" style="color: var(--text-secondary);"><i class="ri-briefcase-4-line"></i> {{ __('Project') }}</a>
    </p>
    @include('partners._tabs', ['scope' => 'admin', 'section' => 'messages'])
    @include('partners._messages', ['action' => route('admin.partner-projects.messages.store', $project), 'me' => 'admin'])
@endsection
