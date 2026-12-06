<?php
include_once(__DIR__ . "/../config/dataBase.php");

class PedidoDAO {

    // ADMIN: Obtener todos los pedidos (opcionalmente filtrados por usuario_id) con datos del cliente
    public static function getPedidos(?int $usuarioId = null): array {
        $con = DataBase::connect();

        $sql = "SELECT p.*, u.nombre AS usuario_nombre, u.email AS usuario_email
                FROM pedidos p
                JOIN usuarios u ON u.id = p.usuario_id";

        if ($usuarioId !== null && $usuarioId > 0) {
            $sql .= " WHERE p.usuario_id = ? ORDER BY p.fecha_pedido DESC, p.id DESC";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("i", $usuarioId);
        } else {
            $sql .= " ORDER BY p.fecha_pedido DESC, p.id DESC";
            $stmt = $con->prepare($sql);
        }

        $stmt->execute();
        $resPedidos = $stmt->get_result();

        $pedidos = [];
        while ($row = $resPedidos->fetch_assoc()) {
            $row['detalles'] = self::getDetallesPedido($con, (int) $row['id']);
            $pedidos[] = $row;
        }

        $stmt->close();
        $con->close();
        return $pedidos;
    }

    // ADMIN: Listar usuarios que existen en la BD para el desplegable de filtro
    public static function getUsuariosConPedidos(): array {
        $con = DataBase::connect();
        $res = $con->query(
            "SELECT DISTINCT u.id, u.nombre, u.email
             FROM usuarios u
             ORDER BY u.nombre ASC"
        );
        $usuarios = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $usuarios[] = $row;
            }
        }
        $con->close();
        return $usuarios;
    }

    // ADMIN: Cambiar el estado de un pedido
    public static function actualizarEstado(int $pedidoId, string $nuevoEstado): bool {
        $permitidos = ['pendiente', 'confirmado', 'preparando', 'enviado', 'entregado', 'cancelado'];
        if (!in_array($nuevoEstado, $permitidos, true)) {
            return false;
        }

        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        $stmt->bind_param("si", $nuevoEstado, $pedidoId);
        $ok = $stmt->execute();
        $stmt->close();
        $con->close();
        return $ok;
    }

    // Guardar un pedido completo desde las líneas del carrito
    public static function crearPedido(int $usuarioId, array $lineas, float $total, string $metodoPago = 'tarjeta'): ?int {
        if (empty($lineas)) {
            return null;
        }

        $con = DataBase::connect();
        $con->begin_transaction();

        try {
            $subtotal = round($total, 2);
            $descuento = 0.00;
            $totalFinal = round($subtotal - $descuento, 2);
            $estado = 'confirmado';
            $estadoPago = 'pagado';
            $refPedido = 'PED-' . $usuarioId . '-' . date('YmdHis') . '-' . random_int(100, 999);

            $stmtPedido = $con->prepare(
                "INSERT INTO pedidos (usuario_id, estado, subtotal, descuento, total, metodo_pago, estado_pago, referencia_prueba)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmtPedido->bind_param(
                "isdddsss",
                $usuarioId,
                $estado,
                $subtotal,
                $descuento,
                $totalFinal,
                $metodoPago,
                $estadoPago,
                $refPedido
            );
            $stmtPedido->execute();
            $pedidoId = (int) $con->insert_id;
            $stmtPedido->close();

            $stmtDetalle = $con->prepare(
                "INSERT INTO pedido_detalle (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal, referencia_prueba)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmtIng = $con->prepare(
                "INSERT INTO pedido_detalle_ingrediente (pedido_detalle_id, ingrediente_id, nombre_ingrediente, precio_extra, accion)
                 VALUES (?, NULL, ?, ?, 'añadido')"
            );

            foreach ($lineas as $idx => $linea) {
                $producto = $linea['producto'];
                $productoId = (int) $producto->getId();
                $nombreProd = (string) $producto->getNombre();
                $precioUnit = round((float) $linea['precio_unitario'], 2);
                $cantidad = (int) $linea['cantidad'];
                $subLinea = round((float) $linea['subtotal'], 2);
                $refDetalle = $refPedido . '-' . ($idx + 1);

                $stmtDetalle->bind_param(
                    "iisdids",
                    $pedidoId,
                    $productoId,
                    $nombreProd,
                    $precioUnit,
                    $cantidad,
                    $subLinea,
                    $refDetalle
                );
                $stmtDetalle->execute();
                $detalleId = (int) $con->insert_id;

                // Guardar extras añadidos si tiene
                if (!empty($linea['extras']) && is_array($linea['extras'])) {
                    foreach ($linea['extras'] as $ext) {
                        $cantExt = (int) ($ext['cantidad'] ?? 1);
                        $nombreExt = ($cantExt > 1 ? $cantExt . 'x ' : '') . (string) $ext['nombre'];
                        $precioExt = round((float) ($ext['precio'] ?? 0) * $cantExt, 2);

                        $stmtIng->bind_param("isd", $detalleId, $nombreExt, $precioExt);
                        $stmtIng->execute();
                    }
                }
            }

            $stmtDetalle->close();
            $stmtIng->close();

            $con->commit();
            $con->close();
            return $pedidoId;

        } catch (Throwable $e) {
            $con->rollback();
            $con->close();
            return null;
        }
    }

    // Helper interno para cargar líneas e ingredientes extra de un pedido
    private static function getDetallesPedido($con, int $pedidoId): array {
        $stmtDet = $con->prepare("SELECT * FROM pedido_detalle WHERE pedido_id = ? ORDER BY id ASC");
        $stmtDet->bind_param("i", $pedidoId);
        $stmtDet->execute();
        $resDet = $stmtDet->get_result();

        $stmtIng = $con->prepare("SELECT * FROM pedido_detalle_ingrediente WHERE pedido_detalle_id = ? ORDER BY id ASC");

        $detalles = [];
        while ($det = $resDet->fetch_assoc()) {
            $detId = (int) $det['id'];
            $stmtIng->bind_param("i", $detId);
            $stmtIng->execute();
            $resIng = $stmtIng->get_result();

            $extras = [];
            while ($ing = $resIng->fetch_assoc()) {
                $extras[] = $ing;
            }
            $det['extras'] = $extras;
            $detalles[] = $det;
        }

        $stmtIng->close();
        $stmtDet->close();
        return $detalles;
    }
}
?>