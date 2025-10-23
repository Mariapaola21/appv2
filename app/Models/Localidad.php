<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Localidad extends Model
{
    protected $table = 'localidades_disponibles';
    protected $primaryKey = 'id_localidades_disponibles';
    
    protected $fillable = [
        'tipo_localidad',
        'cantidad_boletas',
        'valor_boletas'
    ];

    protected $casts = [
        'cantidad_boletas' => 'integer',
        'valor_boletas' => 'decimal:2',
    ];

    // Relación many-to-many con Eventos
    public function eventos(): BelongsToMany
    {
        return $this->belongsToMany(Evento::class, 'evento_localidad', 'id_localidad', 'id_evento')
            ->withPivot('cantidad_disponible');
    }

    // Scope para filtrar por tipo de localidad
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_localidad', 'like', "%{$tipo}%");
    }

    // Scope para localidades con boletas disponibles
    public function scopeConBoletasDisponibles($query)
    {
        return $query->where('cantidad_boletas', '>', 0);
    }
}
