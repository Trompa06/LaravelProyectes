<?php

namespace App\Http\Controllers;

use App\Models\User;

abstract class Controller
{
    protected function usuarioActual() {
        $id = session()->get('usuario_id');

        if (!$id) {
            $id = request()->cookie('recordar');

            if ($id) {
                session()->regenerate();
                session()->put('usuario_id', $id);
                $this->registrarAcceso(User::find($id));
            }
        }


        if (!$id) {
            return null;
        }

        return User::find($id);
    }
    protected function registrarAcceso($usuario)
    {
        if (!$usuario) {
            return;
        }

        session()->put('ultimo_acceso', $usuario->last_login_at);
        $usuario->last_login_at = date('Y-m-d H:i:s');
        $usuario->save();
    }
}