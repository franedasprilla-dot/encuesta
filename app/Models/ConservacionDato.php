<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConservacionDato extends Model
{
    protected $table = 'conservacion_datos';
    protected $guarded = ['id'];
    protected $casts = ['identifica' => 'boolean', 'fecha_prevista' => 'date', 'suprimido_at' => 'date'];

    public function evidencias() { return $this->hasMany(Evidencia::class, 'conservacion_id')->orderBy('id'); }
}
