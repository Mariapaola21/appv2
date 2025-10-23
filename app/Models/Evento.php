<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evento extends Model
{
    protected $table = 'eventos_disponibles';
    protected $primaryKey = 'id_eventos_programados';
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'fecha',
        'horario',
        'fecha_fin',
        'hora_fin',
        'lugar',
        'municipio',
        'departamento',
        'id_estado'
    ];

    protected $casts = [
        'fecha' => 'date',
        'horario' => 'datetime:H:i:s',
        'fecha_fin' => 'date',
        'hora_fin' => 'datetime:H:i:s',
    ];

    // Relación con Estado
    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'id_estado', 'id_estado');
    }

    // Relación many-to-many con Artistas (a través de tabla pivote)
    public function artistas(): BelongsToMany
    {
        return $this->belongsToMany(Artista::class, 'evento_artista', 'id_evento', 'id_artista');
    }

    // Relación many-to-many con Localidades (a través de tabla pivote)
    public function localidades(): BelongsToMany
    {
        return $this->belongsToMany(Localidad::class, 'evento_localidad', 'id_evento', 'id_localidad');
    }

    // Relación con Compras
    public function compras(): HasMany
    {
        return $this->hasMany(Compra::class, 'id_evento', 'id_eventos_programados');
    }

    // Relación con Detalles de Compra
    public function compraDetalles(): HasMany
    {
        return $this->hasMany(CompraDetalle::class, 'id_evento', 'id_eventos_programados');
    }

    // Scope para filtrar por municipio
    public function scopePorMunicipio($query, $municipio)
    {
        return $query->where('municipio', 'like', "%{$municipio}%");
    }

    // Scope para filtrar por departamento
    public function scopePorDepartamento($query, $departamento)
    {
        return $query->where('departamento', 'like', "%{$departamento}%");
    }

    // Scope para filtrar por fecha
    public function scopePorFecha($query, $fecha)
    {
        return $query->whereDate('fecha', $fecha);
    }

    // Scope para eventos disponibles (estado activo)
    public function scopeDisponibles($query)
    {
        return $query->whereHas('estado', function($q) {
            $q->where('descripcion', 'Disponible');
        });
    }
}
