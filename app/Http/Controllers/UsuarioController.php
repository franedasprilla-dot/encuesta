<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index()
    {
        return view('usuarios.index', [
            'usuarios' => User::orderBy('name')->get(),
            'auditoria' => Auditoria::with('usuario:id,name')->orderByDesc('id')->limit(60)->get(),
        ]);
    }

    public function guardar(Request $r, ?User $usuario = null)
    {
        $d = $r->validate([
            'name' => 'required|string|max:120', 'cargo' => 'nullable|string|max:160',
            'usuario' => ['required', 'alpha_dash', 'max:60', Rule::unique('users')->ignore($usuario?->id)],
            'email' => 'nullable|email', 'rol' => 'required|in:admin,investigador,consulta',
            'password' => [$usuario ? 'nullable' : 'required', 'string', 'min:10'],
        ]);
        $d['activo'] = $usuario ? $r->boolean('activo') : true;
        if (empty($d['password'])) unset($d['password']);
        elseif (! $usuario || $usuario->id !== auth()->id()) $d['debe_cambiar_clave'] = true; // la asignada por el administrador es temporal
        if ($usuario && $usuario->id === auth()->id() && ($d['rol'] !== 'admin' || ! $d['activo'])) {
            return back()->withErrors('No puede quitarse a sí mismo el rol de administrador ni desactivarse.');
        }
        $usuario ? $usuario->update($d) : $usuario = User::create($d);
        Auditoria::registrar('usuario_guardado', $usuario, $usuario->usuario);
        return back()->with('ok', "Usuario {$usuario->usuario} guardado.");
    }
}
