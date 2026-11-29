<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoticiaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'resumen' => ['nullable', 'string', 'max:500'],
            'contenido' => ['required', 'string'],
            'categoria' => ['required', 'string', 'in:Asociación,Coordinación,Evento,Académico,General'],
            'imagen_url' => ['nullable', 'url', 'max:2048'],
            'destacada' => ['sometimes', 'boolean'],
            'fecha_publicacion' => ['required', 'date'],
        ];
    }
}
