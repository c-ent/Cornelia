@extends('layouts.app')
@section('title', 'Borrowed Books — Cornelia')
@section('crumb', 'Circulation & Catalog / Borrowed')

@section('content')
    <livewire:admin.borrow-history-manager statusFilter="borrowed" />
@endsection
