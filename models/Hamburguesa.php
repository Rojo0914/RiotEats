<?php

require_once __DIR__ . '/producto.php';

class Hamburguesa extends Producto {
    public function getEtiquetaCategoria(): string {
        return "Hamburguesas";
    }
}