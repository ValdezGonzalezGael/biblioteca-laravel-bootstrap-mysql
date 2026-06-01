@extends('layouts.app')

@section('title', 'Libros')

@section('content')

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h1 class="h4 mb-0">Listado de Libros</h1>

        <a href="{{ route('libros.create') }}" class="btn btn-success">
            Nuevo Libro
        </a>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form
            action="{{ route('libros.exportarHistorialPorIsbn') }}"
            method="POST"
            class="row g-2 mb-4"
        >
            @csrf

            <div class="col-md-4">
                <input
                    type="text"
                    name="isbn"
                    class="form-control"
                    placeholder="Ingrese ISBN"
                    required
                >
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    Exportar historial CSV
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Editora</th>
                        <th>Género</th>
                        <th>ISBN</th>
                        <th style="width: 230px;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($libros as $libro)
                    <tr>
                        <td>{{ $libro->libro_id }}</td>
                        <td>{{ $libro->titulo }}</td>
                        <td>{{ $libro->autor }}</td>
                        <td>{{ $libro->editora }}</td>
                        <td>{{ $libro->genero }}</td>
                        <td>{{ $libro->isbn }}</td>

                        <td>
                            <div class="d-flex gap-2">
                                <a
                                    href="{{ route('libros.show', $libro->libro_id) }}"
                                    class="btn btn-sm btn-primary"
                                >
                                    Ver
                                </a>

                                <a
                                    href="{{ route('libros.edit', $libro->libro_id) }}"
                                    class="btn btn-sm btn-warning"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route('libros.destroy', $libro->libro_id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('¿Deseas eliminar este libro?')"
                                    >
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            No hay libros registrados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $libros->links() }}
        </div>

    </div>
</div>

@endsection