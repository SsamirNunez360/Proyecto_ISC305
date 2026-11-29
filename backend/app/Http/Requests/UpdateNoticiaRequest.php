<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNoticiaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => ['sometimes', 'required', 'string', 'max:255'],
            'resumen' => ['nullable', 'string', 'max:500'],
            'contenido' => ['sometimes', 'required', 'string'],
            'categoria' => ['sometimes', 'required', 'string', 'in:Asociación,Coordinación,Evento,Académico,General'],
            'imagen_url' => ['nullable', 'url', 'max:2048'],
            'destacada' => ['sometimes', 'boolean'],
            'fecha_publicacion' => ['sometimes', 'required', 'date'],
        ];
    }
}
