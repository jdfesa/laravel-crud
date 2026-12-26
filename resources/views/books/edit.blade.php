@extends('layout')

@section('title', 'Editar libro')

@section('content')
    <h1 class="h3 mb-3">Editar libro</h1>

    <form class="card card-body shadow-sm" method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')
        @include('books.fields')
    </form>
@endsection
