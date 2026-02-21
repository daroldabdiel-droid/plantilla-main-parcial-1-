<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:150',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150|unique:proveedores,email,' . $this->route('proveedor'),
            'direccion' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del proveedor es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no debe exceder 150 caracteres.',
            'telefono.max' => 'El teléfono no debe exceder 20 caracteres.',
            'email.email' => 'El email debe ser válido.',
            'email.max' => 'El email no debe exceder 150 caracteres.',
            'email.unique' => 'Este email ya está registrado.',
        ];
    }
}
