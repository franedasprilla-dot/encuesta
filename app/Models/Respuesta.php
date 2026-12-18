<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Respuesta extends Model
{
    public $timestamps = false;
    protected $guarded = ['id'];

    public function item() { return $this->belongsTo(Item::class); }
}
