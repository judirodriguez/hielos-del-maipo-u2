<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudPedido extends Model
{
    use HasFactory;

    protected $table = 'solicitud_pedidos';

    protected $fillable = [
        'nombre',
        'contacto',
        'formato',
        'cantidad',
        'sector',
        'estado',
    ];

    protected $casts = [
        'cantidad' => 'integer',
    ];
}