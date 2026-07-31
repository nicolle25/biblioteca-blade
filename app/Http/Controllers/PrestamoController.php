<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrestamoController extends Controller
{
    public function index(): View
    {
        $prestamos = Prestamo::with('libro')->latest('fecha_prestamo')->paginate(10);

        return view('prestamos.index', compact('prestamos'));
    }

    public function create(): View
    {
        $libros = Libro::where('disponible', true)->orderBy('titulo')->get();

        return view('prestamos.create', compact('libros'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'libro_id' => ['required', 'exists:libros,id'],
            'nombre_prestatario' => ['required', 'string', 'max:255'],
            'fecha_prestamo' => ['required', 'date'],
            'fecha_devolucion_estimada' => ['required', 'date', 'after_or_equal:fecha_prestamo'],
        ]);

        Prestamo::create($data);

        Libro::where('id', $data['libro_id'])->update(['disponible' => false]);

        return redirect()->route('prestamos.index')->with('status', 'Préstamo registrado.');
    }

    public function devolver(Prestamo $prestamo): RedirectResponse
    {
        $prestamo->update(['fecha_devolucion_real' => now()]);
        $prestamo->libro()->update(['disponible' => true]);

        return redirect()->route('prestamos.index')->with('status', 'Devolución registrada.');
    }

    public function destroy(Prestamo $prestamo): RedirectResponse
    {
        $prestamo->delete();

        return redirect()->route('prestamos.index')->with('status', 'Préstamo eliminado.');
    }
}
