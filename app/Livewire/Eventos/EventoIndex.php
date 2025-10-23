<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Evento;
use App\Models\Estado;

class EventoIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $filtroEstado = '';
    public $filtroMunicipio = '';
    public $estados, $municipios = [];

    protected $listeners = ['eventoGuardado'=>'render'];

    public function mount()
    {
        $this->estados = Estado::all();
        $this->municipios = Evento::distinct('municipio')->pluck('municipio');
    }

    public function eliminarEvento($id)
    {
        $evento = Evento::find($id);
        if($evento && !$evento->compras()->exists()){
            $evento->delete();
            session()->flash('message','Evento eliminado');
        } else {
            session()->flash('error','No se puede eliminar');
        }
    }

    public function render()
    {
        $query = Evento::query();
        if($this->search) $query->where('nombre','like','%'.$this->search.'%');
        if($this->filtroEstado) $query->where('id_estado',$this->filtroEstado);
        if($this->filtroMunicipio) $query->where('municipio',$this->filtroMunicipio);

        $eventos = $query->with(['estado','artistas'])->paginate(6);

        return view('livewire.eventos.evento-index', compact('eventos'));

    }

}