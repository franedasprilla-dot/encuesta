<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroCampo extends Model
{
    protected $table = 'registros_campo';
    protected $guarded = ['id'];
    protected $casts = ['fecha' => 'date', 'nombre_autorizado' => 'boolean', 'evidencia' => 'boolean'];

    public function guia() { return $this->belongsTo(Guia::class); }
    public function evidencias() { return $this->hasMany(Evidencia::class, 'registro_id')->orderBy('fecha')->orderBy('id'); }
    public function fragmentos() { return $this->hasMany(Fragmento::class, 'registro_id'); }

    /** Nombre a mostrar: si no hay autorización escrita, solo el perfil. */
    public function nombreVisible(): string
    {
        return $this->nombre_autorizado ? $this->participante : ($this->perfil ?: 'Participante '.$this->codigo);
    }
}
