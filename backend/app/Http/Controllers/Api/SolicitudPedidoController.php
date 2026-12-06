<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSolicitudPedidoRequest;
use App\Http\Requests\UpdateSolicitudPedidoRequest;
use App\Models\SolicitudPedido;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SolicitudPedidoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = SolicitudPedido::query();

        if ($request->filled('sector')) {
            $query->where('sector', $request->query('sector'));
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->query('estado'));
        }

        $solicitudes = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'ok' => true,
            'data' => $solicitudes->items(),
            'meta' => [
                'total' => $solicitudes->total(),
                'pagina_actual' => $solicitudes->currentPage(),
                'ultima_pagina' => $solicitudes->lastPage(),
            ],
        ], 200);
    }

    public function store(StoreSolicitudPedidoRequest $request): JsonResponse
    {
        try {
            $solicitud = DB::transaction(function () use ($request) {
                return SolicitudPedido::create($request->validated());
            });

            return response()->json([
                'ok' => true,
                'data' => $solicitud,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'error' => 'No se pudo crear la solicitud.',
            ], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        $solicitud = SolicitudPedido::find($id);

        if (!$solicitud) {
            return response()->json([
                'ok' => false,
                'error' => 'Solicitud no encontrada.',
            ], 404);
        }

        return response()->json([
            'ok' => true,
            'data' => $solicitud,
        ], 200);
    }

    public function update(UpdateSolicitudPedidoRequest $request, string $id): JsonResponse
    {
        $solicitud = SolicitudPedido::find($id);

        if (!$solicitud) {
            return response()->json([
                'ok' => false,
                'error' => 'Solicitud no encontrada.',
            ], 404);
        }

        try {
            DB::transaction(function () use ($solicitud, $request) {
                $solicitud->update($request->validated());
            });

            return response()->json([
                'ok' => true,
                'data' => $solicitud->fresh(),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'error' => 'No se pudo actualizar la solicitud.',
            ], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        $solicitud = SolicitudPedido::find($id);

        if (!$solicitud) {
            return response()->json([
                'ok' => false,
                'error' => 'Solicitud no encontrada.',
            ], 404);
        }

        $solicitud->delete();

        return response()->json(null, 204);
    }
}