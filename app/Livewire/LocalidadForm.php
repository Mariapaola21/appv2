<?php

namespace App\Livewire\Localidades;

use Livewire\Component;
use App\Models\Localidad; // Mapea a la tabla 'localidades_disponibles'

class LocalidadForm extends Component
{
    // Propiedades para los campos de la tabla 'localidades_disponibles'
    public $tipo_localidad;

    // Aunque tu tabla tiene 'cantidad_boletas' y 'valor_boletas',
    // para RF3 solo se pide el 'código' y 'nombre' (tipo_localidad).
    // Las otras dos columnas son mejor manejadas por evento (RF2).
    // Para simplificar, solo pediremos el nombre aquí.
    public $valor_base = 0; // Valor de referencia
    public $cantidad_maxima = 0; // Cantidad máxima de referencia (opcional)

    protected $rules = [
        'tipo_localidad' => 'required|string|max:100|unique:localidades_disponibles,tipo_localidad',
        'valor_base' => 'required|numeric|min:0',
        'cantidad_maxima' => 'nullable|integer|min:0',
    ];

    public function guardarLocalidad()
    {
        $this->validate();

        Localidad::create([
            'tipo_localidad' => $this->tipo_localidad,
            'valor_boletas' => $this->valor_base,
            'cantidad_boletas' => $this->cantidad_maxima ?? 0,
        ]);

        // Muestra un mensaje de éxito
        session()->flash('message', 'Localidad registrada exitosamente.');
        
        // Limpia el formulario
        $this->reset(['tipo_localidad', 'valor_base', 'cantidad_maxima']);
        
        // Opcionalmente, emite un evento para que otros componentes se actualicen
        $this->dispatch('localidadCreada');
    }

    public function render()
    {
        return view('livewire.localidades.localidad-form');
    }
}