<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{
    protected $table = 'auditoria';
    public $timestamps = false;
    protected $guarded = [];

    public function usuario() { return $this->belongsTo(User::class, 'user_id'); }

    public static function registrar(string $accion, ?Model $entidad = null, ?string $detalle = null): void
    {
        static::create([
            'user_id' => auth()->id(),
            'accion' => $accion,
            'entidad' => $entidad ? class_basename($entidad) : null,
            'entidad_id' => $entidad?->getKey(),
            'detalle' => $detalle,
            'ip' => request()?->ip(),
        ]);
    }
}
