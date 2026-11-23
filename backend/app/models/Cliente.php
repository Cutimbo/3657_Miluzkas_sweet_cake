<?php

namespace App\Models;

use PDO;

class Cliente
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT * FROM Clientes ORDER BY ClienteID DESC";
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT * FROM Clientes WHERE ClienteID = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function correoExiste(string $correo, int $excluirId = 0): bool
    {
        $sql = "SELECT COUNT(*) FROM Clientes
                WHERE Correo = ? AND ClienteID <> ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$correo, $excluirId]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function crear(array $datos): int
    {
        if ($this->correoExiste($datos['Correo'])) {
            throw new \RuntimeException("El correo electrónico ya está registrado");
        }

        $sql = "INSERT INTO Clientes
                (Nombre, Apellido, Telefono, Correo, Direccion)
                OUTPUT INSERTED.ClienteID
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $datos['Nombre'],
            $datos['Apellido'],
            $datos['Telefono'],
            $datos['Correo'],
            $datos['Direccion']
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $sql = "UPDATE Clientes
                SET Nombre = ?,
                    Apellido = ?,
                    Telefono = ?,
                    Correo = ?,
                    Direccion = ?
                WHERE ClienteID = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $datos['Nombre'],
            $datos['Apellido'],
            $datos['Telefono'],
            $datos['Correo'],
            $datos['Direccion'],
            $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM Clientes WHERE ClienteID = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }
}
