<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompraDetalle extends Model
{
    protected $table = 'compra_detalle';
    protected $primaryKey = 'id_boletas';

    protected $fillable = [
        'id_compra',
        'id_persona',
        'id_evento',
        'id_localidad',
        'cantidad_boletas',
        'valor'
    ];

    protected $casts = [
        'cantidad_boletas' => 'integer',
        'valor' => 'decimal:2'
    ];

    // Relationships
    public function compra(): BelongsTo
    {
        return $this->belongsTo(Compra::class, 'id_compra', 'id');
    }

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_persona', 'id_persona');
    }

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'id_evento', 'id_eventos_programados');
    }

    public function localidad(): BelongsTo
    {
        return $this->belongsTo(Localidad::class, 'id_localidad', 'id_localidades_disponibles');
    }
}
