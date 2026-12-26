@extends('layout')

@section('title', 'Nuevo libro')

@section('content')
    <h1 class="h3 mb-3">Nuevo libro</h1>

    <form class="card card-body shadow-sm" method="POST" action="{{ route('books.store') }}">
        @csrf
        @include('books.fields')
    </form>
@endsection
