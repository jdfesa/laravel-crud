# Biblioteca: CRUD en Laravel 13

Proyecto para la materia Programación Orientada a Objetos. Muestra el patrón
Modelo-Vista-Controlador (MVC) con una sola entidad: libros.

## Plataforma

| Herramienta | Versión |
|---|---|
| Sistema operativo | Debian 13 |
| PHP | 8.4 |
| Composer | 2.8 |
| Laravel | 13 |
| Base de datos | SQLite |
| Diseño | Bootstrap 5.3 |

**¿Por qué no XAMPP?** Laravel 13 necesita PHP 8.3 o superior y el XAMPP que
encontramos trae PHP 8.2. Por eso PHP se instala desde los repositorios de Debian.

## 1. Instalar los requisitos

```bash
sudo apt install php-cli php-sqlite3 php-mbstring php-xml php-curl php-zip unzip composer
```

| Paquete | Para qué sirve |
|---|---|
| `php-cli` | Ejecuta PHP y los comandos `php artisan` |
| `php-sqlite3` | Permite que PHP use SQLite |
| `php-mbstring` | Maneja textos con acentos y ñ |
| `php-xml` | Lee y escribe XML; Laravel lo exige |
| `php-curl` | Permite que PHP haga peticiones por internet |
| `php-zip` y `unzip` | Descomprimen lo que descarga Composer |
| `composer` | Descarga Laravel y las librerías de PHP |

## 2. Cómo se creó el proyecto

```bash
composer create-project "laravel/laravel:^13.0" laravel-crud

# Crea el modelo, la migración y el controlador
php artisan make:model Book --migration --controller --resource
```

Bootstrap es un solo archivo, `public/css/bootstrap.min.css`, y se importa en
`resources/views/layout.blade.php`. Está dentro del proyecto para que funcione sin internet.

## 3. Ponerlo en marcha en otra máquina

Dentro de la carpeta del proyecto:

```bash
composer install                  # descarga las librerías en vendor/
cp .env.example .env              # crea la configuración local
php artisan key:generate          # genera la clave de la aplicación
touch database/database.sqlite    # crea el archivo de la base de datos
php artisan migrate               # crea las tablas
php artisan serve                 # inicia el servidor
```

Abrir <http://localhost:8000/books>.

Para ejecutar las pruebas: `php artisan test`.

## Recorrido de una petición

Ejemplo: el navegador pide la lista de libros en `/books`.

```mermaid
flowchart LR
    N(["Navegador<br/>localhost:8000/books"])
    R["1 · Ruta<br/>routes/web.php"]
    C["2 · Controlador<br/>BookController.php<br/>método index"]
    M["3 · Modelo<br/>Book.php"]
    D[("Base de datos<br/>tabla books")]
    V["4 · Vista<br/>index.blade.php<br/>arma el HTML"]

    N -->|"quiero ver /books<br/>(petición GET)"| R
    R -->|"llama al<br/>método index"| C
    C -->|"pide los libros"| M
    M <-->|"consulta"| D
    M -->|"devuelve los libros"| C
    C -->|"le pasa los libros"| V
    V -->|"HTML: se ve la lista"| N
```

**Cómo leerlo:** seguir los números del 1 al 4.

1. La **ruta** recibe el pedido.
2. El **controlador** lo atiende.
3. El **modelo** trae los libros.
4. La **vista** los muestra.

| Orden | Archivo | Qué hace |
|---|---|---|
| 1 | `routes/web.php` | Une la URL con el controlador |
| 2 | `app/Http/Controllers/BookController.php` | Le pide los libros al modelo |
| 3 | `app/Models/Book.php` | Consulta la tabla `books` |
| 4 | `resources/views/books/index.blade.php` | Muestra los libros en HTML |

Las demás operaciones siguen un camino parecido. Cambian la petición y el método del controlador:

| Petición | Para qué | Método del controlador |
|---|---|---|
| GET | Ver libros | `index` |
| POST | Crear un libro | `store` |
| PUT | Actualizar un libro | `update` |
| DELETE | Eliminar un libro | `destroy` |

## Conexión a la base de datos

Se configura en el archivo `.env`:

```env
DB_CONNECTION=sqlite
```

SQLite guarda todo en `database/database.sqlite`, por eso no necesita servidor,
usuario ni contraseña. El archivo `.env` no se sube a GitHub porque puede tener
claves; `.env.example` sirve de plantilla.
