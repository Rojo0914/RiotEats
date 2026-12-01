<?php
include_once(__DIR__ . "/../models/pedidoDAO.php");

class pedidoController {

    public function index() {
        $this->misPedidos();
    }

    public function misPedidos() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . url . "index.php?controller=usuario&action=login");
            exit;
        }

        $usuarioId = (int) $_SESSION['usuario']['id'];
        $pedidos = PedidoDAO::getByUsuario($usuarioId);

        $exito = "";
        if (isset($_SESSION['exito_pedido'])) {
            $exito = $_SESSION['exito_pedido'];
            unset($_SESSION['exito_pedido']);
        }

        $view = "views/pedido/mis-pedidos.php";
        include_once "views/main.php";
    }
}
?>