<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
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

    public function estado() {
        $usuario = new Usuario();

        return view('estado', compact('usuario'));
    }

    public function destroy($id) {
        return redirect()->route('usuarios.index')
            ->with('exito', 'El usuario ha sido eliminado correctamente');
    }

    public function store(Request $request) {
        $datosValidados = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        return 'datos validados';
    }
}
