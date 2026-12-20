<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContrasenaController extends Controller
{
    // GET: muestra el formulario
    public function edit()
    {
        $usuario = $this->usuarioActual();

        if (!$usuario) {
            return redirect()->route('login');
        }

        return view('cambiarContrasena', ['usuario' => $usuario]);
    }

    // POST: comprueba y guarda la nueva contraseña
    public function update(Request $request)
    {
        $usuario = $this->usuarioActual();

        if (!$usuario) {
            return redirect()->route('login');
        }

        $actual = $request->input('password_actual');
        $nueva = $request->input('password');
        $repetida = $request->input('password_confirmation');

        if ($actual !== $usuario->password) {
            $error = 'La contraseña actual no es correcta.';
        } elseif (strlen($nueva) < 8) {
            $error = 'La nueva contraseña debe tener al menos 8 caracteres.';
        } elseif ($nueva !== $repetida) {
            $error = 'Las contraseñas nuevas no coinciden.';
        } elseif ($nueva === $actual) {
            $error = 'La nueva contraseña debe ser distinta de la actual.';
        } else {
            $usuario->password = $nueva;
            $usuario->must_change_password = false;
            $usuario->save();

            return redirect()->route('panel')->with('exito', 'Contraseña actualizada.');
        }

        return back()->with('error', $error);
    }
}