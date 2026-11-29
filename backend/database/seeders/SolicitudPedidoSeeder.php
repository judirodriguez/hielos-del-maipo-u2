<?php

namespace Database\Seeders;

use App\Models\SolicitudPedido;
use Illuminate\Database\Seeder;

class SolicitudPedidoSeeder extends Seeder
{
    public function run(): void
    {
        $datos = [
            ['nombre' => 'María Pérez', 'contacto' => 'maria.perez@example.com', 'formato' => 'Bolsa 5 kg', 'cantidad' => 10, 'sector' => 'Centro', 'estado' => 'pendiente'],
            ['nombre' => 'Comercial El Hielo', 'contacto' => '+56911112222', 'formato' => 'Bolsa 10 kg', 'cantidad' => 25, 'sector' => 'Industrial', 'estado' => 'confirmada'],
            ['nombre' => 'Juan Soto', 'contacto' => 'juan.soto@example.com', 'formato' => 'Cubos 2 kg', 'cantidad' => 5, 'sector' => 'Norte', 'estado' => 'pendiente'],
        ];

        foreach ($datos as $d) {
            SolicitudPedido::create($d);
        }
    }
}