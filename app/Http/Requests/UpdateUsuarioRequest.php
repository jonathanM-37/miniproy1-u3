<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $usuarioId = $this->route('usuario')?->id ?? $this->route('usuario');

        return [
            'nombre' => ['required', 'string', 'min:2', 'max:50'],
            'apellidos' => ['required', 'string', 'min:2', 'max:50'],
            'correo' => [
                'required',
                'string',
                'email',
                'max:100',
                Rule::unique('usuarios', 'correo')->ignore($usuarioId),
            ],
            'clave' => ['nullable', 'string', 'min:3', 'max:100'],
            'rol' => ['required', 'string', 'in:administrador,gerente,cliente'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'apellidos' => 'apellidos',
            'correo' => 'correo institucional',
            'clave' => 'contraseña',
            'rol' => 'rol del usuario',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto válido.',
            'email' => 'El campo :attribute debe ser un correo electrónico válido.',
            'unique' => 'Este :attribute ya está en uso por otro usuario.',
            'in' => 'El rol seleccionado debe ser administrador, gerente o cliente.',
            'min' => 'El campo :attribute debe contener al menos :min caracteres.',
        ];
    }
}
