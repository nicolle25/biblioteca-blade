# Biblioteca - CRUD con Laravel (Blade)

Aplicación de gestión de biblioteca hecha con Laravel + Blade + Bootstrap.
Permite administrar **Autores**, **Libros** y **Préstamos** (CRUD completo).

## Modelo de datos

- **Autor**: nombre, nacionalidad, fecha de nacimiento → tiene muchos Libros.
- **Libro**: título, ISBN, año de publicación, disponibilidad → pertenece a un Autor, tiene muchos Préstamos.
- **Préstamo**: prestatario, fecha de préstamo, fecha estimada/real de devolución → pertenece a un Libro.

## Cómo levantar el proyecto

Este repositorio contiene el código propio de la app (modelos, controladores,
migraciones, rutas y vistas). Para ejecutarlo, créalo sobre un esqueleto
nuevo de Laravel:

```bash
# 1. Crear un proyecto Laravel nuevo
composer create-project laravel/laravel:^11.0 biblioteca-blade-app
cd biblioteca-blade-app

# 2. Copiar dentro las carpetas de este repo (app, database, resources, routes),
#    sobrescribiendo los archivos correspondientes

# 3. Configurar variables de entorno
cp .env.example .env
php artisan key:generate
# Edita .env con tus datos de base de datos (MySQL/SQLite)

# 4. Ejecutar migraciones y datos de ejemplo
php artisan migrate --seed

# 5. Levantar el servidor
php artisan serve
```

Luego visita `http://127.0.0.1:8000` para ver el listado de libros.

## Funcionalidades

- CRUD completo de Autores, Libros y Préstamos.
- Relaciones Eloquent (Autor → Libros → Préstamos).
- Validación de formularios (ISBN único, fechas coherentes, etc).
- Búsqueda de libros por título.
- Registro y devolución de préstamos, con actualización automática de disponibilidad.
- Paginación en todos los listados.
