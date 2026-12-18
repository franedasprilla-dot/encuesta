<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function formulario() { return view('auth.login'); }

    public function ingresar(Request $r)
    {
        $datos = $r->validate(['usuario' => 'required|string', 'password' => 'required|string']);
        $clave = 'login:'.strtolower($datos['usuario']).'|'.$r->ip();
        if (RateLimiter::tooManyAttempts($clave, 5)) {
            return back()->withErrors(['usuario' => 'Demasiados intentos. Espere '.RateLimiter::availableIn($clave).' segundos.']);
        }
        if (! Auth::attempt(['usuario' => $datos['usuario'], 'password' => $datos['password'], 'activo' => true], $r->boolean('recordar'))) {
            RateLimiter::hit($clave, 60);
            return back()->withErrors(['usuario' => 'Usuario o contraseña incorrectos.'])->onlyInput('usuario');
        }
        RateLimiter::clear($clave);
        $r->session()->regenerate();
        Auditoria::registrar('ingreso');
        return redirect()->intended('/');
    }

    public function salir(Request $r)
    {
        Auditoria::registrar('salida');
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }

    public function cuenta() { return view('auth.cuenta'); }

    public function cambiarClave(Request $r)
    {
        $r->validate([
            'actual' => 'required|current_password',
            'password' => 'required|string|min:10|confirmed',
        ], [], ['actual' => 'contraseña actual', 'password' => 'nueva contraseña']);
        $r->user()->update(['password' => $r->password, 'debe_cambiar_clave' => false]);
        Auditoria::registrar('cambio_clave', $r->user());
        return redirect()->route('panel')->with('ok', 'Contraseña actualizada.');
    }
}
