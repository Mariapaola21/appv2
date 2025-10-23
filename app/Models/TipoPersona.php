<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoPersona extends Model
{
    protected $table = 'tipo_persona';
    protected $primaryKey = 'id_tipo_persona';
    
    protected $fillable = [
        'descripcion'
    ];

    // Relación con Personas
    public function personas(): HasMany
    {
        return $this->hasMany(Persona::class, 'id_tipo_persona', 'id_tipo_persona');
    }
}
