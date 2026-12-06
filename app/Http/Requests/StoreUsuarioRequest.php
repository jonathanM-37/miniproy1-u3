<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'min:2', 'max:50'],
            'apellidos' => ['required', 'string', 'min:2', 'max:50'],
            'correo' => ['required', 'string', 'email', 'max:100', 'unique:usuarios,correo'],
            'clave' => ['required', 'string', 'min:3', 'max:100'],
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
            'unique' => 'Este :attribute ya se encuentra registrado en el sistema.',
            'in' => 'El rol seleccionado debe ser administrador, gerente o cliente.',
            'min' => 'El campo :attribute debe tener al menos :min caracteres.',
            'max' => 'El campo :attribute no debe superar los :max caracteres.',
        ];
    }
}
