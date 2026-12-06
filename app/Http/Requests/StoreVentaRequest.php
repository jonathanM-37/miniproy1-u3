<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVentaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'producto_id' => ['required', 'integer', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1', 'max:500'],
            'fecha' => ['nullable', 'date'],
            'ticket' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ];
    }

    public function attributes(): array
    {
        return [
            'producto_id' => 'producto',
            'cantidad' => 'cantidad a comprar',
            'fecha' => 'fecha de venta',
            'ticket' => 'comprobante de pago o ticket',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'min' => 'Debe ordenar al menos :min unidad.',
            'exists' => 'El producto seleccionado no existe en el catálogo.',
            'date' => 'La fecha ingresada no tiene un formato válido.',
            'image' => 'El :attribute debe ser un archivo de imagen válido.',
        ];
    }
}
