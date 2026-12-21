<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Matricula;
use App\Models\User;

class PanelController extends Controller
{
    public function index()
    {
        $usuario = $this->usuarioActual();

        if (!$usuario) {
            return redirect()->route('login');
        }

        if ($usuario->must_change_password) {
            return redirect()->route('contrasena.edit');
        }

        if ($usuario->rol === 'profesor') {
            $cursos = Curso::with('alumnos')->where('profesor_id', $usuario->id)->get();
            $alumnos = User::where('rol', 'alumno')->orderBy('name')->get();

            $disponibles = [];
            foreach ($cursos as $curso) {
                $ids = [];
                foreach ($curso->alumnos as $alumno) {
                    $ids[] = $alumno->id;
                }

                $disponibles[$curso->id] = [];
                foreach ($alumnos as $alumno) {
                    if (!in_array($alumno->id, $ids)) {
                        $disponibles[$curso->id][] = $alumno;
                    }
                }
            }

            return view('panel', [
                'usuario' => $usuario,
                'cursos' => $cursos,
                'disponibles' => $disponibles,
            ]);
        }

        $cursos = $usuario->cursos()
            ->where('curso_user.oculto', false)
            ->with('profesor')
            ->get();

        $horas = 0;
        foreach ($cursos as $curso) {
            $horas += $curso->horas;
        }

        $ocultos = count(Matricula::where('user_id', $usuario->id)->where('oculto', true)->get());

        return view('panel', [
            'usuario' => $usuario,
            'cursos' => $cursos,
            'horas' => $horas,
            'ocultos' => $ocultos,
        ]);
    }

    public function ocultar(Curso $curso) {
        $usuario = $this->usuarioActual();

        if (!$usuario) {
            return redirect()->route('login');
        }

        $matricula = Matricula::where('user_id', $usuario->id)->where('curso_id', $curso->id)->first();

        if (!$matricula) {
            return response('No estas matriculado en este curso', 403);
        }

        $matricula->oculto = true;
        $matricula->save();

        return redirect()->route('panel')->with('exito', "Has ocultado {$curso->codigo}");
    }

    public function restaurar() {
        $usuario = $this->usuarioActual();

        if (!$usuario) {
            return redirect()->route('login');
        }

        $ocultas = Matricula::where('user_id', $usuario->id)->where('oculto', true)->get();

        foreach ($ocultas as $matricula) {
            $matricula->oculto = false;
            $matricula->save();
        }

        return redirect()->route('panel')->with('exito', 'Curso restaurados');
    }
}