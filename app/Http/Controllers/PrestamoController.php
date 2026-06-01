<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\UsuarioBiblioteca;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index()
    {
        $prestamos = Prestamo::with(['libro', 'usuario'])
            ->orderBy('historial_id', 'desc')
            ->paginate(10);

        return view('prestamos.index', compact('prestamos'));
    }

    public function create()
    {
        $libros = Libro::orderBy('titulo')->get();
        $usuarios = UsuarioBiblioteca::orderBy('nombre')->get();

        return view('prestamos.create', compact('libros', 'usuarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'libro_id' => 'required|exists:libros,libro_id',
            'usuario_id' => 'required|exists:usuario_bibliotecas,usuario_id',
            'prestamo' => 'required|date',
            'devolucion' => 'nullable|date|after_or_equal:prestamo',
        ]);

        Prestamo::create($request->only([
            'libro_id',
            'usuario_id',
            'prestamo',
            'devolucion',
        ]));

        return redirect()
            ->route('prestamos.index')
            ->with('success', 'Préstamo registrado correctamente.');
    }

    public function show(Prestamo $prestamo)
    {
        $prestamo->load(['libro', 'usuario']);

        return view('prestamos.show', compact('prestamo'));
    }

    public function edit(Prestamo $prestamo)
    {
        $libros = Libro::orderBy('titulo')->get();
        $usuarios = UsuarioBiblioteca::orderBy('nombre')->get();

        return view('prestamos.edit', compact('prestamo', 'libros', 'usuarios'));
    }

    public function update(Request $request, Prestamo $prestamo)
    {
        $request->validate([
            'libro_id' => 'required|exists:libros,libro_id',
            'usuario_id' => 'required|exists:usuario_bibliotecas,usuario_id',
            'prestamo' => 'required|date',
            'devolucion' => 'nullable|date|after_or_equal:prestamo',
        ]);

        $prestamo->update($request->only([
            'libro_id',
            'usuario_id',
            'prestamo',
            'devolucion',
        ]));

        return redirect()
            ->route('prestamos.index')
            ->with('success', 'Préstamo actualizado correctamente.');
    }

    public function destroy(Prestamo $prestamo)
    {
        $prestamo->delete();

        return redirect()
            ->route('prestamos.index')
            ->with('success', 'Préstamo eliminado correctamente.');
    }
}