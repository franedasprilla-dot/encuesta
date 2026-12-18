<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fragmento extends Model
{
    /** Solo se cita textualmente si se autorizó y el registro tiene la ratificación escrita confirmada. */
    public function citable(): bool { return $this->cita_autorizada && $this->registro?->ratificacion === 'ratificada'; }

    protected $guarded = ['id'];
    protected $casts = ['cita_autorizada' => 'boolean'];

    public function registro() { return $this->belongsTo(RegistroCampo::class, 'registro_id'); }
    public function categoria() { return $this->belongsTo(GuiaCategoria::class, 'categoria_id'); }
}
