<?php

namespace App\Livewire;

use App\Models\Evento;
use App\Models\Compra;
use App\Models\Persona;
use App\Models\Artista;
use Livewire\Component;

class Dashboard extends Component
{
    public $estadisticas = [];
    
    public function mount()
    {
        $this->cargarEstadisticas();
    }
    
    public function cargarEstadisticas()
    {
        $this->estadisticas = [
            'total_eventos' => Evento::count(),
            'eventos_activos' => Evento::whereHas('estado', function($q) {
                $q->where('descripcion', 'Disponible');
            })->count(),
            'total_compras' => Compra::count(),
            'total_usuarios' => Persona::count(),
            'total_artistas' => Artista::count(),
            'ventas_mes' => Compra::whereMonth('fecha_compra', now()->month)
                ->whereYear('fecha_compra', now()->year)
                ->sum('total'),
        ];
    }
    
    public function render()
    {
        // Obtener eventos próximos
        $eventosProximos = Evento::with(['estado', 'artistas'])
            ->where('fecha', '>=', now()->toDateString())
            ->orderBy('fecha', 'asc')
            ->limit(5)
            ->get();
            
        // Obtener compras recientes
        $comprasRecientes = Compra::with(['persona', 'evento', 'estado'])
            ->orderBy('fecha_compra', 'desc')
            ->limit(5)
            ->get();
            
        return view('livewire.dashboard', [
            'eventosProximos' => $eventosProximos,
            'comprasRecientes' => $comprasRecientes,
        ]);
    }
}