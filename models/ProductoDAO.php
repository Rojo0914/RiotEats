<?php
include_once(__DIR__ . "/../config/dataBase.php");
include_once(__DIR__ . "/hamburguesa.php");
include_once(__DIR__ . "/complemento.php");
include_once(__DIR__ . "/postre.php");
include_once(__DIR__ . "/bebida.php");
include_once(__DIR__ . "/pack.php");

class ProductoDAO {
    private const CLASES = [
        'packs' => 'Pack',
        'complementos' => 'Complemento',
        'hamburguesas' => 'Hamburguesa',
        'postres' => 'Postre',
        'bebidas' => 'Bebida',
        'bebidas-con-alcohol' => 'Bebida',
    ];

    private const CLASE_POR_DEFECTO = 'Complemento';

    private static function clase($slugCategoria) {
        return self::CLASES[$slugCategoria] ?? self::CLASE_POR_DEFECTO;
    }

    public static function getByCategoria($categoriaId) {
        $con = DataBase::connect();
        $stmt = $con->prepare(
            "SELECT p.*, c.slug AS categoria_slug 
             FROM productos p
             JOIN categorias c ON c.id = p.categoria_id
             WHERE c.id = ? AND c.activa = 1 AND p.activo = 1
             ORDER BY p.id"
        );
        $stmt->bind_param("i", $categoriaId);
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($fila = $result->fetch_assoc()) {
            $clase = self::clase($fila['categoria_slug']);
            break;
        }

        if ($result->num_rows > 0) {
            $result->data_seek(0);
            while ($producto = $result->fetch_object($clase)) {
                $productos[] = $producto;
            }
        }

        $stmt->close();
        $con->close();
        return $productos;
    }

    public static function getById($id) {
        $con = DataBase::connect();
        $stmt = $con->prepare(
            "SELECT c.slug FROM productos p
             JOIN categorias c ON c.id = p.categoria_id
             WHERE p.id = ? AND p.activo = 1"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$fila) {
            $con->close();
            return null;
        }

        $stmt = $con->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $producto = $stmt->get_result()->fetch_object(self::clase($fila['slug']));

        $stmt->close();
        $con->close();
        return $producto ?: null;
    }

    public static function getExtrasActivos($productoId) {
        $con = DataBase::connect();
        $stmt = $con->prepare(
            "SELECT i.* 
             FROM ingredientes i
             JOIN producto_ingrediente pi ON pi.ingrediente_id = i.id
             WHERE pi.producto_id = ? AND i.activo = 1 AND i.precio_extra > 0 
             ORDER BY i.id ASC"
        );
        $stmt->bind_param("i", $productoId);
        $stmt->execute();
        $result = $stmt->get_result();

        $extras = [];
        while ($extra = $result->fetch_object()) {
            $extras[] = $extra;
        }

        $stmt->close();
        $con->close();
        return $extras;
    }

    public static function getByCategoriaSlug($slug, $orden = 'ASC', $limite = null) {
        $con = DataBase::connect();
        $dir = (strtoupper($orden) === "DESC") ? "DESC" : "ASC";

        $sql = (
            "SELECT p.* FROM productos p 
             JOIN categorias c ON c.id = p.categoria_id 
             WHERE c.slug = ? AND c.activa = 1 
             AND p.activo = 1 ORDER BY p.id $dir"
        );

        if ($limite !== null) {
            $sql .= " LIMIT " . (int) $limite;
        }

        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        $result = $stmt->get_result();

        $clase = self::clase($slug);
        $productos = [];

        while ($producto = $result->fetch_object($clase)) {
            $productos[] = $producto;
        }

        $stmt->close();
        $con->close();
        return $productos;
    }

    // CRUD ADMIN: Listar todos los productos con nombre de categoría
    public static function getAllJson() {
        $con = DataBase::connect();
        $stmt = $con->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug 
             FROM productos p
             JOIN categorias c ON c.id = p.categoria_id
             WHERE p.activo = 1
             ORDER BY p.id DESC"
        );
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        if ($result) {
            while ($fila = $result->fetch_assoc()) {
                $productos[] = $fila;
            }
        }

        $stmt->close();
        $con->close();
        return $productos;
    }

    // CRUD ADMIN: Crear nuevo producto
    public static function crear(int $categoriaId, string $nombre, string $descripcion, float $precio, string $imagen = ''): ?int {
        $con = DataBase::connect();
        $slug = self::generarSlugUnico($con, $nombre);
        $sku = 'RE-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $slug), 0, 10)) . '-' . random_int(100, 999);
        $activo = 1;
        $imagenVal = $imagen !== '' ? $imagen : 'img/Logo/Logo-blanco.svg';

        $stmt = $con->prepare(
            "INSERT INTO productos (categoria_id, sku, nombre, slug, descripcion, precio, imagen, activo)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("issssdsi", $categoriaId, $sku, $nombre, $slug, $descripcion, $precio, $imagenVal, $activo);
        $ok = $stmt->execute();
        $nuevoId = $ok ? (int) $con->insert_id : null;

        $stmt->close();
        $con->close();
        return $nuevoId;
    }

    // CRUD ADMIN: Actualizar producto existente
    public static function actualizar(int $id, int $categoriaId, string $nombre, string $descripcion, float $precio, string $imagen): bool {
        $con = DataBase::connect();

        if ($imagen !== '') {
            $stmt = $con->prepare(
                "UPDATE productos 
                 SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ?
                 WHERE id = ?"
            );
            $stmt->bind_param("issdsi", $categoriaId, $nombre, $descripcion, $precio, $imagen, $id);
        } else {
            $stmt = $con->prepare(
                "UPDATE productos 
                 SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?
                 WHERE id = ?"
            );
            $stmt->bind_param("issdi", $categoriaId, $nombre, $descripcion, $precio, $id);
        }

        $ok = $stmt->execute();
        $stmt->close();
        $con->close();
        return $ok;
    }

    public static function eliminar($id) {
        $con = DataBase::connect();

        $stmtIng = $con->prepare("DELETE FROM producto_ingrediente WHERE producto_id = ?");
        if ($stmtIng) {
            $stmtIng->bind_param("i", $id);
            $stmtIng->execute();
            $stmtIng->close();
        }

        $stmt = $con->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ejecutado = $stmt->execute();
        $filasBorradas = $stmt->affected_rows;
        $stmt->close();

        if ($ejecutado && $filasBorradas > 0) {
            $con->close();
            return true;
        }

        $stmtSoft = $con->prepare("UPDATE productos SET activo = 0 WHERE id = ?");
        $stmtSoft->bind_param("i", $id);
        $stmtSoft->execute();
        $filasActualizadas = $stmtSoft->affected_rows;
        $stmtSoft->close();
        $con->close();

        return $filasActualizadas > 0;
    }

    private static function generarSlugUnico($con, string $nombre): string {
        $base = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $nombre) ?: $nombre), '-'));
        if ($base === '') {
            $base = 'producto';
        }
        $slug = $base;
        $contador = 2;

        $stmt = $con->prepare("SELECT id FROM productos WHERE slug = ? LIMIT 1");
        while (true) {
            $stmt->bind_param("s", $slug);
            $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) {
                break;
            }
            $slug = $base . '-' . $contador++;
        }
        $stmt->close();
        return $slug;
    }
}
?>