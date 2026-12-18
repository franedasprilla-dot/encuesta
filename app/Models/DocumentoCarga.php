<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoCarga extends Model
{
    protected $table = 'documento_cargas';
    protected $guarded = ['id'];
    protected $casts = ['fecha_firma' => 'date', 'anulada' => 'boolean'];

    public function documento() { return $this->belongsTo(DocumentoSoporte::class, 'documento_id'); }
    public function usuario() { return $this->belongsTo(User::class, 'user_id'); }
}
