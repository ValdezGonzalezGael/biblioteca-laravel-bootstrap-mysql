@extends('layouts.app')

@section('title', 'Detalle Libro')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h1 class="h4 mb-0">Detalle del Libro</h1>
    </div>

    <div class="card-body">

        <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $libro->libro_id }}</dd>

            <dt class="col-sm-3">Título</dt>
            <dd class="col-sm-9">{{ $libro->titulo }}</dd>

            <dt class="col-sm-3">Autor</dt>
            <dd class="col-sm-9">{{ $libro->autor }}</dd>

            <dt class="col-sm-3">Editora</dt>
            <dd class="col-sm-9">{{ $libro->editora }}</dd>

            <dt class="col-sm-3">Género</dt>
            <dd class="col-sm-9">{{ $libro->genero }}</dd>

            <dt class="col-sm-3">ISBN</dt>
            <dd class="col-sm-9">{{ $libro->isbn }}</dd>
        </dl>

    </div>

    <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('libros.index') }}" class="btn btn-secondary">
            Volver al listado
        </a>

        <a href="{{ route('libros.edit', $libro->libro_id) }}" class="btn btn-warning">
            Editar libro
        </a>
    </div>
</div>

@endsection