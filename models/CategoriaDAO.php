<?php
include_once(__DIR__ . "/../config/dataBase.php");
include_once(__DIR__ . "/categoria.php");

class CategoriaDAO {

    public static function getAll(): array {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM categorias WHERE activa = 1 ORDER BY id ASC");
        $stmt->execute();
        $result = $stmt->get_result();

        $categorias = [];
        while ($categoria = $result->fetch_object("Categoria")) {
            $categorias[] = $categoria;
        }

        $stmt->close();
        $con->close();
        return $categorias;
    }

    public static function getById(int $id): ?Categoria {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM categorias WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $categoria = $stmt->get_result()->fetch_object("Categoria");

        $stmt->close();
        $con->close();
        return $categoria ?: null;
    }

    public static function getAllArray(): array {
        $con = DataBase::connect();
        $res = $con->query("SELECT id, nombre, slug FROM categorias WHERE activa = 1 ORDER BY id ASC");
        $lista = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        $con->close();
        return $lista;
    }
}