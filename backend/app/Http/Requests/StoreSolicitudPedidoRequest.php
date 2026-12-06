<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSolicitudPedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'contacto' => ['required', 'string', 'max:120'],
            'formato' => ['required', 'string', 'max:60'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'sector' => ['required', 'string', 'max:80'],
            'estado' => ['nullable', 'in:pendiente,confirmada,cancelada'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 120 caracteres.',
            'contacto.required' => 'El medio de contacto es obligatorio.',
            'formato.required' => 'Debe indicar un formato.',
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser al menos 1.',
            'sector.required' => 'El sector de entrega es obligatorio.',
            'estado.in' => 'El estado debe ser pendiente, confirmada o cancelada.',
        ];
    }
}
