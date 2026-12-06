<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerificarCodigo2FARequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado a realizar esta solicitud.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para el código 2FA.
     * Requisito: Código numérico, requerido, min 6 dígitos, max 6 dígitos.
     */
    public function rules(): array
    {
        return [
            'codigo' => ['required', 'string', 'numeric', 'digits:6'],
        ];
    }

    /**
     * Atributos personalizados.
     */
    public function attributes(): array
    {
        return [
            'codigo' => 'código de verificación 2FA',
        ];
    }

    /**
     * Mensajes personalizados.
     */
    public function messages(): array
    {
        return [
            'required' => 'El :attribute es obligatorio.',
            'numeric' => 'El :attribute debe ser un valor numérico.',
            'digits' => 'El :attribute debe tener exactamente :digits dígitos numéricos.',
        ];
    }
}
