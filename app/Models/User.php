<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'cargo', 'usuario', 'email', 'password', 'rol', 'activo', 'debe_cambiar_clave'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed', 'activo' => 'boolean', 'debe_cambiar_clave' => 'boolean'];

    public function esAdmin(): bool { return $this->rol === 'admin'; }
    public function puedeEditar(): bool { return in_array($this->rol, ['admin', 'investigador'], true); }
}
