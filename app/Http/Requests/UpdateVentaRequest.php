<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'estado' => ['required', 'string', 'in:pendiente,validada,cancelada'],
            'ticket' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ];
    }

    public function attributes(): array
    {
        return [
            'estado' => 'estado de la venta',
            'ticket' => 'comprobante de pago o ticket',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'in' => 'El :attribute seleccionado no es válido.',
            'image' => 'El :attribute debe ser un archivo de imagen.',
        ];
    }
}
