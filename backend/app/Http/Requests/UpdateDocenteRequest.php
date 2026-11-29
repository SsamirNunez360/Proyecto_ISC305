<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDocenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $docenteId = $this->route('id');

        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'correo' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('docentes', 'correo')->ignore($docenteId)],
            'titulo' => ['nullable', 'string', 'max:255'],
            'cubiculo' => ['nullable', 'string', 'max:255'],
            'horario_atencion' => ['nullable', 'string', 'max:255'],
            'foto_url' => ['nullable', 'url', 'max:2048'],
        ];
    }
}
