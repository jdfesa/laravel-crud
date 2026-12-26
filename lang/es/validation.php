<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser un texto.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'boolean' => 'El campo :attribute no es válido.',
    'min' => ['numeric' => 'El campo :attribute debe ser :min o mayor.'],
    'max' => [
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],

    'attributes' => [
        'title' => 'título',
        'author' => 'autor',
        'year' => 'año',
        'available' => 'estado',
    ],
];
