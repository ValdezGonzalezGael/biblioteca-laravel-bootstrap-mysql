@extends('layouts.app')

@section('title', 'Editar Libro')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h1 class="h4 mb-0">Editar Libro</h1>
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

        <form action="{{ route('libros.update', $libro->libro_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input
                    type="text"
                    name="titulo"
                    class="form-control"
                    value="{{ old('titulo', $libro->titulo) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Autor</label>
                <input
                    type="text"
                    name="autor"
                    class="form-control"
                    value="{{ old('autor', $libro->autor) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Editora</label>
                <input
                    type="text"
                    name="editora"
                    class="form-control"
                    value="{{ old('editora', $libro->editora) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Género</label>
                <input
                    type="text"
                    name="genero"
                    class="form-control"
                    value="{{ old('genero', $libro->genero) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">ISBN</label>
                <input
                    type="text"
                    name="isbn"
                    class="form-control"
                    value="{{ old('isbn', $libro->isbn) }}"
                    required
                >
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('libros.index') }}" class="btn btn-secondary">
                    Volver
                </a>

                <button type="submit" class="btn btn-primary" id="btnActualizar">
                    Actualizar
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    document.querySelector('form').addEventListener('submit', function () {
        const boton = document.getElementById('btnActualizar');

        boton.disabled = true;
        boton.innerText = 'Actualizando...';
    });
</script>

@endsection