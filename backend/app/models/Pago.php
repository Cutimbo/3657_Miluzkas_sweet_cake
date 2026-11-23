<?php

namespace App\Models;

use PDO;

require_once __DIR__ . '/../config/Database.php';

class Pago
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function listar(): array
    {
        $sql = "SELECT 
                    PagoID,
                    PedidoID,
                    FechaPago,
                    Monto,
                    MetodoPago,
                    Estado
                FROM Pagos
                ORDER BY PagoID";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT 
                    PagoID,
                    PedidoID,
                    FechaPago,
                    Monto,
                    MetodoPago,
                    Estado
                FROM Pagos
                WHERE PagoID = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear(array $datos): bool
    {
        $sql = "INSERT INTO Pagos
                    (PedidoID, Monto, MetodoPago, Estado)
                VALUES
                    (:PedidoID, :Monto, :MetodoPago, :Estado)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':PedidoID' => $datos['PedidoID'],
            ':Monto' => $datos['Monto'],
            ':MetodoPago' => $datos['MetodoPago'],
            ':Estado' => $datos['Estado']
        ]);
    }

    public function actualizar(int $id, array $datos): bool
    {
        $sql = "UPDATE Pagos
                SET PedidoID = :PedidoID,
                    Monto = :Monto,
                    MetodoPago = :MetodoPago,
                    Estado = :Estado
                WHERE PagoID = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':PedidoID' => $datos['PedidoID'],
            ':Monto' => $datos['Monto'],
            ':MetodoPago' => $datos['MetodoPago'],
            ':Estado' => $datos['Estado'],
            ':id' => $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM Pagos WHERE PagoID = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
