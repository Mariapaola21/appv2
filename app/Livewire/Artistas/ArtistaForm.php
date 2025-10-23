<?php

namespace App\Livewire\Artistas;

use Livewire\Component;
use App\Models\Artista; // Mapea a la tabla 'artistas'

class ArtistaForm extends Component
{
    // Propiedades para los campos de la tabla 'artistas'
    public $nombre;
    public $genero_musical;
    public $ciudad;

    protected $rules = [
        'nombre' => 'required|string|max:100',
        'genero_musical' => 'required|string|max:100',
        'ciudad' => 'required|string|max:100',
    ];

public function guardarArtista()
{
    $this->validate();

    Artista::create([
        'nombre' => $this->nombre,
        'genero_musical' => $this->genero_musical,
        'ciudad' => $this->ciudad,
    ]);

    session()->flash('message', 'Artista registrado exitosamente.');
    $this->reset(['nombre', 'genero_musical', 'ciudad']);
}

    public function render()
    {
        return view('livewire.artistas.artista-form');
    }
}