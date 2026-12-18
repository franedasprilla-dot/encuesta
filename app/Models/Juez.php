<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Juez extends Model
{
    protected $table = 'jueces';
    protected $guarded = ['id'];
    protected $casts = ['fecha_valoracion' => 'date', 'constancia_firmada' => 'boolean'];

    public function evidencias() { return $this->hasMany(Evidencia::class)->orderBy('referencia')->orderBy('id'); }
    public function valoraciones() { return $this->hasMany(ValoracionJuez::class); }
}
