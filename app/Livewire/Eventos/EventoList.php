<?php

namespace App\Livewire\Eventos;

use App\Models\Evento;
use App\Models\Estado;
use Livewire\Component;
use Livewire\WithPagination;

class EventoList extends Component
{
    use WithPagination;
    
    public $search = '';
    public $filtroEstado = '';
    public $filtroMunicipio = '';
    public $sortBy = 'fecha';
    public $sortDirection = 'asc';
    
    protected $queryString = [
        'search' => ['except' => ''],
        'filtroEstado' => ['except' => ''],
        'filtroMunicipio' => ['except' => ''],
        'sortBy' => ['except' => 'fecha'],
        'sortDirection' => ['except' => 'asc'],
    ];
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function updatingFiltroEstado()
    {
        $this->resetPage();
    }
    
    public function updatingFiltroMunicipio()
    {
        $this->resetPage();
    }
    
    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }
    
    public function eliminarEvento($eventoId)
    {
        $evento = Evento::find($eventoId);
        
        if (!$evento) {
            session()->flash('error', 'Evento no encontrado.');
            return;
        }
        
        $tieneCompras = $evento->compras()->exists();
        $tieneDetallesCompra = $evento->compraDetalles()->exists();

        if ($tieneCompras || $tieneDetallesCompra) {
            session()->flash('error', 'No se puede eliminar el evento porque tiene compras o detalles de compra asociados.');
            return;
        }
        
        try {
            $evento->artistas()->detach();
            $evento->localidades()->detach();
            $evento->delete();
            
            session()->flash('message', 'Evento eliminado exitosamente.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar el evento: ' . $e->getMessage());
        }
    }
    
    public function render()
    {
        $query = Evento::with(['estado', 'artistas'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nombre', 'like', '%' . $this->search . '%')
                      ->orWhere('lugar', 'like', '%' . $this->search . '%')
                      ->orWhere('municipio', 'like', '%' . $this->search . '%')
                      ->orWhere('departamento', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filtroEstado, function ($query) {
                $query->whereHas('estado', function ($q) {
                    $q->where('id_estado', $this->filtroEstado);
                });
            })
            ->when($this->filtroMunicipio, function ($query) {
                $query->where('municipio', 'like', '%' . $this->filtroMunicipio . '%');
            });
            
        $eventos = $query->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);
            
        $estados = Estado::all();
        $municipios = Evento::distinct()->pluck('municipio')->filter()->sort();
        
        return view('livewire.eventos.evento-list', [
            'eventos' => $eventos,
            'estados' => $estados,
            'municipios' => $municipios,
        ]);
    }
}
