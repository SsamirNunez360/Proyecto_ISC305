<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asignatura extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'asignaturas';

    protected $fillable = [
        'codigo',
        'nombre',
        'uv',
        'periodo',
        'requisitos',
        'descripcion',
    ];

    protected function casts(): array
    {
        return [
            'uv' => 'integer',
        ];
    }
}
