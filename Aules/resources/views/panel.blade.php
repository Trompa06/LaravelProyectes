<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
</head>
<body>
    <p>
        Conectado como: <strong>{{ $usuario->name }}</strong> ({{ $usuario->email }}) Rol: {{ ucfirst($usuario->rol) }} Último acceso:
        @if (session('ultimo_acceso'))
            {{ date('d/m/Y H:i', strtotime(session('ultimo_acceso'))) }}
        @else
            primer acceso
        @endif
    </p>

    <form action="{{ route('logout') }}" method="post">
        @csrf
        <button type="submit">Cerrar sesion</button>
    </form>

    @if (session('exito'))
        <p><strong>{{ session('exito') }}</strong></p>
    @endif

    @if (session('error'))
        <p><strong>{{ session('error') }}</strong></p>
    @endif

    {{-- Alumno --}} 
    @if ($usuario->rol === 'alumno')
        <table border="1">
            <tr>
                <th>Codigo</th>
                <th>Asignatura</th>
                <th>Docente Titular</th>
                <th>Horas</th>
                <th>Visibilidad</th>
            </tr>
            @forelse ($cursos as $curso)
                <tr>
                    <td>{{ $curso->codigo }}</td>
                    <td>{{ $curso->nombre }}</td>
                    <td>{{ $curso->profesor->name }}</td>
                    <td>{{ $curso->horas }} h</td>
                    <td>
                        <form action="{{ route('cursos.ocultar', $curso) }}" method="post">
                            @csrf
                            <button type="submit">Ocultar cursos</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No tienes cursos visibles</td>
                </tr>
            @endforelse
        </table>

        <p>Cursos visibles: {{ count($cursos) }} Carga lectiva activa: {{ $horas }} horas</p>

        @if ($ocultos > 0)
            <form action="{{ route('cursos.restaurar') }}" method="post">
                @csrf
                <button type="submit">Restaurar cursos ocultos ({{ $ocultos }})</button>
            </form>
        @endif
        
        {{-- Profesor --}}        
    @else
        <h2>Mis cursos</h2>
        <table border="1">
            <tr>
                <th>Codigo</th>
                <th>Asignatura</th>
                <th>Horas</th>
                <th>Alumnos</th>
            </tr>
            @forelse ($cursos as $curso)
                <tr>
                    <td><strong>{{ $curso->codigo }}</strong></td>
                    <td>{{ $curso->nombre }}</td>
                    <td>{{ $curso->horas }} h</td>
                    <td>{{ count($curso->alumnos) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Todavia no impartes ningun curso.</td>
                </tr>
            @endforelse
        </table>

        {{-- Matriculas --}}
        @foreach ($cursos as $curso)
            <h3>{{ $curso->codigo }} Alumnos matriculados</h3>

            <table border="1">
                @forelse ($curso->alumnos as $alumno)
                    <tr>
                        <td>{{ $alumno->name }}</td>
                        <td>{{ $alumno->email }}</td>
                        <td>
                            <form action="{{ route('docente.matriculas.destroy', [$curso, $alumno]) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Desmatricular</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td>No hay alumnos matriculados.</td>
                    </tr>
                @endforelse
            </table>

            @if (count($disponibles[$curso->id]) > 0)
                <form action="{{ route('docente.matriculas.store', $curso) }}" method="post">
                    @csrf
                    <select name="alumno_id">
                        @foreach ($disponibles[$curso->id] as $alumno)
                            <option value="{{ $alumno->id }}">{{ $alumno->name }} ({{ $alumno->email }})</option>
                        @endforeach
                    </select>
                    
                    <button type="submit">Matricular</button>
                </form>
            @endif
        @endforeach

        {{-- Crear asignatura --}}
        <h3>Nueva asignatura</h3>

        <form action="{{ route('docente.cursos.store') }}" method="post">
            @csrf

            <label for="codigo">Codigo:</label><br>
            <input type="text" name="codigo" id="codigo" value="{{ old('codigo') }}">
            @error('codigo')
                <p>{{ $message }}</p>
            @enderror<br><br>            

            <label for="nombre">Nombre de la asignatura:</label><br>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}">
            @error('nombre')
                <p>{{ $message }}</p>
            @enderror<br><br>            

            <label for="horas">Horas:</label><br>
            <input type="number" name="horas" id="horas" value="{{ old('horas') }}">
            @error('horas')
                <p>{{ $message }}</p>
            @enderror<br><br>            

            <button type="submit">Crear asignatura</button>
        </form>
    @endif
</body>
</html>