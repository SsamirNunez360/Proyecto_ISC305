<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'rol_id',
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    public function noticias(): HasMany
    {
        return $this->hasMany(Noticia::class);
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(Evento::class);
    }

    public function bitacoras(): HasMany
    {
        return $this->hasMany(Bitacora::class);
    }

    public function esAdmin(): bool
    {
        return $this->rol && strtolower($this->rol->nombre) === 'admin';
    }

    public function esEditor(): bool
    {
        return $this->rol && strtolower($this->rol->nombre) === 'editor';
    }

    public function tieneRol(string ...$roles): bool
    {
        if (! $this->rol) {
            return false;
        }

        $rolActual = strtolower($this->rol->nombre);
        $rolesNormalizados = array_map('strtolower', $roles);

        return in_array($rolActual, $rolesNormalizados, true);
    }
}
