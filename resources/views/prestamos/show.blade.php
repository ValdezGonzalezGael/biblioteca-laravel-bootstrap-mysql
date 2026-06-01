@extends('layouts.app')

@section('title', 'Detalle Préstamo')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h1 class="h4 mb-0">Detalle del Préstamo</h1>
    </div>

    <div class="card-body">

        <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $prestamo->historial_id }}</dd>

            <dt class="col-sm-3">Libro</dt>
            <dd class="col-sm-9">{{ $prestamo->libro->titulo ?? 'Sin libro' }}</dd>

            <dt class="col-sm-3">Usuario</dt>
            <dd class="col-sm-9">
                {{ $prestamo->usuario->nombre ?? 'Sin usuario' }}
                {{ $prestamo->usuario->apellidos ?? '' }}
            </dd>

            <dt class="col-sm-3">Fecha préstamo</dt>
            <dd class="col-sm-9">{{ $prestamo->prestamo }}</dd>

            <dt class="col-sm-3">Fecha devolución</dt>
            <dd class="col-sm-9">{{ $prestamo->devolucion ?? 'Pendiente' }}</dd>
        </dl>

    </div>

    <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('prestamos.index') }}" class="btn btn-secondary">
            Volver al listado
        </a>

        <a href="{{ route('prestamos.edit', $prestamo->historial_id) }}" class="btn btn-warning">
            Editar préstamo
        </a>
    </div>
</div>

@endsection