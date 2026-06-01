<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::orderBy('libro_id', 'desc')->paginate(10);

        return view('libros.index', compact('libros'));
    }

    public function create()
    {
        return view('libros.create');
    }

    public function store(Request $request)
    {
    $request->validate([
        'titulo' => 'required|string|max:255',
        'autor' => 'required|string|max:255',
        'editora' => 'required|string|max:255',
        'genero' => 'required|string|max:255',
        'isbn' => 'required|string|max:50|unique:libros,isbn',
    ], [
        'isbn.unique' => 'El ISBN ingresado ya está registrado.',
        'isbn.required' => 'El ISBN es obligatorio.',
        'titulo.required' => 'El título es obligatorio.',
        'autor.required' => 'El autor es obligatorio.',
        'editora.required' => 'La editora es obligatoria.',
        'genero.required' => 'El género es obligatorio.',
]);

        Libro::create($request->only([
            'titulo',
            'autor',
            'editora',
            'genero',
            'isbn',
        ]));

        return redirect()
            ->route('libros.index')
            ->with('success', 'Libro registrado correctamente.');
    }

    public function show(Libro $libro)
    {
        return view('libros.show', compact('libro'));
    }

    public function edit(Libro $libro)
    {
        return view('libros.edit', compact('libro'));
    }

    public function update(Request $request, Libro $libro)
    {
        $request->validate([
        'titulo' => 'required|string|max:255',
        'autor' => 'required|string|max:255',
        'editora' => 'required|string|max:255',
        'genero' => 'required|string|max:255',
        'isbn' => 'required|string|max:50|unique:libros,isbn,' . $libro->libro_id . ',libro_id',
    ], [
        'isbn.unique' => 'El ISBN ingresado ya está registrado.',
        'isbn.required' => 'El ISBN es obligatorio.',
        'titulo.required' => 'El título es obligatorio.',
        'autor.required' => 'El autor es obligatorio.',
        'editora.required' => 'La editora es obligatoria.',
        'genero.required' => 'El género es obligatorio.',
    ]);

        $libro->update($request->only([
            'titulo',
            'autor',
            'editora',
            'genero',
            'isbn',
        ]));

        return redirect()
            ->route('libros.index')
            ->with('success', 'Libro actualizado correctamente.');
    }

    public function destroy(Libro $libro)
    {
        try {
            $libro->delete();

            return redirect()
                ->route('libros.index')
                ->with('success', 'Libro eliminado correctamente.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('libros.index')
                ->with('error', 'No se puede eliminar el libro porque tiene préstamos relacionados.');
        }
    }

    public function exportarHistorialPorIsbn(Request $request): StreamedResponse
    {
        $request->validate([
            'isbn' => 'required|string|max:50',
        ]);

        $isbn = $request->input('isbn');

        $registros = DB::select('CALL sp_historial_libro_por_isbn(?)', [$isbn]);

        $fileName = 'historial_libro_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $isbn) . '.csv';

        return response()->streamDownload(function () use ($registros) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID Libro',
                'Titulo',
                'Autor',
                'Editora',
                'Genero',
                'ISBN',
                'ID Usuario',
                'Nombre',
                'Apellidos',
                'Email',
                'Matricula',
                'Veces prestado',
            ]);

            foreach ($registros as $registro) {
                fputcsv($handle, [
                    $registro->libro_id,
                    $registro->titulo,
                    $registro->autor,
                    $registro->editora,
                    $registro->genero,
                    $registro->isbn,
                    $registro->usuario_id,
                    $registro->nombre,
                    $registro->apellidos,
                    $registro->email,
                    $registro->matricula,
                    $registro->veces_prestado,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }
}