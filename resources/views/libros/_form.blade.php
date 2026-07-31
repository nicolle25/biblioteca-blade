<div class="mb-3">
    <label class="form-label">Título</label>
    <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $libro->titulo ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Autor</label>
    <select name="autor_id" class="form-select" required>
        <option value="">Selecciona un autor</option>
        @foreach ($autores as $autor)
            <option value="{{ $autor->id }}" @selected(old('autor_id', $libro->autor_id ?? null) == $autor->id)>{{ $autor->nombre }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">ISBN</label>
    <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $libro->isbn ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Año de publicación</label>
    <input type="number" name="anio_publicacion" class="form-control" value="{{ old('anio_publicacion', $libro->anio_publicacion ?? '') }}">
</div>
<div class="form-check mb-3">
    <input type="checkbox" name="disponible" value="1" class="form-check-input" id="disponible" @checked(old('disponible', $libro->disponible ?? true))>
    <label class="form-check-label" for="disponible">Disponible</label>
</div>
