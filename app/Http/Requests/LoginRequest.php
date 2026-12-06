<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'correo' => ['required', 'string'],
            'clave' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'correo' => 'usuario o correo electrónico',
            'clave' => 'contraseña',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es requerido.',
        ];
    }
}
