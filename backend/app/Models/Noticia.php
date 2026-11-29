<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Noticia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'noticias';

    protected $fillable = [
        'user_id',
        'titulo',
        'resumen',
        'contenido',
        'categoria',
        'imagen_url',
        'destacada',
        'fecha_publicacion',
    ];

    protected function casts(): array
    {
        return [
            'destacada' => 'boolean',
            'fecha_publicacion' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
