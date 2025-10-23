<?php

namespace App\Models;

// CAMBIO 1: Importar la clase base de Autenticación
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Hash; // Necesaria para el hasheo

// CAMBIO 2: Heredar de Authenticatable
class Persona extends Authenticatable
{
    protected $table = 'persona';
    protected $primaryKey = 'id_persona';
    
    protected $fillable = [
        'nombre',
        'correo',
        'documento',
        'contraseña',
        'id_tipo_persona'
    ];

    protected $hidden = [
        'contraseña',
    ];

    // CAMBIO 3: Indicar a Laravel qué campo usar como contraseña
    public function getAuthPassword()
    {
        return $this->contraseña;
    }

    // CAMBIO 4: Mutador para hashear la contraseña automáticamente
    public function setContraseñaAttribute($value)
    {
        // Esto hashea la contraseña antes de guardarla en la base de datos
        // Usa un condicional para no hashear si ya parece hasheada (útil al actualizar)
        $this->attributes['contraseña'] = (Hash::info($value)['algo'] === null) 
            ? Hash::make($value) 
            : $value;
    }

    // Relación con TipoPersona (Se mantiene igual)
    public function tipoPersona(): BelongsTo
    {
        return $this->belongsTo(TipoPersona::class, 'id_tipo_persona', 'id_tipo_persona');
    }


    // Relación con Compras
    public function compras(): HasMany
    {
        return $this->hasMany(Compra::class, 'id_persona', 'id_persona');
    }

    // Scope para administradores
    public function scopeAdministradores($query)
    {
        return $query->whereHas('tipoPersona', function($q) {
            $q->where('descripcion', 'Administrador');
        });
    }

    // Scope para compradores
    public function scopeCompradores($query)
    {
        return $query->whereHas('tipoPersona', function($q) {
            $q->where('descripcion', 'Comprador');
        });
    }

    // Método para verificar si es administrador
    public function esAdministrador(): bool
    {
        return $this->tipoPersona && $this->tipoPersona->descripcion === 'Administrador';
    }

    // Método para verificar si es comprador
    public function esComprador(): bool
    {
        return $this->tipoPersona && $this->tipoPersona->descripcion === 'Comprador';
    }
}


   
   


