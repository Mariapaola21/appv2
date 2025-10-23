<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\Persona;
use App\Models\TipoPersona;

class AuthController extends Controller
{
    /**
     * Registrar un nuevo usuario
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|max:100|unique:persona,correo',
            'documento' => 'required|string|max:20|unique:persona,documento',
            'contraseña' => 'required|string|min:6',
            'tipo_persona' => 'required|in:Comprador,Administrador'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        // Obtener tipo de persona
        $tipoPersona = TipoPersona::where('descripcion', $request->tipo_persona)->first();
        if (!$tipoPersona) {
            return response()->json([
                'success' => false,
                'message' => 'Tipo de persona no válido'
            ], 400);
        }

        try {
            $persona = Persona::create([
                'nombre' => $request->nombre,
                'correo' => $request->correo,
                'documento' => $request->documento,
                'contraseña' => Hash::make($request->contraseña),
                'id_tipo_persona' => $tipoPersona->id_tipo_persona
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Usuario registrado exitosamente',
                'data' => [
                    'id' => $persona->id_persona,
                    'nombre' => $persona->nombre,
                    'correo' => $persona->correo,
                    'tipo_persona' => $tipoPersona->descripcion
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar el usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Iniciar sesión
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'correo' => 'required|email',
            'contraseña' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $persona = Persona::where('correo', $request->correo)
            ->with('tipoPersona')
            ->first();

        if (!$persona || !Hash::check($request->contraseña, $persona->contraseña)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Inicio de sesión exitoso',
            'data' => [
                'id' => $persona->id_persona,
                'nombre' => $persona->nombre,
                'correo' => $persona->correo,
                'tipo_persona' => $persona->tipoPersona->descripcion
            ]
        ]);
    }

    /**
     * Obtener información del usuario autenticado
     */
    public function me(Request $request)
    {
        $personaId = $request->header('X-User-ID');
        
        if (!$personaId) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no autenticado'
            ], 401);
        }

        $persona = Persona::with('tipoPersona')->find($personaId);

        if (!$persona) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $persona->id_persona,
                'nombre' => $persona->nombre,
                'correo' => $persona->correo,
                'tipo_persona' => $persona->tipoPersona->descripcion
            ]
        ]);
    }
}
