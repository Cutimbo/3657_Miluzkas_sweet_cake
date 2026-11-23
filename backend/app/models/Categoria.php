<?php

namespace App\Models;

use PDO;

class Categoria
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function obtenerTodas(): array
    {
        $sql = "SELECT * FROM Categorias ORDER BY CategoriaID DESC";
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT * FROM Categorias WHERE CategoriaID = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function nombreExiste(string $nombre, int $excluirId = 0): bool
    {
        $sql = "SELECT COUNT(*) FROM Categorias
                WHERE Nombre = ? AND CategoriaID <> ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$nombre, $excluirId]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function crear(array $datos): int
    {
        if ($this->nombreExiste($datos['Nombre'])) {
            throw new \RuntimeException("El nombre de la categoría ya está registrado");
        }

        $sql = "INSERT INTO Categorias (Nombre, Descripcion, Estado)
                OUTPUT INSERTED.CategoriaID
                VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $datos['Nombre'],
            $datos['Descripcion'],
            $datos['Estado']
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function actualizar(int $id, array $datos): bool
    {
        if ($this->nombreExiste($datos['Nombre'], $id)) {
            throw new \RuntimeException("El nombre de la categoría ya está registrado");
        }

        $sql = "UPDATE Categorias
                SET Nombre = ?,
                    Descripcion = ?,
                    Estado = ?
                WHERE CategoriaID = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $datos['Nombre'],
            $datos['Descripcion'],
            $datos['Estado'],
            $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM Categorias WHERE CategoriaID = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }
}
