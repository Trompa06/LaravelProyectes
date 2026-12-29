<?php

namespace App\Models;

class Usuario {
    public $pedidos = 3;
    public $nuevo = false;
    public $suscrito = false;

    public function tienePedidos() {
        return $this->pedidos > 0;
    }

    public function esNuevo() {
        return $this->nuevo;
    }

    public function estaSuscrito() {
        return $this->suscrito;
    }
}