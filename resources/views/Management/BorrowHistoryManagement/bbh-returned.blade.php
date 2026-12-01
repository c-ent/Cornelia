@extends('layouts.app')
@section('title', 'Returned Books — Cornelia')
@section('crumb', 'Circulation & Catalog / Returned')

@section('content')
    <livewire:admin.borrow-history-manager statusFilter="returned" />
@endsection
