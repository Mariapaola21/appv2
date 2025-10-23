<?php

namespace App\Livewire\Eventos;

use Livewire\Component;
use App\Models\Evento;
use App\Models\Estado;
use App\Models\Artista;
use App\Models\Localidad; // Asumiendo que esta es la tabla de localidades disponibles (RF3)
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class EventoForm extends Component
{
    // *** CAMBIO CLAVE 1: Control de Paso ***
    public $currentStep = 1;

    // Propiedades del Evento (RF1)
    public $eventoId;
    public $nombre, $descripcion, $fecha, $horario, $fecha_fin, $hora_fin;
    public $lugar, $municipio, $departamento, $id_estado;

    // Propiedades de Asociación y UI (RF2, RF4)
    public $artistasSeleccionados = [];
    public $localidadesSeleccionadas = [];
    public $estados, $artistas, $localidades;

    // Propiedades para el modal de artista (RF4)
    public $showArtistaForm = false;

    // ***************************************************************
    // REGLAS DE VALIDACIÓN POR PASOS
    // ***************************************************************
    protected $rulesStep1 = [ // Información Básica (RF1 parte)
        'nombre' => 'required|string|max:100',
        'id_estado' => 'required|exists:estado,id_estado',
        'descripcion' => 'required|string|max:100',
    ];

    protected $rulesStep2 = [ // Fechas/Hora/Ubicación (RF1 parte)
        'fecha' => 'required|date|after_or_equal:today',
        'fecha_fin' => 'nullable|date|after_or_equal:fecha',
        'horario' => 'required|date_format:H:i', // Sin segundos
        'hora_fin' => 'nullable|required_with:fecha_fin|date_format:H:i', // Sin segundos        'lugar' => 'required|string|max:100',
        'municipio' => 'required|string|max:100',
        'departamento' => 'required|string|max:100',
    ];

    protected $rulesStep3 = [ // Artistas (RF4)
        // Solo valida que la lista sea un array, la validación de conflicto (RF5) se hace por separado.
        'artistasSeleccionados' => 'array',
        'artistasSeleccionados.*' => 'exists:artista,id_artistas',
    ];

    protected $rulesStep4 = [ // Localidades y Boletas (RF2, RF3)
        'localidadesSeleccionadas' => 'required|array|min:1',
        'localidadesSeleccionadas.*.cantidad' => 'required|integer|min:1',
        'localidadesSeleccionadas.*.valor' => 'required|numeric|min:0',
    ];


    // ***************************************************************
    // LIVEWIRE LISTENERS Y CICLO DE VIDA
    // ***************************************************************
    protected $listeners = [
        'artistaCreado' => 'recargarYcerrarArtistaModal', // Escucha cuando se crea un nuevo artista
    ];

    public function mount($eventoId = null)
    {
        $this->eventoId = $eventoId;

        // Carga de listas disponibles (RF3, RF4)
        $this->estados = Estado::all();
        $this->artistas = Artista::all();
        $this->localidades = Localidad::all();

        if ($eventoId) {
            $this->cargarEvento();
        }
    }

    public function recargarYcerrarArtistaModal()
    {
        // Recarga la lista de artistas después de crear uno nuevo y cierra el modal
        $this->artistas = Artista::all();
        $this->showArtistaForm = false;
    }

    // ... (Método cargarEvento, si lo necesitas, se mantiene igual)

    /*
    |--------------------------------------------------------------------------
    | Lógica de Navegación y Validación
    |--------------------------------------------------------------------------
    */

    /**
     * Valida el paso actual y lanza una excepción si falla.
     * @param int $step El número de paso a validar.
     * @throws ValidationException
     */
    public function validateStep($step)
    {
        // 1. Obtiene las reglas específicas del paso
        $rules = $this->{"rulesStep{$step}"};

        // 2. Ejecuta la validación estándar
        $this->validate($rules);

        // 3. Validación especial RF5 para el paso 3 (Artistas)
        if ($step == 3) {
            $this->validarHorarioArtistas(); // Lanza ValidationException si hay conflicto RF5
        }
    }

    public function nextStep()
    {
        // Intenta validar el paso actual
        $this->validateStep($this->currentStep);

        // Si la validación fue exitosa (no se lanzó excepción), avanza
        if ($this->currentStep < 4) {
            $this->currentStep++;
        }
    }

    public function prevStep()
    {
        // Retrocede un paso (sin validación)
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RF5: VALIDACIÓN DE HORARIO DE ARTISTAS
    |--------------------------------------------------------------------------
    */
    protected function validarHorarioArtistas()
    {
        if (empty($this->artistasSeleccionados) || !$this->fecha || !$this->horario) {
            return;
        }

        $inicioNuevo = $this->fecha . ' ' . $this->horario;
        $finNuevo = $this->fecha_fin && $this->hora_fin
            ? ($this->fecha_fin . ' ' . $this->hora_fin)
            : $inicioNuevo;

        // Consulta avanzada para encontrar artistas seleccionados que ya tienen un evento que se solapa
        $artistasEnConflicto = Artista::whereIn('id_artistas', $this->artistasSeleccionados)
            ->whereHas('eventos', function ($query) use ($inicioNuevo, $finNuevo) {
                // Excluir el evento actual si estamos editando
                if ($this->eventoId) {
                    $query->where('id_eventos_programados', '!=', $this->eventoId);
                }

                // Lógica de solapamiento de rangos de tiempo
                $query->where(function ($q) use ($inicioNuevo, $finNuevo) {
                    // El evento existente debe comenzar antes de que el nuevo evento termine
                    $q->whereRaw('CONCAT(fecha, " ", horario) < ?', [$finNuevo])
                        // Y el evento existente debe terminar (fecha_fin/hora_fin o fecha/horario si es 1 día) después de que el nuevo evento comience
                        ->whereRaw('COALESCE(CONCAT(fecha_fin, " ", hora_fin), CONCAT(fecha, " ", horario)) > ?', [$inicioNuevo]);
                });
            })
            // Opcional: Cargar el evento con el que choca para dar mejor mensaje de error
            ->with(['eventos' => function ($q) use ($inicioNuevo, $finNuevo) {
                $q->whereRaw('CONCAT(fecha, " ", horario) < ?', [$finNuevo])
                    ->whereRaw('COALESCE(CONCAT(fecha_fin, " ", hora_fin), CONCAT(fecha, " ", horario)) > ?', [$inicioNuevo])
                    ->select('nombre', 'fecha', 'horario');
            }])
            ->get();

        if ($artistasEnConflicto->isNotEmpty()) {
            $errores = [];
            foreach ($artistasEnConflicto as $artista) {
                $eventoConflicto = $artista->eventos->first();
                $errores[] = "El artista **{$artista->nombre}** está ocupado. Conflicto con el evento '{$eventoConflicto->nombre}' (Inicio: {$eventoConflicto->fecha} a las {$eventoConflicto->horario}). (RF5)";
            }

            throw ValidationException::withMessages([
                'artistasSeleccionados' => $errores,
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Guardar (RF1, RF2, RF5)
    |--------------------------------------------------------------------------
    */
    public function guardar()
    {
        // 1. Validar el último paso (4) antes de guardar
        $this->validateStep(4);

        DB::beginTransaction();
        try {
            // Datos del evento (RF1)
            $data = [
                'nombre' => $this->nombre,
                'descripcion' => $this->descripcion,
                'fecha' => $this->fecha,
                'horario' => $this->horario,
                'fecha_fin' => $this->fecha_fin ?: null,
                'hora_fin' => $this->hora_fin ?: null,
                'lugar' => $this->lugar,
                'municipio' => $this->municipio,
                'departamento' => $this->departamento,
                'id_estado' => $this->id_estado,
            ];

            // Crear o actualizar evento
            $evento = Evento::updateOrCreate(
                ['id_eventos_programados' => $this->eventoId],
                $data
            );

            // Sincronizar artistas (RF5)
            $evento->artistas()->sync($this->artistasSeleccionados);

            // Sincronizar localidades con datos pivot (RF2)
            $syncLocalidades = [];
            foreach ($this->localidadesSeleccionadas as $idLocalidad => $dataLocalidad) {
                if (isset($dataLocalidad['cantidad']) && isset($dataLocalidad['valor'])) {
                    $syncLocalidades[$idLocalidad] = [
                        'cantidad_disponible' => $dataLocalidad['cantidad'],
                        'valor' => $dataLocalidad['valor'],
                    ];
                }
            }
            // Esto asume una tabla pivot con campos 'cantidad_disponible' y 'valor'
            $evento->localidades()->sync($syncLocalidades);

            DB::commit();
            session()->flash('message', $this->eventoId ? 'Evento actualizado exitosamente' : 'Evento creado exitosamente');

            // Notificar al componente padre para refrescar o cerrar
            $this->dispatch('eventoGuardado');
            $this->dispatch('cerrar-modal');
        } catch (\Exception $e) {
            DB::rollBack();
            // Mostrar error general si no es de validación
            session()->flash('error', 'Ocurrió un error al guardar el evento: ' . $e->getMessage());
        }
    }

    public function resetFormulario()
    {
        $this->reset(['eventoId', 'nombre', 'descripcion', 'fecha', 'horario', 'fecha_fin', 'hora_fin', 'lugar', 'municipio', 'departamento', 'id_estado', 'artistasSeleccionados', 'localidadesSeleccionadas', 'currentStep']);
    }

    public function render()
    {
        return view('livewire.eventos.evento-form');
    }
}
