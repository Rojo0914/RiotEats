<?php
include_once("models/categoriaDAO.php");
include_once("models/categoria.php");
include_once("models/usuario.php");

class categoriaController {

    private function esUsuarioMayorDeEdad(): bool {
        if (!isset($_SESSION['usuario'])) {
            return false;
        }
        if ($_SESSION['usuario'] instanceof Usuario) {
            return $_SESSION['usuario']->esMayorDeEdad();
        }
        if (is_array($_SESSION['usuario']) && !empty($_SESSION['usuario']['fecha_nacimiento'])) {
            $nac = new DateTime($_SESSION['usuario']['fecha_nacimiento']);
            return $nac->diff(new DateTime('today'))->y >= 18;
        }
        return false;
    }

    public function index() {
        $categorias = CategoriaDAO::getAll();

        if (!$this->esUsuarioMayorDeEdad()) {
            $categorias = array_filter($categorias, function ($cat) {
                $slug = is_object($cat) ? $cat->getSlug() : ($cat['slug'] ?? '');
                return $slug !== 'bebidas-con-alcohol';
            });
        }

        $imagenPorDefecto = 'img/Carta/Tabla-Pizarra.png';

        $view = "views/carta/carta.php";
        include_once 'views/main.php';
    }
}
?>