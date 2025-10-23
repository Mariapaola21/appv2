<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Compra;
use App\Models\Evento;
use App\Models\Persona;
use App\Models\Estado;
use App\Models\CompraDetalle;

class CompraController extends Controller
{
    /**
     * Crear una nueva compra
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_persona' => 'required|exists:persona,id_persona',
            'id_evento' => 'required|exists:eventos_disponibles,id_eventos_programados',
            'detalles' => 'required|array|min:1',
            'detalles.*.id_localidad' => 'required|exists:localidades_disponibles,id_localidades_disponibles',
            'detalles.*.cantidad' => 'required|integer|min:1|max:10',
            'detalles.*.valor' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verificar que el evento esté disponible
        $evento = Evento::find($request->id_evento);
        if (!$evento || !$evento->estado || $evento->estado->descripcion !== 'Disponible') {
            return response()->json([
                'success' => false,
                'message' => 'El evento no está disponible'
            ], 400);
        }

        // Verificar que la persona existe
        $persona = Persona::find($request->id_persona);
        if (!$persona) {
            return response()->json([
                'success' => false,
                'message' => 'La persona no existe'
            ], 400);
        }

        // Calcular total
        $total = collect($request->detalles)->sum(function($detalle) {
            return $detalle['cantidad'] * $detalle['valor'];
        });

        // Obtener estado "Pendiente"
        $estadoPendiente = Estado::where('descripcion', 'Pendiente')->first();
        if (!$estadoPendiente) {
            return response()->json([
                'success' => false,
                'message' => 'Estado de compra no encontrado'
            ], 500);
        }

        DB::beginTransaction();

        try {
            // Crear compra
            $compra = Compra::create([
                'id_persona' => $request->id_persona,
                'id_evento' => $request->id_evento,
                'total' => $total,
                'id_estado' => $estadoPendiente->id_estado
            ]);

            // Crear detalles de compra
            foreach ($request->detalles as $detalle) {
                $eventoLocalidad = DB::table('evento_localidad')
                    ->where('id_evento', $evento->id_eventos_programados)
                    ->where('id_localidad', $detalle['id_localidad'])
                    ->first();

                if (!$eventoLocalidad || $eventoLocalidad->cantidad_disponible < $detalle['cantidad']) {
                    DB::rollback();
                    return response()->json([
                        'success' => false,
                        'message' => 'No hay suficientes boletas disponibles para la localidad seleccion exclusiva'
                    ], 400);
                }

                // Crear detalle de compra
                CompraDetalle::create([
                    'id_compra' => $compra->id,
                    'id_persona' => $persona->id_persona,
                    'id_eventos_disponibles' => $evento->id_eventos_programados,
                    'id_localidades_disponibles' => $detalle['id_localidad'],
                    'cantidad_boletas' => $detalle['cantidad'],
                    'valor' => $detalle['valor']
                ]);

                // Actualizar cantidad disponible
                DB::table('evento_localidad')
                    ->where('id_evento', $evento->id_eventos_programados)
                    ->where('id_localidad', $detalle['id_localidad'])
                    ->decrement('cantidad_disponible', $detalle['cantidad']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Compra realizada exitosamente',
                'data' => $compra->load(['evento', 'detalles.localidad', 'estado'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la compra',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener historial de compras de una persona
     */
    public function historial($personaId)
    {
        $compras = Compra::where('id_persona', $personaId)
            ->with(['evento', 'estado', 'detalles.localidad'])
            ->orderBy('fecha_compra', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $compras
        ]);
    }

    /**
     * Obtener una compra específica
     */
    public function show($id)
    {
        $compra = Compra::with(['evento', 'estado', 'detalles.localidad', 'persona'])
            ->find($id);

        if (!$compra) {
            return response()->json([
                'success' => false,
                'message' => 'Compra no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $compra
        ]);
    }

    /**
     * Actualizar estado de una compra (para administradores)
     */
    public function updateEstado(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_estado' => 'required|exists:estado,id_estado'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $compra = Compra::find($id);
        if (!$compra) {
            return response()->json([
                'success' => false,
                'message' => 'Compra no encontrada'
            ], 404);
        }

        $compra->update(['id_estado' => $request->id_estado]);

        return response()->json([
            'success' => true,
            'message' => 'Estado de compra actualizado',
            'data' => $compra->load(['estado'])
        ]);
    }
}
