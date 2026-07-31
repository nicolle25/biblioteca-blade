<div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $autor->nombre ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Nacionalidad</label>
    <input type="text" name="nacionalidad" class="form-control" value="{{ old('nacionalidad', $autor->nacionalidad ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Fecha de nacimiento</label>
    <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento', optional($autor->fecha_nacimiento ?? null)->format('Y-m-d')) }}">
</div>
