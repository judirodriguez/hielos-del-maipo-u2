<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSolicitudPedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'string', 'max:120'],
            'contacto' => ['sometimes', 'string', 'max:120'],
            'formato' => ['sometimes', 'string', 'max:60'],
            'cantidad' => ['sometimes', 'integer', 'min:1'],
            'sector' => ['sometimes', 'string', 'max:80'],
            'estado' => ['sometimes', 'in:pendiente,confirmada,cancelada'],
        ];
    }

    public function messages(): array
    {
        return [
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser al menos 1.',
            'estado.in' => 'El estado debe ser pendiente, confirmada o cancelada.',
        ];
    }
}