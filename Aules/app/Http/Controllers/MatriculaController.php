<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Matricula;
use App\Models\User;
use Illuminate\Http\Request;

class MatriculaController extends Controller
{
    public function store(Request $request, Curso $curso) {
        $usuario = $this->usuarioActual();

        if (!$usuario) {
            return redirect()->route('login');
        }

        if ($usuario->rol !== 'profesor' || $curso->profesor_id != $usuario->id) {
            return response('Este curso no es tuyo', 403);
        }

        $alumno = User::find($request->input('alumno_id'));

        if (!$alumno || $alumno->rol !== 'alumno') {
            $error = 'Solo se pueden matricular alumnos';
        } else if (Matricula::where('user_id', $alumno->id)->where('curso_id', $curso->id)->first()) {
            $error = "{$alumno->name} ya esta matriculado en {$curso->codigo}";
        } else {
            Matricula::create(['user_id' => $alumno->id, 'curso_id' => $curso->id]);

            return redirect()->route('panel')->with('exito', "{$alumno->name} matriculado en {$curso->codigo}");
        }

        return redirect()->route('panel')->with('error', $error);
    }

    public function destroy(Curso $curso, User $alumno) {
        $usuario = $this->usuarioActual();

        if (!$usuario) {
            return redirect()->route('login');
        }

        if ($usuario->rol !== 'profesor' || $curso->profesor_id != $usuario->id) {
            return response('Este curso no es tuyo', 403);
        }

        $matricula = Matricula::where('user_id', $alumno->id)->where('curso_id', $curso->id)->first();

        if ($matricula) {
            $matricula->delete();
        }

        return redirect()->route('panel')->with('exito', "{$alumno->name} desmatriculado de {$curso->codigo}");
    }
}