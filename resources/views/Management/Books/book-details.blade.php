@extends('layouts.app')
@section('title', $book->title . ' — Cornelia')
@section('crumb', 'Books Catalog / ' . $book->title)

@section('content')
    <livewire:book-detail :book="$book" />
@endsection
