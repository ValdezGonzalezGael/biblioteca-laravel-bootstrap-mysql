@extends('layouts.app')

@section('title', 'Nuevo Préstamo')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h1 class="h4 mb-0">Nuevo Préstamo</h1>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Revisa los campos:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('prestamos.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Libro</label>
                <select name="libro_id" class="form-select" required>
                    <option value="">Seleccione un libro</option>

                    @foreach($libros as $libro)
                        <option
                            value="{{ $libro->libro_id }}"
                            {{ old('libro_id') == $libro->libro_id ? 'selected' : '' }}
                        >
                            {{ $libro->titulo }} - {{ $libro->isbn }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <select name="usuario_id" class="form-select" required>
                    <option value="">Seleccione un usuario</option>

                    @foreach($usuarios as $usuario)
                        <option
                            value="{{ $usuario->usuario_id }}"
                            {{ old('usuario_id') == $usuario->usuario_id ? 'selected' : '' }}
                        >
                            {{ $usuario->nombre }} {{ $usuario->apellidos }} - {{ $usuario->matricula }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de préstamo</label>
                    <input
                        type="date"
                        name="prestamo"
                        class="form-control"
                        value="{{ old('prestamo') }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de devolución</label>
                    <input
                        type="date"
                        name="devolucion"
                        class="form-control"
                        value="{{ old('devolucion') }}"
                    >
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('prestamos.index') }}" class="btn btn-secondary">
                    Volver
                </a>

                <button type="submit" class="btn btn-success" id="btnGuardar">
                    Guardar
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    document.querySelector('form').addEventListener('submit', function () {
        const boton = document.getElementById('btnGuardar');

        boton.disabled = true;
        boton.innerText = 'Guardando...';
    });
</script>

@endsection