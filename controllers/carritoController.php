<?php

include_once(__DIR__ . "/../models/carrito.php");
include_once(__DIR__ . "/../models/productoDAO.php");
include_once(__DIR__ . "/../models/pedidoDAO.php");

class carritoController {

    public function index() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . url . "index.php?controller=usuario&action=login");
            exit;
        }

        $lineas = Carrito::lineas();
        $total = Carrito::total($lineas);
        $titulo = "Carrito";
        $view = "views/carrito/carrito.php";
        include_once "views/main.php";
    }

    public function agregar() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . url . "index.php?controller=usuario&action=login");
            exit;
        }

        $id = $this->post('producto_id');
        $cantidad = $this->post('cantidad');
        if ($cantidad === '') {
            $cantidad = '1';
        }

        $volver = $this->post('volver');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ctype_digit($id) && ctype_digit($cantidad) && (int)$cantidad >= 1 && (int)$cantidad <= Carrito::MAX_UNIDADES) {
            $producto = ProductoDAO::getById((int) $id);
            if ($producto !== null) {
                $extras = (isset($_POST['extras']) && is_array($_POST['extras'])) ? $_POST['extras'] : [];
                Carrito::agregar($producto->getId(), (int) $cantidad, $extras);
                $_SESSION['aviso'] = "Añadido al carrito: " . (int) $cantidad . " × " . $producto->getNombre();
            }
        }

        if (preg_match('/^[a-z0-9-]+$/', $volver)) {
            header("Location: " . url . "index.php?controller=producto&action=categoria&slug=" . $volver);
        } elseif (!empty($_SERVER['HTTP_REFERER'])) {
            header("Location: " . $_SERVER['HTTP_REFERER']);
        } else {
            header("Location: " . url . "index.php?controller=producto&action=index");
        }
        exit;
    }

    public function quitar() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . url . "index.php?controller=usuario&action=login");
            exit;
        }

        $clave = $this->post('clave');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $clave !== '') {
            Carrito::quitar($clave);
        }
        header("Location: " . url . "index.php?controller=carrito&action=index");
        exit;
    }

    public function vaciar() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . url . "index.php?controller=usuario&action=login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Carrito::vaciar();
        }
        header("Location: " . url . "index.php?controller=carrito&action=index");
        exit;
    }

    public function pagar() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . url . "index.php?controller=usuario&action=login");
            exit;
        }

        $lineas = Carrito::lineas();
        if (empty($lineas)) {
            header("Location: " . url . "index.php?controller=carrito&action=index");
            exit;
        }

        $total = Carrito::total($lineas);
        $usuarioId = (int) $_SESSION['usuario']['id'];

        $pedidoId = PedidoDAO::crearPedido($usuarioId, $lineas, $total, 'tarjeta');

        if ($pedidoId !== null) {
            Carrito::vaciar();
            $_SESSION['exito_pedido'] = "¡Pedido #" . $pedidoId . " confirmado y pagado correctamente!";
            header("Location: " . url . "index.php?controller=pedido&action=misPedidos");
            exit;
        } else {
            $_SESSION['aviso'] = "Hubo un error al procesar tu pedido. Inténtalo de nuevo.";
            header("Location: " . url . "index.php?controller=carrito&action=index");
            exit;
        }
    }

    private function post($campo) {
        return isset($_POST[$campo]) && is_string($_POST[$campo]) ? trim($_POST[$campo]) : '';
    }
}
?>