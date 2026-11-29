<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255', 'unique:docentes,correo'],
            'titulo' => ['nullable', 'string', 'max:255'],
            'cubiculo' => ['nullable', 'string', 'max:255'],
            'horario_atencion' => ['nullable', 'string', 'max:255'],
            'foto_url' => ['nullable', 'url', 'max:2048'],
        ];
    }
}
