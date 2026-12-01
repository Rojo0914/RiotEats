<?php
include_once(__DIR__ . "/../config/dataBase.php");

class PedidoDAO {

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

    // Obtener todos los pedidos de un usuario concreto con sus líneas y extras
    public static function getByUsuario(int $usuarioId): array {
        $con = DataBase::connect();

        $stmt = $con->prepare(
            "SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha_pedido DESC, id DESC"
        );
        $stmt->bind_param("i", $usuarioId);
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