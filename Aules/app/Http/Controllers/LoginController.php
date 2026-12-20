<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LoginController extends Controller
{
    public function create()
    {
        if ($this->usuarioActual()) {
            return redirect()->route('panel');
        }

        return view('login');
    }

    public function store(Request $request) {
        $request->validate([
            'email' => 'required|string|max:100',
            'password' => 'required|string|max:100',
        ]);

        $usuario = User::where('email', $request->input('email'))->first();

        if (!$usuario || $usuario->password !== $request->input('password')) {
            return back()->withInput()->with('error', 'Usuario o contraseña incorrectos.');
        }

        session()->regenerate();
        session()->put('usuario_id', $usuario->id);
        $this->registrarAcceso($usuario);

        if ($request->input('recordar')) {
            Cookie::queue('recordar', $usuario->id, 60 * 24 * 30);
        }

        if ($usuario->must_change_password) {
            return redirect()->route('contrasena.edit');
        }

        return redirect()->route('panel');
    }
        public function destroy()
    {
        session()->invalidate();
        Cookie::queue(Cookie::forget('recordar'));

        return redirect()->route('login');
    }
}