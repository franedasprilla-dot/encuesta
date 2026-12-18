<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evidencia extends Model
{
    protected $table = 'evidencias';
    protected $guarded = ['id'];
    protected $casts = ['fecha' => 'date'];

    public const TIPOS = [
        'enlace' => 'Enlace / acceso al formulario',
        'captura_formulario' => 'Captura del formulario',
        'convocatoria' => 'Convocatoria o difusión (WhatsApp, correo)',
        'consentimiento' => 'Consentimiento informado',
        'reporte_plataforma' => 'Reporte de la plataforma',
        'constancia' => 'Constancia / autorización firmada',
        'otro' => 'Otro',
    ];

    public function aplicacion() { return $this->belongsTo(Aplicacion::class); }
    public function registro() { return $this->belongsTo(RegistroCampo::class, 'registro_id'); }
    public function condicion() { return $this->belongsTo(DictamenCondicion::class, 'condicion_id'); }
    public function conservacion() { return $this->belongsTo(ConservacionDato::class, 'conservacion_id'); }
    public function fase() { return $this->belongsTo(FaseValidacion::class, 'fase_id'); }
    public function juez() { return $this->belongsTo(Juez::class); }
    public function usuario() { return $this->belongsTo(User::class, 'user_id'); }

    public function esImagen(): bool
    {
        return $this->archivo && preg_match('/\.(png|jpe?g|gif|webp)$/i', $this->archivo);
    }
}
