<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioBiblioteca extends Model
{
    protected $table = 'usuario_bibliotecas';

    protected $primaryKey = 'usuario_id';

    protected $fillable = [
        'nombre',
        'apellidos',
        'email',
        'genero',
        'matricula',
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'usuario_id', 'usuario_id');
    }
}