<?php

namespace App\Models;

use PDO;

class Producto
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT P.*, C.Nombre AS NombreCategoria
                FROM Productos P
                INNER JOIN Categorias C
                ON P.CategoriaID = C.CategoriaID
                ORDER BY P.ProductoID DESC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT P.*, C.Nombre AS NombreCategoria
                FROM Productos P
                INNER JOIN Categorias C
                ON P.CategoriaID = C.CategoriaID
                WHERE P.ProductoID = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear(array $datos): int
    {
        $sql = "INSERT INTO Productos
                (CategoriaID, Nombre, Descripcion, Precio, Estado)
                OUTPUT INSERTED.ProductoID
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $datos['CategoriaID'],
            $datos['Nombre'],
            $datos['Descripcion'],
            $datos['Precio'],
            $datos['Estado']
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $sql = "UPDATE Productos
                SET CategoriaID = ?,
                    Nombre = ?,
                    Descripcion = ?,
                    Precio = ?,
                    Estado = ?
                WHERE ProductoID = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $datos['CategoriaID'],
            $datos['Nombre'],
            $datos['Descripcion'],
            $datos['Precio'],
            $datos['Estado'],
            $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM Productos WHERE ProductoID = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }
}
