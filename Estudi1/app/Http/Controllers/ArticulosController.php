<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Articulo;

class ArticulosController extends Controller
{
    public function create() {
        return view('articulos.create');
    }

    public function store(Request $request) {
        $datosValidos = $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
        ]);

        return redirect()->route('articulos.index')
            ->with('success', '¡Artículo creado con éxito!');
    }

    public function index() {
        return view('articulos.index');
    }

    public function edit(Articulo $articulo) {
        return view('articulos.edit', ['articulo' => $articulo]);
    }

    public function update(Request $request, Articulo $articulo) {
        $datosValidados = $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
        ]);

        $articulo->update($datosValidados);

        return redirect()->rotue('articulos.index')
            ->with('success', '¡Artículo actualizado con éxito!');
    }
}
