<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index() {
        $productos = [
            ['nombre' => 'Teclado', 'precio' => 25],
            ['nombre' => 'Ratón', 'precio' => 15],
            ['nombre' => 'Monitor', 'precio' => 120],
        ];

        return view('productos.index', compact('productos'));
    }

    public function store(Request $request) {
        $datosValidados = $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'email' => 'required|email',
            'stock' => 'integer|min:0',
            'descripcion' => 'nullable|string',
        ]);

        return 'Producto valido';
    }
}
