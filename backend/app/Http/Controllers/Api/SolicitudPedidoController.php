<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SolicitudPedido;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SolicitudPedidoController extends Controller
{
    public function index(): JsonResponse
    {
        $solicitudes = SolicitudPedido::orderBy('created_at', 'desc')->get();

        return response()->json([
            'ok' => true,
            'data' => $solicitudes,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'contacto' => ['required', 'string', 'max:120'],
            'formato' => ['required', 'string', 'max:60'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'sector' => ['required', 'string', 'max:80'],
            'estado' => ['nullable', 'in:pendiente,confirmada,cancelada'],
        ]);

        $solicitud = SolicitudPedido::create($datos);

        return response()->json([
            'ok' => true,
            'data' => $solicitud,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $solicitud = SolicitudPedido::find($id);

        if (!$solicitud) {
            return response()->json([
                'ok' => false,
                'error' => 'Solicitud no encontrada',
            ], 404);
        }

        return response()->json([
            'ok' => true,
            'data' => $solicitud,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $solicitud = SolicitudPedido::find($id);

        if (!$solicitud) {
            return response()->json([
                'ok' => false,
                'error' => 'Solicitud no encontrada',
            ], 404);
        }

        $datos = $request->validate([
            'nombre' => ['sometimes', 'string', 'max:120'],
            'contacto' => ['sometimes', 'string', 'max:120'],
            'formato' => ['sometimes', 'string', 'max:60'],
            'cantidad' => ['sometimes', 'integer', 'min:1'],
            'sector' => ['sometimes', 'string', 'max:80'],
            'estado' => ['sometimes', 'in:pendiente,confirmada,cancelada'],
        ]);

        $solicitud->update($datos);

        return response()->json([
            'ok' => true,
            'data' => $solicitud,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $solicitud = SolicitudPedido::find($id);

        if (!$solicitud) {
            return response()->json([
                'ok' => false,
                'error' => 'Solicitud no encontrada',
            ], 404);
        }

        $solicitud->delete();

        return response()->json(null, 204);
    }
}