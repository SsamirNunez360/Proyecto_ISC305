<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAsignaturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo' => ['required', 'string', 'max:20', 'unique:asignaturas,codigo'],
            'nombre' => ['required', 'string', 'max:255'],
            'uv' => ['required', 'integer', 'min:1', 'max:10'],
            'periodo' => ['required', 'string', 'max:50'],
            'requisitos' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ];
    }
}
