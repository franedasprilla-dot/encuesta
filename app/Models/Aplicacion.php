<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Aplicacion extends Model
{
    protected $table = 'aplicaciones';
    protected $guarded = ['id'];
    protected $casts = ['fecha_inicio' => 'date', 'fecha_fin' => 'date', 'admite_menores' => 'boolean', 'embudo' => 'array'];

    protected static function booted(): void
    {
        static::creating(function (self $a) {
            $a->token ??= Str::random(24);
        });
    }

    public function instrumento() { return $this->belongsTo(Instrumento::class); }
    public function participantes() { return $this->hasMany(Participante::class); }
    public function evidencias() { return $this->hasMany(Evidencia::class)->orderBy('fecha')->orderBy('id'); }

    public function estaAbierta(): bool
    {
        if ($this->estado !== 'abierta') return false;
        if (! Dictamen::permiteRecoleccion()) return false; // dictamen CEI: sin aval favorable no hay recolección nueva
        $hoy = now()->startOfDay();
        if ($this->fecha_inicio && $hoy->lt($this->fecha_inicio)) return false;
        if ($this->fecha_fin && $hoy->gt($this->fecha_fin)) return false;
        return true;
    }

    public function enlacePublico(): string { return url('/e/'.$this->token); }
}
