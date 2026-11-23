<?php

namespace App\Models;

use PDO;
use RuntimeException;
use Throwable;

require_once __DIR__ . '/../config/Database.php';

class DetallePedido
{
    private $conn;

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function listar()
    {
        $sql = "SELECT D.DetallePedidoID,
                       D.PedidoID,
                       D.ProductoID,
                       P.Nombre AS NombreProducto,
                       D.Cantidad,
                       D.PrecioUnitario,
                       D.Subtotal
                FROM DetallePedido D
                INNER JOIN Productos P
                    ON D.ProductoID = P.ProductoID
                ORDER BY D.DetallePedidoID DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT D.DetallePedidoID,
                       D.PedidoID,
                       D.ProductoID,
                       P.Nombre AS NombreProducto,
                       D.Cantidad,
                       D.PrecioUnitario,
                       D.Subtotal
                FROM DetallePedido D
                INNER JOIN Productos P
                    ON D.ProductoID = P.ProductoID
                WHERE D.DetallePedidoID = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function actualizarTotalPedido($pedidoID)
    {
        $sql = "SELECT SUM(Subtotal)
                FROM DetallePedido
                WHERE PedidoID = :PedidoID";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':PedidoID', $pedidoID, PDO::PARAM_INT);
        $stmt->execute();

        $total = $stmt->fetchColumn();

        if ($total === false || $total === null) {
            throw new RuntimeException(
                'El pedido debe conservar al menos un detalle.'
            );
        }

        $sql = "UPDATE Pedidos
                SET Total = :Total
                WHERE PedidoID = :PedidoID";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':Total', $total);
        $stmt->bindValue(':PedidoID', $pedidoID, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function crear($datos)
    {
        try {
            $this->conn->beginTransaction();

            $sql = "INSERT INTO DetallePedido
                    (PedidoID, ProductoID, Cantidad, PrecioUnitario, Subtotal)
                    VALUES
                    (:PedidoID, :ProductoID, :Cantidad, :PrecioUnitario, :Subtotal)";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(':PedidoID', $datos['PedidoID'], PDO::PARAM_INT);
            $stmt->bindValue(':ProductoID', $datos['ProductoID'], PDO::PARAM_INT);
            $stmt->bindValue(':Cantidad', $datos['Cantidad'], PDO::PARAM_INT);
            $stmt->bindValue(':PrecioUnitario', $datos['PrecioUnitario']);
            $stmt->bindValue(':Subtotal', $datos['Subtotal']);

            $stmt->execute();

            $id = $this->conn->lastInsertId();

            $this->actualizarTotalPedido($datos['PedidoID']);

            $this->conn->commit();

            return $id;

        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            throw $e;
        }
    }

    public function actualizar($id, $datos)
    {
        try {
            $this->conn->beginTransaction();

            $detalleAnterior = $this->obtenerPorId($id);

            if (!$detalleAnterior) {
                $this->conn->rollBack();
                return false;
            }

            $pedidoAnterior = (int) $detalleAnterior['PedidoID'];
            $pedidoNuevo = (int) $datos['PedidoID'];

            $sql = "UPDATE DetallePedido
                    SET PedidoID = :PedidoID,
                        ProductoID = :ProductoID,
                        Cantidad = :Cantidad,
                        PrecioUnitario = :PrecioUnitario,
                        Subtotal = :Subtotal
                    WHERE DetallePedidoID = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(':PedidoID', $pedidoNuevo, PDO::PARAM_INT);
            $stmt->bindValue(':ProductoID', $datos['ProductoID'], PDO::PARAM_INT);
            $stmt->bindValue(':Cantidad', $datos['Cantidad'], PDO::PARAM_INT);
            $stmt->bindValue(':PrecioUnitario', $datos['PrecioUnitario']);
            $stmt->bindValue(':Subtotal', $datos['Subtotal']);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            $stmt->execute();

            $this->actualizarTotalPedido($pedidoNuevo);

            if ($pedidoAnterior !== $pedidoNuevo) {
                $this->actualizarTotalPedido($pedidoAnterior);
            }

            $this->conn->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            throw $e;
        }
    }

    public function eliminar($id)
    {
        try {
            $this->conn->beginTransaction();

            $detalle = $this->obtenerPorId($id);

            if (!$detalle) {
                $this->conn->rollBack();
                return false;
            }

            $pedidoID = (int) $detalle['PedidoID'];

            $sql = "DELETE FROM DetallePedido
                    WHERE DetallePedidoID = :id";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->actualizarTotalPedido($pedidoID);

            $this->conn->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            throw $e;
        }
    }
}
