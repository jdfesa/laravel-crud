@extends('layout')

@section('title', $book->title)

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h3">{{ $book->title }}</h1>
            <p class="mb-1">Autor: {{ $book->author }}</p>
            <p class="mb-1">Año: {{ $book->year }}</p>
            <p>@include('books.status')</p>

            <a class="btn btn-primary" href="{{ route('books.edit', $book) }}">Editar</a>
            <a class="btn btn-outline-secondary" href="{{ route('books.index') }}">Volver</a>
        </div>
    </div>
@endsection
