@extends('layouts.app')

@section('title', __('Messages'))
@section('page_header', __('Messages'))

@section('sidebar_menu')
    @include('layouts.sidebar_partner')
@endsection

@section('content')
    @include('partners._conversations', ['projects' => $projects, 'link' => fn($p) => route('partner.projects.messages.show', $p), 'showPartner' => false, 'from' => 'admin'])
@endsection
