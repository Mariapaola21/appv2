<?php
namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Artista;
use App\Models\Localidad;
use App\Models\Estado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Evento::with(['artistas', 'localidades', 'estado'])->disponibles();

        // Filtros
        if ($request->filled('municipio')) {
            $query->porMunicipio($request->municipio);
        }

        if ($request->filled('departamento')) {
            $query->porDepartamento($request->departamento);
        }

        if ($request->filled('fecha')) {
            $query->porFecha($request->fecha);
        }

        $eventos = $query->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $eventos
        ]);

        $eventos = Evento::select('nombre', 'ciudad', 'departamento', 'latitud', 'longitud')->get();
    return view('home', compact('eventos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $artistas = Artista::all();
        $localidades = Localidad::all();
        $estados = Estado::all();

        return response()->json([
            'success' => true,
            'data' => [
                'artistas' => $artistas,
                'localidades' => $localidades,
                'estados' => $estados
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string|max:100',
            'fecha' => 'required|date',
            'horario' => 'required',
            'lugar' => 'required|string|max:100',
            'municipio' => 'required|string|max:100',
            'departamento' => 'required|string|max:100',
            'id_estado' => 'required|exists:estado,id_estado',
            'artistas' => 'required|array|min:1',
            'artistas.*' => 'exists:artistas,id_artistas',
            'localidades' => 'required|array|min:1',
            'localidades.*.id_localidad' => 'exists:localidades_disponibles,id_localidades_disponibles',
            'localidades.*.cantidad_disponible' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verificar que los artistas estén disponibles en la fecha y hora
        foreach ($request->artistas as $artistaId) {
            $artista = Artista::find($artistaId);
            if (!$artista->estaDisponible($request->fecha, $request->horario)) {
                return response()->json([
                    'success' => false,
                    'message' => "El artista {$artista->nombre} no está disponible en esa fecha y hora"
                ], 400);
            }
        }

        try {
            // Crear el evento
            $evento = Evento::create($request->only([
                'nombre', 'descripcion', 'fecha', 'horario', 
                'lugar', 'municipio', 'departamento', 'id_estado'
            ]));

            // Asociar artistas
            $evento->artistas()->attach($request->artistas);

            // Asociar localidades con cantidades disponibles
            foreach ($request->localidades as $localidadData) {
                $evento->localidades()->attach($localidadData['id_localidad'], [
                    'cantidad_disponible' => $localidadData['cantidad_disponible']
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Evento creado exitosamente',
                'data' => $evento->load(['artistas', 'localidades', 'estado'])
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el evento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $evento = Evento::with(['artistas', 'localidades', 'estado'])->find($id);

        if (!$evento) {
            return response()->json([
                'success' => false,
                'message' => 'Evento no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $evento
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $evento = Evento::with(['artistas', 'localidades'])->find($id);
        
        if (!$evento) {
            return response()->json([
                'success' => false,
                'message' => 'Evento no encontrado'
            ], 404);
        }

        $artistas = Artista::all();
        $localidades = Localidad::all();
        $estados = Estado::all();

        return response()->json([
            'success' => true,
            'data' => [
                'evento' => $evento,
                'artistas' => $artistas,
                'localidades' => $localidades,
                'estados' => $estados
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $evento = Evento::find($id);

        if (!$evento) {
            return response()->json([
                'success' => false,
                'message' => 'Evento no encontrado'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|required|string|max:100',
            'descripcion' => 'sometimes|required|string|max:100',
            'fecha' => 'sometimes|required|date',
            'horario' => 'sometimes|required',
            'lugar' => 'sometimes|required|string|max:100',
            'municipio' => 'sometimes|required|string|max:100',
            'departamento' => 'sometimes|required|string|max:100',
            'id_estado' => 'sometimes|required|exists:estado,id_estado',
            'artistas' => 'sometimes|array|min:1',
            'artistas.*' => 'exists:artistas,id_artistas',
            'localidades' => 'sometimes|array|min:1',
            'localidades.*.id_localidad' => 'exists:localidades_disponibles,id_localidades_disponibles',
            'localidades.*.cantidad_disponible' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Actualizar el evento
            $evento->update($request->only([
                'nombre', 'descripcion', 'fecha', 'horario', 
                'lugar', 'municipio', 'departamento', 'id_estado'
            ]));

            // Actualizar artistas si se proporcionan
            if ($request->has('artistas')) {
                $evento->artistas()->sync($request->artistas);
            }

            // Actualizar localidades si se proporcionan
            if ($request->has('localidades')) {
                $evento->localidades()->detach();
                foreach ($request->localidades as $localidadData) {
                    $evento->localidades()->attach($localidadData['id_localidad'], [
                        'cantidad_disponible' => $localidadData['cantidad_disponible']
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Evento actualizado exitosamente',
                'data' => $evento->load(['artistas', 'localidades', 'estado'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el evento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $evento = Evento::find($id);

        if (!$evento) {
            return response()->json([
                'success' => false,
                'message' => 'Evento no encontrado'
            ], 404);
        }

        try {
            // Desasociar artistas y localidades
            $evento->artistas()->detach();
            $evento->localidades()->detach();
            
            // Eliminar el evento
            $evento->delete();

            return response()->json([
                'success' => true,
                'message' => 'Evento eliminado exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el evento',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
