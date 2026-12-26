@if ($book->available)
    <span class="badge text-bg-success">Disponible</span>
@else
    <span class="badge text-bg-secondary">Prestado</span>
@endif
