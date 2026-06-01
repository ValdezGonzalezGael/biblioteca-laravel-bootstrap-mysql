<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $primaryKey = 'libro_id';

    protected $fillable = [
        'titulo',
        'autor',
        'editora',
        'genero',
        'isbn',
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'libro_id', 'libro_id');
    }
}