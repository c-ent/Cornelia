@extends('layouts.app')
@section('title', 'Dashboard — Cornelia')
@section('crumb', 'Dashboard')

@section('content')
<div class="cn-page-header">
    <div>
        <h1 class="cn-page-title">Welcome to Cornelia</h1>
        <p class="cn-page-subtitle">Signed in as {{ auth()->user()->email ?? 'Member' }}</p>
    </div>
    <a href="{{ route('books') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-pill">
        <span>Browse Catalog</span>
        <span class="cn-btn-circle"><i class="ph-light ph-arrow-up-right" aria-hidden="true"></i></span>
    </a>
</div>
@endsection
