<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    private array $data = ['title' => 'Rayuela', 'author' => 'Julio Cortázar', 'year' => 1963, 'available' => 0];

    public function test_full_crud(): void
    {
        $this->get('/books')->assertOk()->assertSee('Todavía no hay libros.');
        $this->get('/books/create')->assertOk();

        $this->post('/books', $this->data)->assertRedirect('/books');
        $book = Book::sole();
        $this->get('/books')->assertSee('Rayuela')->assertSee('Prestado');
        $this->get("/books/$book->id")->assertOk()->assertSee('Julio Cortázar');
        $this->get("/books/$book->id/edit")->assertOk()->assertSee('<option value="0" selected>', false);

        $this->put("/books/$book->id", ['title' => 'Bestiario', 'available' => 1] + $this->data)->assertRedirect('/books');
        $this->assertDatabaseHas('books', ['id' => $book->id, 'title' => 'Bestiario', 'available' => 1]);

        $this->delete("/books/$book->id")->assertRedirect('/books');
        $this->assertDatabaseEmpty('books');
    }

    public function test_invalid_book_is_not_saved(): void
    {
        app()->setLocale('es');

        $this->post('/books', ['title' => '', 'year' => date('Y') + 1] + $this->data)
            ->assertSessionHasErrors(['title' => 'El campo título es obligatorio.', 'year']);
        $this->assertDatabaseEmpty('books');
    }
}
