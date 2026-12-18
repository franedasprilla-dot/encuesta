<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuiaPregunta extends Model
{
    protected $table = 'guia_preguntas';
    public $timestamps = false;
    protected $guarded = ['id'];
}
