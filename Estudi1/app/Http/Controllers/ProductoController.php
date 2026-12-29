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
}
