<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function store(Request $request) {
        $usuario = $this->usuarioActual();

        if (!$usuario) {
            return redirect()->route('login');
        }

        if ($usuario->rol !== 'profesor') {
            return response('Acceso solo para profesores', 403);
        }

        $codigo = strtoupper((string) $request->input('codigo'));
        $nombre = $request->input('nombre');
        $horas = $request->input('horas');

        if (!$codigo || !$nombre || $horas === null) {
            $error = 'Todos los campos son obligatorios.';
        } elseif (strlen($codigo) > 10) {
            $error = 'El codigo no puede tener más de 10 caracteres';
        } elseif (Curso::where('codigo', $codigo)->first()) {
            $error = "Ya existe un curso con el codigo {$codigo}";
        } elseif (!ctype_digit($horas) || $horas < 1) {
            $error = 'Las horas deben ser un numero entero positivo';
        } else {
            Curso::create([
                'codigo' => $codigo,
                'nombre' => $nombre,
                'horas' => $horas,
                'profesor_id' => $usuario->id,
            ]);

            return redirect()->route('panel')->with('exito', "Curso {$codigo} creado.");
        }

        return redirect()->route('panel')->withInput()->with('error', $error);
    }
}
