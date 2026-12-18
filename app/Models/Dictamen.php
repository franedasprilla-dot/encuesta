<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dictamen extends Model
{
    protected $table = 'dictamenes';
    protected $guarded = ['id'];
    protected $casts = ['fecha_emision' => 'date', 'fecha_notificacion' => 'date', 'fecha_limite' => 'date', 'autoriza_recoleccion' => 'boolean'];

    public const RESULTADOS = [
        'favorable' => 'Favorable', 'favorable_condicionado' => 'Favorable condicionado',
        'pendiente_correccion' => 'Pendiente de corrección', 'no_favorable' => 'No favorable', 'exento' => 'Exento',
    ];

    public function condiciones() { return $this->hasMany(DictamenCondicion::class)->orderBy('numero'); }
    public function aviso() { return $this->hasOne(AvisoParticipantes::class); }

    /** Dictamen vigente: el de emisión más reciente. */
    public static function actual(): ?self
    {
        return static::orderByDesc('fecha_emision')->orderByDesc('id')->first();
    }

    /** Solo se puede recoger datos nuevos si el dictamen vigente lo autoriza expresamente (favorable o condicionado cumplido). */
    public static function permiteRecoleccion(): bool
    {
        $d = static::actual();
        return $d !== null && $d->autoriza_recoleccion && in_array($d->resultado, ['favorable', 'favorable_condicionado'], true);
    }

    public function diasHabilesRestantes(): ?int
    {
        if (! $this->fecha_limite) return null;
        $hoy = now()->startOfDay();
        if ($hoy->gt($this->fecha_limite)) return -$hoy->diffInWeekdays($this->fecha_limite);
        return $hoy->diffInWeekdays($this->fecha_limite);
    }
}
