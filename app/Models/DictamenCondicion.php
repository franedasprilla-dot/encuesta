<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DictamenCondicion extends Model
{
    protected $table = 'dictamen_condiciones';
    protected $guarded = ['id'];
    protected $casts = ['fecha_cumplimiento' => 'date'];

    public function dictamen() { return $this->belongsTo(Dictamen::class); }
    public function documentos() { return $this->hasMany(DocumentoSoporte::class, 'condicion_id')->orderBy('orden'); }
    public function evidencias() { return $this->hasMany(Evidencia::class, 'condicion_id')->orderBy('id'); }
}
