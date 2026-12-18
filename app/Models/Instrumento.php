<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instrumento extends Model
{
    protected $guarded = ['id'];

    public function escala() { return $this->hasMany(EscalaOpcion::class)->orderBy('valor'); }
    public function secciones() { return $this->hasMany(Seccion::class)->orderBy('orden'); }
    public function fases() { return $this->hasMany(FaseValidacion::class)->orderBy('numero'); }
    public function jueces() { return $this->hasMany(Juez::class); }
    public function aplicaciones() { return $this->hasMany(Aplicacion::class); }

    /** Ítems activos del instrumento, en orden de presentación. */
    public function itemsOrdenados()
    {
        return Item::query()
            ->join('dimensiones as d', 'd.id', '=', 'items.dimension_id')
            ->join('secciones as s', 's.id', '=', 'd.seccion_id')
            ->where('s.instrumento_id', $this->id)
            ->where('items.activo', true)
            ->orderBy('s.orden')->orderBy('d.orden')->orderBy('items.orden')
            ->select('items.*')
            ->get();
    }

    /** El instrumento con el que trabaja la app (el más reciente). */
    public static function actual(): ?self
    {
        return static::orderByDesc('id')->first();
    }
}
