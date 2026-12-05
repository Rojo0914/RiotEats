<?php

include_once(__DIR__ . "/../models/productoDAO.php");
include_once(__DIR__ . "/../models/categoriaDAO.php");
include_once(__DIR__ . "/../models/pedidoDAO.php");

class adminController {
    public function index() {
        $this->verificarAdminHtml();
        $view = "views/admin/admin.php";
        include_once("views/main.php");
    }
    
    private function verificarAdminHtml() {
        if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['rol'] ?? '') !== 'admin') {
            header("Location: " . url . "index.php?controller=home&action=index");
            exit;
        }
    }

    private function verificarAdminJson() {
        header('Content-Type: application/json; charset=utf-8');
        if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['rol'] ?? '') !== 'admin') {
            http_response_code(403);
            echo json_encode(['ok' => false, 'error' => 'Acceso denegado']);
            exit;
        }
    }

    // GET: Carga inicial de productos, categorías, usuarios y pedidos
    public function listarDatos() {
        $this->verificarAdminJson();

        echo json_encode([
            'ok' => true,
            'productos' => ProductoDAO::getAllJson(),
            'categorias' => CategoriaDAO::getAllArray(),
            'usuarios' => PedidoDAO::getUsuariosConPedidos(),
            'pedidos' => PedidoDAO::getPedidos(null)
        ]);
        exit;
    }

    // POST: Crear o actualizar producto según venga 'id'
    public function guardarProducto() {
        $this->verificarAdminJson();

        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            $data = $_POST;
        }

        $id = isset($data['id']) && $data['id'] !== '' ? (int) $data['id'] : 0;
        $categoriaId = (int) ($data['categoria_id'] ?? 0);
        $nombre = trim((string) ($data['nombre'] ?? ''));
        $descripcion = trim((string) ($data['descripcion'] ?? ''));
        $precio = (float) ($data['precio'] ?? 0);
        $imagen = trim((string) ($data['imagen'] ?? ''));

        if ($categoriaId <= 0 || $nombre === '' || $precio <= 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Categoría, nombre y precio (> 0) son obligatorios.']);
            exit;
        }

        if ($id > 0) {
            $ok = ProductoDAO::actualizar($id, $categoriaId, $nombre, $descripcion, $precio, $imagen);
            $mensaje = $ok ? 'Producto actualizado correctamente.' : 'No se pudo actualizar el producto.';
        } else {
            $nuevoId = ProductoDAO::crear($categoriaId, $nombre, $descripcion, $precio, $imagen);
            $ok = $nuevoId !== null;
            $mensaje = $ok ? 'Producto creado correctamente.' : 'No se pudo crear el producto.';
        }

        echo json_encode([
            'ok' => $ok,
            'mensaje' => $mensaje,
            'productos' => ProductoDAO::getAllJson()
        ]);
        exit;
    }

    // POST: Eliminar (o desactivar) producto
    public function eliminarProducto() {
        $this->verificarAdminJson();

        $data = json_decode(file_get_contents('php://input'), true);
        $id = (int) ($data['id'] ?? $_POST['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'ID de producto inválido.']);
            exit;
        }

        $ok = ProductoDAO::eliminar($id);
        echo json_encode([
            'ok' => $ok,
            'mensaje' => $ok ? 'Producto eliminado correctamente.' : 'No se pudo eliminar el producto.',
            'productos' => ProductoDAO::getAllJson()
        ]);
        exit;
    }

    // GET: Filtrar pedidos por usuario_id (0 = todos)
    public function filtrarPedidos() {
        $this->verificarAdminJson();

        $usuarioId = isset($_GET['usuario_id']) ? (int) $_GET['usuario_id'] : 0;
        $pedidos = PedidoDAO::getPedidos($usuarioId > 0 ? $usuarioId : null);

        echo json_encode([
            'ok' => true,
            'pedidos' => $pedidos
        ]);
        exit;
    }

    // POST: Actualizar estado de un pedido
    public function cambiarEstadoPedido() {
        $this->verificarAdminJson();

        $data = json_decode(file_get_contents('php://input'), true);
        $pedidoId = (int) ($data['pedido_id'] ?? 0);
        $estado = trim((string) ($data['estado'] ?? ''));

        if ($pedidoId <= 0 || $estado === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Datos inválidos.']);
            exit;
        }

        $ok = PedidoDAO::actualizarEstado($pedidoId, $estado);
        echo json_encode([
            'ok' => $ok,
            'mensaje' => $ok ? 'Estado actualizado.' : 'No se pudo actualizar el estado.'
        ]);
        exit;
    }
}
?>