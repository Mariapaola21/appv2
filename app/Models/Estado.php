<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estado extends Model
{
    protected $table = 'estado';
    protected $primaryKey = 'id_estado';
    
    protected $fillable = [
        'descripcion'
    ];

    // Relación con Eventos
    public function eventos(): HasMany
    {
        return $this->hasMany(Evento::class, 'id_estado', 'id_estado');
    }

    // Relación con Compras
    public function compras(): HasMany
    {
        return $this->hasMany(Compra::class, 'id_estado', 'id_estado');
    }
}
