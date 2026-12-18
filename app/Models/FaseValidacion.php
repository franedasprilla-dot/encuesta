<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaseValidacion extends Model
{
    public function evidencias() { return $this->hasMany(Evidencia::class, 'fase_id')->orderBy('referencia')->orderBy('id'); }
    protected $table = 'fases_validacion';
    public $timestamps = false;
    protected $guarded = ['id'];
    protected $casts = ['fecha_inicio' => 'date', 'fecha_fin' => 'date'];
}
