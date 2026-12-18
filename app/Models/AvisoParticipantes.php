<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvisoParticipantes extends Model
{
    protected $table = 'avisos_participantes';
    protected $guarded = ['id'];
    protected $casts = ['sometido_at' => 'date', 'aprobado_at' => 'date', 'difundido_at' => 'date'];

    public function dictamen() { return $this->belongsTo(Dictamen::class); }
    public function aplicacion() { return $this->belongsTo(Aplicacion::class); }
}
