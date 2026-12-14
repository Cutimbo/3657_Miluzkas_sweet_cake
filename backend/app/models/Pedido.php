<?php

namespace App\Models;

use PDO;

require_once __DIR__ . '/../config/Database.php';

class Pedido
{
    private $conn;
    private $tabla = "Pedidos";

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function listar()
    {
        $sql = "SELECT P.PedidoID, P.ClienteID,
                    C.Nombre AS NombreCliente,
                    C.Apellido AS ApellidoCliente,
                    P.FechaPedido, P.FechaEntrega,
                    P.Estado, P.Total, P.Observaciones
                FROM Pedidos P
                INNER JOIN Clientes C
                    ON P.ClienteID = C.ClienteID
                ORDER BY P.PedidoID DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT P.PedidoID, P.ClienteID,
                C.Nombre AS NombreCliente,
                C.Apellido AS ApellidoCliente,
                C.Telefono AS TelefonoCliente,
                C.Correo AS CorreoCliente,
                C.Direccion AS DireccionCliente,
                P.FechaPedido, P.FechaEntrega,
                P.Estado, P.Total, P.Observaciones
            FROM Pedidos P
            INNER JOIN Clientes C
                ON P.ClienteID = C.ClienteID
            WHERE P.PedidoID = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear(array $datos): int|false
    {
        $sql = "{CALL dbo.sp_RegistrarPedido(?, ?, ?, ?, ?, ?)}";

        $stmt = $this->conn->prepare($sql);

        $clienteID = (int) $datos['ClienteID'];
        $productoID = (int) $datos['ProductoID'];
        $cantidad = (int) $datos['Cantidad'];
        $fechaEntrega = $datos['FechaEntrega'];
        $observaciones = $datos['Observaciones'] ?? null;
        $nuevoPedidoID = 0;

        $stmt->bindValue(1, $clienteID, PDO::PARAM_INT);
        $stmt->bindValue(2, $productoID, PDO::PARAM_INT);
        $stmt->bindValue(3, $cantidad, PDO::PARAM_INT);
        $stmt->bindValue(4, $fechaEntrega, PDO::PARAM_STR);

        $stmt->bindValue(
            5,
            $observaciones,
            $observaciones === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        $stmt->bindParam(
            6,
            $nuevoPedidoID,
            PDO::PARAM_INT | PDO::PARAM_INPUT_OUTPUT,
            4
        );

        $stmt->execute();

        return (int) $nuevoPedidoID > 0
            ? (int) $nuevoPedidoID
            : false;
    }

    public function actualizar($id, $datos)
    {
        $sql = "UPDATE Pedidos
                SET ClienteID = :ClienteID,
                    FechaEntrega = :FechaEntrega,
                    Estado = :Estado,
                    Total = :Total,
                    Observaciones = :Observaciones
                WHERE PedidoID = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':ClienteID', $datos['ClienteID'], PDO::PARAM_INT);
        $stmt->bindValue(':FechaEntrega', $datos['FechaEntrega']);
        $stmt->bindValue(':Estado', $datos['Estado']);
        $stmt->bindValue(':Total', $datos['Total']);
        $stmt->bindValue(':Observaciones', $datos['Observaciones']);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM Pedidos
                WHERE PedidoID = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
