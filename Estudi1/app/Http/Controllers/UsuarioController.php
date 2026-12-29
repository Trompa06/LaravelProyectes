<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function show($id) {
        $usuario = [
            'id' => $id,
            'nombre' => 'Andreu',
            'email' => 'example@email.com'
        ];

        //return view('perfil', ['user' => $usuario]);
        return view('admin.usuarios.perfil', compact('usuario'));
    }

    public function destroy($id) {
        return redirect()->route('usuarios.index')
            ->with('exito', 'El usuario ha sido eliminado correctamente');
    }
}
