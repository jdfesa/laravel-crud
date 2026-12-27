# Explicación del proyecto

Escribí esta guía para repasar cómo funciona este CRUD. Va de lo más simple a lo más complejo, y
cada parte se apoya en la anterior. Para instalarlo y ponerlo en marcha está el
[README](../README.md).

1. [Qué hace el proyecto](#1-qué-hace-el-proyecto)
2. [La idea de MVC](#2-la-idea-de-mvc)
3. [La ruta](#3-la-ruta)
4. [El controlador](#4-el-controlador)
5. [El modelo](#5-el-modelo)
6. [La base de datos](#6-la-base-de-datos)
7. [La vista](#7-la-vista)
8. [Todo junto: guardar un libro](#8-todo-junto-guardar-un-libro)
9. [Editar y eliminar](#9-editar-y-eliminar)
10. [POO en este código](#10-poo-en-este-código)
11. [Cómo lo construí](#11-cómo-lo-construí)
12. [Otras formas de hacer lo mismo](#12-otras-formas-de-hacer-lo-mismo)
13. [Para repasar](#13-para-repasar)

## 1. Qué hace el proyecto

Es una biblioteca. Permite cargar libros y guardar de cada uno el título, el autor, el año y si está
disponible o prestado.

Es un **CRUD**, que son las cuatro operaciones básicas sobre datos:

| Letra | Operación | En la biblioteca |
|---|---|---|
| **C**reate | Crear | Cargar un libro nuevo |
| **R**ead | Leer | Ver la lista o un libro |
| **U**pdate | Actualizar | Editar un libro |
| **D**elete | Eliminar | Borrar un libro |

## 2. La idea de MVC

MVC separa el código en tres partes: **Modelo** (los datos), **Vista** (la pantalla) y
**Controlador** (el que coordina). Me ayuda pensarlo como un restaurante:

| Parte | En el restaurante | En el proyecto |
|---|---|---|
| Ruta | La carta: qué se puede pedir | [`routes/web.php`](../routes/web.php) |
| Controlador | El mesero: lleva y trae | [`BookController.php`](../app/Http/Controllers/BookController.php) |
| Modelo | La cocina: usa la despensa | [`Book.php`](../app/Models/Book.php) |
| Base de datos | La despensa | La tabla `books` |
| Vista | El plato servido | [`resources/views/books/`](../resources/views/books) |

Si tengo que resumir todo en una frase:

> La ruta llama al controlador, el controlador usa el modelo y le pasa los datos a la vista.

El controlador está en el medio: el modelo no sabe qué pantalla se va a mostrar y la vista no
busca los libros, los recibe. El recorrido está dibujado en el
[README](../README.md#recorrido-de-una-petición).

## 3. La ruta

Une una URL con el código que la atiende. Todo el CRUD sale de una sola línea:

```php
Route::resource('books', BookController::class);
```

Esa línea crea siete rutas:

| Para qué | Petición | Método del controlador |
|---|---|---|
| Ver la lista | GET `/books` | `index` |
| Ver un libro | GET `/books/1` | `show` |
| Ver el formulario de alta | GET `/books/create` | `create` |
| Guardar el libro nuevo | POST `/books` | `store` |
| Ver el formulario de edición | GET `/books/1/edit` | `edit` |
| Guardar los cambios | PUT `/books/1` | `update` |
| Eliminar | DELETE `/books/1` | `destroy` |

El CRUD tiene cuatro operaciones, pero hay siete rutas porque tres de ellas necesitan dos:

| Operación | Rutas que usa | Cuántas |
|---|---|---|
| Crear | `create` muestra el formulario vacío y `store` guarda el libro | 2 |
| Leer | `index` muestra la lista y `show` muestra un libro | 2 |
| Actualizar | `edit` muestra el formulario con los datos y `update` guarda los cambios | 2 |
| Eliminar | `destroy` borra el libro | 1 |

La misma URL puede hacer cosas distintas según la petición: GET `/books` muestra la lista y POST
`/books` guarda un libro.

Si la URL no existe, Laravel responde con un error 404, "no encontrado".

Para ver las rutas en la terminal: `php artisan route:list --path=books`.

## 4. El controlador

Recibe el pedido, usa el modelo y devuelve una vista o redirige a otra página. El método más
simple es el de la lista:

```php
public function index()
{
    $books = Book::orderBy('title')->get();

    return view('books.index', ['books' => $books]);
}
```

1. Le pide al modelo los libros ordenados por título.
2. Se los pasa a la vista `books.index`, que es el archivo `resources/views/books/index.blade.php`.

En `['books' => $books]`, la palabra de la izquierda es el nombre que la variable va a tener en la
vista.

### Cómo encuentra un libro

```php
public function show(Book $book)
{
    return view('books.show', ['book' => $book]);
}
```

En ningún lado escribí la búsqueda. Como el parámetro es de tipo `Book`, Laravel toma el número de
la URL (`/books/1`) y busca ese libro. Si no existe, responde con un error 404.

## 5. El modelo

`Book` representa la tabla `books`. Permite trabajar con ella desde PHP, sin escribir SQL. Esa
parte de Laravel se llama **Eloquent**.

| Lo que escribo | Lo que hace |
|---|---|
| `Book::orderBy('title')->get()` | Trae todos los libros por título |
| `Book::create([...])` | Guarda un libro nuevo |
| `$book->update([...])` | Cambia ese libro |
| `$book->delete()` | Elimina ese libro |

No indiqué el nombre de la tabla: Laravel lo deduce, de `Book` (singular) a `books` (plural).

El archivo tiene solo dos cosas:

- **`$fillable`**: la lista de campos que se pueden guardar de una sola vez con `create` o
  `update`. Es una protección: si alguien agrega un campo extra al formulario, no se guarda.
- **`casts()`**: la base de datos guarda `available` como 1 o 0, y aquí se convierte en `true` o
  `false`.

## 6. La base de datos

### La conexión

Está en el archivo `.env`, que tiene la configuración propia de cada máquina:

```env
DB_CONNECTION=sqlite
```

El camino es: `.env` → `config/database.php` → modelo → base de datos. El archivo de `config/` lee lo
que dice el `.env`, y el modelo usa esa conexión.

Usé **SQLite**, un gestor de base de datos que trabaja directo sobre un archivo:
`database/database.sqlite`. Como no hay un servidor, no necesita dirección, puerto, usuario ni
contraseña. Por eso las demás líneas `DB_` están comentadas con `#`, y Laravel las ignora. Ya vienen
así: desde Laravel 11, un proyecto nuevo usa SQLite.

**Cuidado:** con SQLite no hay que descomentarlas. Con `DB_DATABASE=laravel`, Laravel busca un
archivo llamado `laravel`, no lo encuentra y la página falla.

El `.env` no se sube a GitHub porque puede tener contraseñas. Se sube `.env.example` como plantilla.

### Si quisiera usar MySQL

MySQL es un gestor que funciona como servidor, así que Laravel necesita saber dónde está y con qué
usuario entrar:

| Línea | Qué indica | Valor habitual en XAMPP |
|---|---|---|
| `DB_CONNECTION` | Qué base de datos uso | `mysql` |
| `DB_HOST` | En qué máquina está | `127.0.0.1` (esta misma) |
| `DB_PORT` | Por qué puerto se entra | `3306` |
| `DB_DATABASE` | Cómo se llama la base | el nombre que le puse |
| `DB_USERNAME` | Con qué usuario | `root` |
| `DB_PASSWORD` | Con qué contraseña | vacía |

Los pasos serían:

1. Encender MySQL y crear la base vacía, por ejemplo en phpMyAdmin.
2. En el `.env`, cambiar `sqlite` por `mysql`, quitar los `#` y completar los datos.
3. Ejecutar `php artisan migrate`, que crea las tablas allí.

El modelo, el controlador y las vistas no cambian.

No usé XAMPP porque trae PHP 8.2 y Laravel 13 pide 8.3 o más. También se puede usar un PHP más nuevo
con el MySQL de XAMPP, pero con SQLite no hizo falta.

### La migración

Es el archivo que describe la tabla en PHP. `php artisan migrate` lo lee y la crea:

```php
Schema::create('books', function (Blueprint $table) {
    $table->id();                          // número único de cada libro
    $table->string('title');               // texto corto
    $table->string('author');
    $table->unsignedSmallInteger('year');  // número entero sin negativos
    $table->boolean('available');          // sí o no
    $table->timestamps();                  // fecha de creación y de último cambio
});
```

El método `up` crea la tabla y `down` la borra, por si hay que deshacer la migración.

Para no confundirlos: la **migración** crea la tabla y el **modelo** la usa.

## 7. La vista

Es lo que ve el usuario. Está escrita en **Blade**, el sistema de plantillas de Laravel: HTML que
puede mostrar datos de PHP.

| En Blade | Qué hace |
|---|---|
| `{{ $book->title }}` | Muestra un dato. Si trae HTML, lo muestra como texto y no lo ejecuta |
| `@if` / `@else` | Muestra una cosa u otra |
| `@forelse` / `@empty` | Recorre una lista y tiene un texto por si está vacía |
| `@extends('layout')` | Usa el diseño común |
| `@section` / `@yield` | La vista llena un espacio que el diseño dejó libre |
| `@include('books.fields')` | Inserta otro archivo |

### Para no repetir código

- `layout.blade.php` tiene lo común a todas las páginas: el encabezado, Bootstrap y el mensaje de
  éxito.
- `fields.blade.php` tiene los campos del formulario. Lo usan `create` y `edit`.
- `status.blade.php` tiene la etiqueta "Disponible" o "Prestado". Lo usan `index` y `show`.

Bootstrap es un solo archivo, `public/css/bootstrap.min.css`. Está dentro del proyecto para que
funcione sin internet.

## 8. Todo junto: guardar un libro

Este recorrido usa todas las partes anteriores.

1. GET `/books/create` llama a `create`, que muestra el formulario.
2. Al pulsar **Guardar**, el formulario envía los datos por POST a `/books`.
3. La ruta llama a `store`:

   ```php
   public function store(Request $request)
   {
       Book::create($this->validateBook($request));

       return redirect()->route('books.index')->with('success', 'Libro guardado.');
   }
   ```

4. `validateBook` comprueba los datos.
   - **Si algo está mal**, Laravel vuelve al formulario con los errores y no guarda nada.
   - **Si está bien**, devuelve los datos ya comprobados.
5. `Book::create` guarda el libro en la tabla.
6. `redirect` envía al navegador a la lista, con el mensaje "Libro guardado.".
7. El navegador pide GET `/books` y el libro nuevo ya aparece.

### Los detalles que hay detrás

- **La validación:** `'title' => 'required|string|max:255'` son tres reglas separadas por `|`:
  obligatorio, de texto y de hasta 255 caracteres. El HTML también tiene `required`, pero eso se puede
  saltear desde el navegador; la validación del controlador, no.
- **`old('title')`:** si hay un error, recupera lo que ya se había escrito.
- **Redirigir en vez de mostrar una vista:** así, al recargar la página, el formulario no se envía
  dos veces.
- **`with('success', ...)`:** guarda el mensaje solo para la página siguiente. Lo muestra
  `layout.blade.php`.
- **`@csrf`:** agrega al formulario una clave secreta que prueba que salió de mi página y no de
  otra. Si Laravel no puede comprobar el origen del envío, responde con un error 419.

## 9. Editar y eliminar

**Editar** es casi igual a crear, con tres diferencias:

- El formulario aparece con los datos del libro.
- Usa PUT en lugar de POST.
- Llama a `$book->update(...)` en lugar de `Book::create(...)`.

`store` y `update` comparten `validateBook`, así las reglas están escritas una sola vez.

**Eliminar** es un formulario con un solo botón. Primero el navegador pide confirmación y después
`destroy` ejecuta `$book->delete()`.

**¿Por qué aparece `@method('PUT')` y `@method('DELETE')`?** Los formularios HTML solo pueden enviar
GET y POST. Esa línea agrega un campo oculto para que Laravel sepa cuál es la petición real.

## 10. POO en este código

| Concepto | Qué es | Dónde está |
|---|---|---|
| **Clase** | El molde | `class Book` |
| **Objeto** | Algo hecho con ese molde | Cada `$book` |
| **Atributo** | Un dato del objeto | `$book->title` |
| **Método** | Algo que sabe hacer | `$book->delete()` |
| **Herencia** | Una clase recibe lo que ya tiene otra | `class Book extends Model` |
| **Encapsulamiento** | La clase protege lo interno | `protected $fillable`, `private function validateBook` |
| **Abstracción** | Una base común que no se usa sola | `abstract class Controller` |
| **Polimorfismo** | El mismo método actúa distinto según la clase | `casts()`, que `Book` redefine |

Con un poco más de detalle:

- **Herencia:** nunca escribí `create`, `update` ni `delete`. `Book` los tiene porque hereda de
  `Model`, una clase de Laravel.
- **Encapsulamiento:** `private` significa que solo esa clase lo puede usar; `protected`, esa clase
  y sus hijas; `public`, cualquiera.
- **Abstracción:** de `Controller` no se puede crear un objeto. Existe para que otros controladores
  hereden de ella, como `BookController`.
- **Polimorfismo:** `Model` ya tiene un `casts()` que devuelve una lista vacía. `Book` lo vuelve a
  escribir con lo suyo, y Laravel usa el de `Book`.

## 11. Cómo lo construí

| Paso | Comando o archivo |
|---|---|
| Crear el proyecto | `composer create-project "laravel/laravel:^13.0" laravel-crud` |
| Ver la versión de Laravel | `composer.json` |
| Configurar la base de datos | `.env` |
| Crear la migración | `php artisan make:migration create_books_table` |
| Escribir los campos y crear la tabla | `php artisan migrate` |
| Crear el modelo, en singular | `php artisan make:model Book` |
| Crear el controlador con sus 7 métodos | `php artisan make:controller BookController -r` |
| Crear las rutas | `routes/web.php` |
| Crear el diseño común, con `@yield('content')` | `resources/views/layout.blade.php` |
| Crear las vistas | `resources/views/books/` |
| Ejecutarlo | `php artisan serve` |

Composer descarga Laravel y sus librerías. `artisan` es la herramienta de comandos de Laravel.

La migración, el modelo y el controlador los creé con un solo comando, que hace lo mismo que esos tres:

```bash
php artisan make:model Book --migration --controller --resource
```

## 12. Otras formas de hacer lo mismo

En otros proyectos el mismo CRUD puede estar escrito de otra manera:

| Otra forma | En este proyecto | Por qué |
|---|---|---|
| Escribir las 7 rutas una por una | `Route::resource` | Crea las mismas en una línea |
| `Book::findOrFail($id)` | `Book $book` | Laravel busca el libro solo; en los dos casos, si no existe da 404 |
| `$request->all()` | `$request->validate([...])` | Comprueba los datos antes de guardar |
| `compact('books')` | `['books' => $books]` | Es lo mismo: pasa los datos a la vista |
| `protected $table = 'books'` | No lo escribo | Laravel lo deduce de `Book` |
| Una página para confirmar la eliminación | Un aviso del navegador | Un paso menos |
| Bootstrap desde internet | Bootstrap en `public/css` | Funciona sin conexión |

### Paginación

No está en este proyecto. Sirve para dividir una lista larga en páginas, y se agregaría así:

1. En `index`: `Book::orderBy('title')->paginate(5)`, que trae 5 libros por página.
2. En la vista, después de la tabla: `{{ $books->links() }}`, que muestra los botones.
3. En `AppServiceProvider`, dentro de `boot()`: `Paginator::useBootstrapFive()`, para que los botones
   usen Bootstrap.

## 13. Para repasar

Intento responder antes de abrir cada una.

### Lo básico

<details>
<summary>¿Qué recorrido hace el pedido de <code>/books</code>?</summary>

La ruta llama a `index`, el controlador le pide los libros al modelo, el modelo los busca en la
tabla y el controlador se los pasa a la vista, que arma el HTML.
</details>

<details>
<summary>¿Qué diferencia hay entre GET y POST?</summary>

GET pide ver algo. POST envía datos, por ejemplo para guardar un libro.
</details>

<details>
<summary>¿Qué diferencia hay entre la migración y el modelo?</summary>

La migración crea la tabla. El modelo la usa.
</details>

### Intermedio

<details>
<summary>¿Por qué hay siete rutas si el CRUD tiene cuatro operaciones?</summary>

Leer tiene dos pantallas: la lista y un libro. Crear y editar tienen dos pasos: mostrar el
formulario y guardar.
</details>

<details>
<summary>¿Qué pasa si envío el título vacío?</summary>

La validación falla, no se guarda nada y Laravel vuelve al formulario con el error y con lo que ya
estaba escrito.
</details>

<details>
<summary>¿Qué cambia si paso de SQLite a MySQL?</summary>

Las líneas `DB_` del `.env`, y hay que ejecutar `php artisan migrate`. El resto del código queda
igual.
</details>

### Más difícil

<details>
<summary>¿Quién busca el libro en <code>show(Book $book)</code>?</summary>

Laravel. Toma el número de la URL, busca ese libro y se lo entrega al método. Si no existe, responde
404.
</details>

<details>
<summary>¿Por qué <code>store</code> redirige en vez de devolver una vista?</summary>

Para que al recargar la página no se vuelva a enviar el formulario y se guarde el libro dos veces.
</details>

<details>
<summary>¿Por qué <code>Book</code> tiene <code>delete()</code> si no está escrito en su archivo?</summary>

Por herencia: lo recibe de `Model`.
</details>

<details>
<summary>¿Dónde hay polimorfismo?</summary>

En `casts()`. Existe en `Model` y `Book` lo redefine con su propio comportamiento.
</details>
