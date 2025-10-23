<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Artista extends Model
{
    protected $table = 'artistas';
    protected $primaryKey = 'id_artistas';
    
    protected $fillable = [
        'nombre',
        'genero_musical',
        'ciudad'
    ];

    // Relación many-to-many con Eventos
    public function eventos(): BelongsToMany
    {
        return $this->belongsToMany(Evento::class, 'evento_artista', 'id_artista', 'id_evento');
    }

    // Scope para filtrar por género musical
    public function scopePorGenero($query, $genero)
    {
        return $query->where('genero_musical', 'like', "%{$genero}%");
    }

    // Scope para filtrar por ciudad
    public function scopePorCiudad($query, $ciudad)
    {
        return $query->where('ciudad', 'like', "%{$ciudad}%");
    }

    // Método para verificar disponibilidad en una fecha y hora
    public function estaDisponible($fecha, $horario)
    {
        return !$this->eventos()
            ->where('fecha', $fecha)
            ->where('horario', $horario)
            ->exists();
    }
}
