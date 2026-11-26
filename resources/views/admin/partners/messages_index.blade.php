@extends('layouts.app')

@section('title', __('Partner Messages'))
@section('page_header', __('Partner Messages'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    @include('partners._conversations', ['projects' => $projects->load('messages'), 'link' => fn($p) => route('admin.partner-projects.messages.show', $p), 'showPartner' => true, 'from' => 'partner'])
@endsection
