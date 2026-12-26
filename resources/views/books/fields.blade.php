@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- old() recupera lo que se escribió si la validación falla --}}
<div class="mb-3">
    <label class="form-label" for="title">Título</label>
    <input class="form-control" id="title" name="title" value="{{ old('title', $book->title ?? '') }}" maxlength="255" required>
</div>

<div class="mb-3">
    <label class="form-label" for="author">Autor</label>
    <input class="form-control" id="author" name="author" value="{{ old('author', $book->author ?? '') }}" maxlength="255" required>
</div>

<div class="mb-3">
    <label class="form-label" for="year">Año</label>
    <input class="form-control" id="year" name="year" type="number" min="1" max="{{ date('Y') }}" value="{{ old('year', $book->year ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label" for="available">Estado</label>
    <select class="form-select" id="available" name="available">
        <option value="1">Disponible</option>
        <option value="0" @selected(! old('available', $book->available ?? true))>Prestado</option>
    </select>
</div>

<div>
    <button class="btn btn-primary">Guardar</button>
    <a class="btn btn-outline-secondary" href="{{ route('books.index') }}">Cancelar</a>
</div>
