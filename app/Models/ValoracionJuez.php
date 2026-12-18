<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValoracionJuez extends Model
{
    protected $table = 'valoraciones_juez';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function juez() { return $this->belongsTo(Juez::class); }
    public function dimension() { return $this->belongsTo(Dimension::class); }
}
