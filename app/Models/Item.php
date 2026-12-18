<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    public $timestamps = false;
    protected $guarded = ['id'];
    protected $casts = ['invertido' => 'boolean', 'activo' => 'boolean', 'sensible' => 'boolean'];

    public function dimension() { return $this->belongsTo(Dimension::class); }
}
