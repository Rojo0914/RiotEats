<?php
include_once("models/CategoriaDAO.php");
include_once("models/Categoria.php");
include_once("models/Usuario.php");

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

    public function crearCategoria() {
        $view = "views/categorias/crear-categorias.php";
        include_once 'views/main.php';
    }

    public function mostrarCategorias() {
        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=categoria');
            exit;
        }

        $producto = CategoriaDAO::getById((int) $_GET['id']);
        if ($producto === null) {
            header('Location:?controller=categoria');
            exit;
        }

        // Bloqueo por URL si intenta entrar directo a Bebidas con Alcohol siendo menor
        $slug = is_object($producto) ? $producto->getSlug() : ($producto['slug'] ?? '');
        if ($slug === 'bebidas-con-alcohol' && !$this->esUsuarioMayorDeEdad()) {
            header('Location:?controller=categoria');
            exit;
        }

        $view = "views/categorias/vista.php";
        include_once 'views/main.php';
    }
}
?>