<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Muestra la lista de libros
    public function index()
    {
        $books = Book::orderBy('title')->get();

        return view('books.index', ['books' => $books]);
    }

    // Muestra el formulario para crear
    public function create()
    {
        return view('books.create');
    }

    // Guarda el libro nuevo
    public function store(Request $request)
    {
        Book::create($this->validateBook($request));

        return redirect()->route('books.index')->with('success', 'Libro guardado.');
    }

    // Muestra un libro
    public function show(Book $book)
    {
        return view('books.show', ['book' => $book]);
    }

    // Muestra el formulario para editar
    public function edit(Book $book)
    {
        return view('books.edit', ['book' => $book]);
    }

    // Guarda los cambios de un libro
    public function update(Request $request, Book $book)
    {
        $book->update($this->validateBook($request));

        return redirect()->route('books.index')->with('success', 'Libro actualizado.');
    }

    // Elimina un libro
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Libro eliminado.');
    }

    // Reglas que comparten store y update
    private function validateBook(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer|min:1|max:'.date('Y'),
            'available' => 'required|boolean',
        ]);
    }
}
