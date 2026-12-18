<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Datos de identificación, separados de las respuestas y cifrados con APP_KEY. Solo rol admin. */
class Identidad extends Model
{
    protected $table = 'identidades';
    protected $guarded = ['id'];
    protected $casts = [
        'nombre' => 'encrypted', 'documento' => 'encrypted', 'contacto' => 'encrypted',
        'representante_nombre' => 'encrypted', 'representante_documento' => 'encrypted',
        'representante_contacto' => 'encrypted',
    ];

    public static function huella(?string $documento): ?string
    {
        $limpio = preg_replace('/\D/', '', (string) $documento);
        return $limpio === '' ? null : hash_hmac('sha256', $limpio, config('app.key'));
    }
}
