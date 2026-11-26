@extends('layouts.app')

@section('title', __('Messages'))
@section('page_header', __('Messages') . ' — ' . $project->name)

@section('sidebar_menu')
    @include('layouts.sidebar_partner')
@endsection

@section('content')
    @include('partners._tabs', ['scope' => 'partner', 'section' => 'messages'])
    @include('partners._messages', ['action' => route('partner.projects.messages.store', $project), 'me' => 'partner'])
@endsection
