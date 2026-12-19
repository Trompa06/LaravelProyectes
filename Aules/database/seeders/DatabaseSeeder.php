<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Matricula;
use App\Models\Curso;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $llopis = User::create(['name' => 'B. Llopis', 'email' => 'b.llopis@ies.es', 'password' => 'profe123', 'rol' => 'profesor']);
        $valero = User::create(['name' => 'C. Valero', 'email' => 'c.valero@ies.es', 'password' => 'profe123', 'rol' => 'profesor']);
        $rivera = User::create(['name' => 'A. Rivera', 'email' => 'a.rivera@ies.es', 'password' => 'profe123', 'rol' => 'profesor']);

        $dwes = Curso::create(['codigo' => 'DWES', 'nombre' => 'Desarrollo Web en Entorno Servidor', 'horas' => 180, 'profesor_id' => $llopis->id]);
        $dwec = Curso::create(['codigo' => 'DWEC', 'nombre' => 'Desarrollo Web en Entorno Cliente', 'horas' => 140, 'profesor_id' => $llopis->id]);
        $daw  = Curso::create(['codigo' => 'DAW',  'nombre' => 'Despliegue de Aplicaciones Web', 'horas' => 80, 'profesor_id' => $valero->id]);
        $fol  = Curso::create(['codigo' => 'FOL',  'nombre' => 'Formación y Orientación Laboral', 'horas' => 65, 'profesor_id' => $valero->id]);
        $diw  = Curso::create(['codigo' => 'DIW',  'nombre' => 'Diseño de Interfaces Web', 'horas' => 120, 'profesor_id' => $rivera->id]);
        $eie  = Curso::create(['codigo' => 'EIE',  'nombre' => 'Empresa e Iniciativa Emprendedora', 'horas' => 60, 'profesor_id' => $rivera->id]);

        // Alumno activo: 4 cursos, FOL oculto
        $marc = User::create(['name' => 'Marc Vidal', 'email' => 'm.vidal@ies.es', 'password' => 'alumno123', 'rol' => 'alumno']);
        Matricula::create(['user_id' => $marc->id, 'curso_id' => $dwes->id]);
        Matricula::create(['user_id' => $marc->id, 'curso_id' => $daw->id]);
        Matricula::create(['user_id' => $marc->id, 'curso_id' => $diw->id]);
        Matricula::create(['user_id' => $marc->id, 'curso_id' => $fol->id, 'oculto' => true]);

        // Alumno nuevo: tiene que cambiar la clave
        $laura = User::create(['name' => 'Laura Pérez', 'email' => 'l.perez@ies.es', 'password' => 'alumno123', 'rol' => 'alumno', 'must_change_password' => true]);
        Matricula::create(['user_id' => $laura->id, 'curso_id' => $dwes->id]);
        Matricula::create(['user_id' => $laura->id, 'curso_id' => $daw->id]);
    }
}
