<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Participante extends Model
{
    protected $guarded = ['id'];
    protected $casts = [
        'consentimiento_at' => 'datetime', 'firma_at' => 'datetime', 'completado_at' => 'datetime',
        'acepta_datos_sensibles' => 'boolean', 'asentimiento_menor' => 'boolean',
    ];

    public function aplicacion() { return $this->belongsTo(Aplicacion::class); }
    public function respuestas() { return $this->hasMany(Respuesta::class); }
    public function identidad() { return $this->hasOne(Identidad::class); }

    public static function grupoEdad(?int $edad): ?string
    {
        if ($edad === null) return null;
        return match (true) {
            $edad < 14 => '<14',
            $edad <= 17 => '14–17',
            $edad === 18 => '18',
            $edad <= 22 => '19–22',
            $edad <= 28 => '23–28',
            default => '>28',
        };
    }

    /** Siguiente seudónimo libre con el prefijo dado: EVN-001, EVN-002… */
    public static function siguienteCodigo(string $prefijo): string
    {
        $max = DB::table('participantes')->where('codigo', 'like', $prefijo.'-%')
            ->selectRaw('MAX(CAST(SUBSTRING(codigo, ?) AS UNSIGNED)) m', [strlen($prefijo) + 2])->value('m');
        return sprintf('%s-%03d', $prefijo, ((int) $max) + 1);
    }
}
