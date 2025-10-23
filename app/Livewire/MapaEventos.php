<?php

namespace App\Http\Livewire;

use Livewire\Component;

class MapaEventos extends Component
{
    public $eventos = [];
    public $centro = [4.5709, -74.2973]; // Centro de Colombia

    public function mount()
    {
        // Aquí podrías cargar los eventos desde la base de datos
        $this->eventos = [
            ['nombre' => 'Expofuturo Pereira', 'lat' => 4.7939, 'lng' => -75.7391],
            ['nombre' => 'Feria de las Flores', 'lat' => 6.2442, 'lng' => -75.5812],
            ['nombre' => 'Festival Petronio Álvarez', 'lat' => 3.4516, 'lng' => -76.5319],
        ];
    }

    public function centrarMapa($lat, $lng)
    {
        $this->centro = [$lat, $lng];
        $this->dispatchBrowserEvent('centrar-mapa', ['lat' => $lat, 'lng' => $lng]);
    }

    public function render()
    {
        return view('livewire.mapa-eventos');
    }
}
