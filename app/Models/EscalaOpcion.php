<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EscalaOpcion extends Model
{
    protected $table = 'escala_opciones';
    public $timestamps = false;
    protected $guarded = ['id'];
}
