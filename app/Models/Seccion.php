<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seccion extends Model
{
    protected $table = 'secciones';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function instrumento() { return $this->belongsTo(Instrumento::class); }
    public function dimensiones() { return $this->hasMany(Dimension::class)->orderBy('orden'); }
}
