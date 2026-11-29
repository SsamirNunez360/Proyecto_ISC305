<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAsignaturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $asignaturaId = $this->route('id');

        return [
            'codigo' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('asignaturas', 'codigo')->ignore($asignaturaId)],
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'uv' => ['sometimes', 'required', 'integer', 'min:1', 'max:10'],
            'periodo' => ['sometimes', 'required', 'string', 'max:50'],
            'requisitos' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ];
    }
}
