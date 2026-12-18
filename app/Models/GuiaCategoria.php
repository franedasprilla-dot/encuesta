<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuiaCategoria extends Model
{
    protected $table = 'guia_categorias';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function guia() { return $this->belongsTo(Guia::class); }
    public function preguntas() { return $this->hasMany(GuiaPregunta::class, 'categoria_id')->orderBy('orden'); }
}
