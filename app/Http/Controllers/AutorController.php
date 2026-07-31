<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AutorController extends Controller
{
    public function index(): View
    {
        $autores = Autor::withCount('libros')->orderBy('nombre')->paginate(10);

        return view('autores.index', compact('autores'));
    }

    public function create(): View
    {
        return view('autores.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'nacionalidad' => ['nullable', 'string', 'max:255'],
            'fecha_nacimiento' => ['nullable', 'date'],
        ]);

        Autor::create($data);

        return redirect()->route('autores.index')->with('status', 'Autor creado correctamente.');
    }

    public function edit(Autor $autor): View
    {
        return view('autores.edit', compact('autor'));
    }

    public function update(Request $request, Autor $autor): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'nacionalidad' => ['nullable', 'string', 'max:255'],
            'fecha_nacimiento' => ['nullable', 'date'],
        ]);

        $autor->update($data);

        return redirect()->route('autores.index')->with('status', 'Autor actualizado correctamente.');
    }

    public function destroy(Autor $autor): RedirectResponse
    {
        $autor->delete();

        return redirect()->route('autores.index')->with('status', 'Autor eliminado.');
    }
}
