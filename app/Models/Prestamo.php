<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $primaryKey = 'historial_id';

    protected $fillable = [
        'libro_id',
        'usuario_id',
        'prestamo',
        'devolucion',
    ];

    public function libro()
    {
        return $this->belongsTo(Libro::class, 'libro_id', 'libro_id');
    }

    public function usuario()
    {
        return $this->belongsTo(UsuarioBiblioteca::class, 'usuario_id', 'usuario_id');
    }
}