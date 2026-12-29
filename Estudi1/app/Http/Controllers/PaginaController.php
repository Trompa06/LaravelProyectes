<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function mostrarContacto() {
        return view('paginas.contacto');
    }

    public function comentario() {
        $comentario = "<script>alert('xss')</script>";

        return view('comentario', compact('comentario'));
    }
}
