@extends('layouts.app')

@section('title', 'Préstamos')

@section('content')

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h1 class="h4 mb-0">Listado de Préstamos</h1>

        <a href="{{ route('prestamos.create') }}" class="btn btn-success">
            Nuevo Préstamo
        </a>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Libro</th>
                        <th>Usuario</th>
                        <th>Préstamo</th>
                        <th>Devolución</th>
                        <th style="width: 230px;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($prestamos as $prestamo)
                    <tr>
                        <td>{{ $prestamo->historial_id }}</td>

                        <td>
                            {{ $prestamo->libro->titulo ?? 'Sin libro' }}
                        </td>

                        <td>
                            {{ $prestamo->usuario->nombre ?? 'Sin usuario' }}
                            {{ $prestamo->usuario->apellidos ?? '' }}
                        </td>

                        <td>{{ $prestamo->prestamo }}</td>

                        <td>
                            {{ $prestamo->devolucion ?? 'Pendiente' }}
                        </td>

                        <td>
                            <div class="d-flex gap-2">
                                <a
                                    href="{{ route('prestamos.show', $prestamo->historial_id) }}"
                                    class="btn btn-sm btn-primary"
                                >
                                    Ver
                                </a>

                                <a
                                    href="{{ route('prestamos.edit', $prestamo->historial_id) }}"
                                    class="btn btn-sm btn-warning"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route('prestamos.destroy', $prestamo->historial_id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('¿Deseas eliminar este préstamo?')"
                                    >
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            No hay préstamos registrados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $prestamos->links() }}
        </div>

    </div>
</div>

@endsection