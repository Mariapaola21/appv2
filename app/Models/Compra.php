<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Compra extends Model
{
    protected $table = 'compras';
    
    protected $fillable = [
        'id_persona',
        'id_evento',
        'fecha_compra',
        'total',
        'id_estado',
        'id_metodo_pago'
    ];

    protected $casts = [
        'fecha_compra' => 'datetime',
        'total' => 'decimal:2',
    ];

    // Relación con Persona
    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_persona', 'id_persona');
    }

    // Relación con Evento
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'id_evento', 'id_eventos_programados');
    }

    // Relación con Estado
    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'id_estado', 'id_estado');
    }

    // Relación con MetodoPago
    public function metodoPago(): BelongsTo
    {
        return $this->belongsTo(MetodoPago::class, 'id_metodo_pago', 'id');
    }

    // Relación con detalles de compra
    public function detalles(): HasMany
    {
        return $this->hasMany(CompraDetalle::class, 'id_compra', 'id');
    }

    // Scope para filtrar por persona
    public function scopePorPersona($query, $personaId)
    {
        return $query->where('id_persona', $personaId);
    }

    // Scope para filtrar por estado
    public function scopePorEstado($query, $estado)
    {
        return $query->whereHas('estado', function($q) use ($estado) {
            $q->where('descripcion', $estado);
        });
    }
}
