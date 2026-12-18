<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dimension extends Model
{
    protected $table = 'dimensiones';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function seccion() { return $this->belongsTo(Seccion::class); }
    public function items() { return $this->hasMany(Item::class)->orderBy('orden'); }

    public function etiqueta(): string { return $this->codigo.'. '.$this->nombre; }
}
