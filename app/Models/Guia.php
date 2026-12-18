<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guia extends Model
{
    protected $guarded = ['id'];

    public function categorias() { return $this->hasMany(GuiaCategoria::class)->orderBy('orden'); }
    public function registros() { return $this->hasMany(RegistroCampo::class); }
}
