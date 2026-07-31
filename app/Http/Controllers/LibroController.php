<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibroController extends Controller
{
    public function index(Request $request): View
    {
        $libros = Libro::with('autor')
            ->when($request->filled('buscar'), function ($query) use ($request) {
                $query->where('titulo', 'like', '%' . $request->string('buscar') . '%');
            })
            ->orderBy('titulo')
            ->paginate(10)
            ->withQueryString();

        return view('libros.index', compact('libros'));
    }

    public function create(): View
    {
        $autores = Autor::orderBy('nombre')->get();

        return view('libros.create', compact('autores'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        Libro::create($data);

        return redirect()->route('libros.index')->with('status', 'Libro creado correctamente.');
    }

    public function show(Libro $libro): View
    {
        $libro->load(['autor', 'prestamos' => fn ($q) => $q->latest('fecha_prestamo')]);

        return view('libros.show', compact('libro'));
    }

    public function edit(Libro $libro): View
    {
        $autores = Autor::orderBy('nombre')->get();

        return view('libros.edit', compact('libro', 'autores'));
    }

    public function update(Request $request, Libro $libro): RedirectResponse
    {
        $data = $this->validateData($request, $libro->id);

        $libro->update($data);

        return redirect()->route('libros.index')->with('status', 'Libro actualizado correctamente.');
    }

    public function destroy(Libro $libro): RedirectResponse
    {
        $libro->delete();

        return redirect()->route('libros.index')->with('status', 'Libro eliminado.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'autor_id' => ['required', 'exists:autores,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'isbn' => [
                'nullable', 'string', 'max:50',
                'unique:libros,isbn' . ($ignoreId ? ",{$ignoreId}" : ''),
            ],
            'anio_publicacion' => ['nullable', 'integer', 'min:1400', 'max:' . date('Y')],
            'disponible' => ['sometimes', 'boolean'],
        ]);
    }
}
