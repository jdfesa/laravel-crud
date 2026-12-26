<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // Únicos campos que se pueden guardar desde un formulario
    protected $fillable = ['title', 'author', 'year', 'available'];

    // La base de datos guarda 1 o 0; aquí se convierte en true o false
    protected function casts(): array
    {
        return ['available' => 'boolean'];
    }
}
