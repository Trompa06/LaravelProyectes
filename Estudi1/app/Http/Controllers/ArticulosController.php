<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
}
