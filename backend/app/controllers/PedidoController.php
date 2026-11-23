<?php

namespace App\Controllers;

use App\Models\Pedido;
use PDOException;
use Throwable;

class PedidoController
{
    private Pedido $pedido;

    public function __construct()
    {
        $this->pedido = new Pedido();
    }

    public function listar(): void
    {
        try {
            echo json_encode($this->pedido->listar());
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al listar los pedidos']);
        }
    }

    public function obtener(int $id): void
    {
        try {
            $pedido = $this->pedido->obtenerPorId($id);

            if (!$pedido) {
                http_response_code(404);
                echo json_encode(['error' => 'Pedido no encontrado']);
                return;
            }

            echo json_encode($pedido);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al consultar el pedido']);
        }
    }

    public function registrar(): void
    {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos)) {
            http_response_code(400);
            echo json_encode(['error' => 'JSON inválido']);
            return;
        }

        $camposObligatorios = [
            'ClienteID',
            'ProductoID',
            'Cantidad',
            'FechaEntrega'
        ];

        foreach ($camposObligatorios as $campo) {
            if (!isset($datos[$campo])) {
                http_response_code(400);
                echo json_encode(['error' => "El campo $campo es obligatorio"]);
                return;
            }
        }

        if (
            filter_var($datos['ClienteID'], FILTER_VALIDATE_INT) === false ||
            $datos['ClienteID'] <= 0 ||
            filter_var($datos['ProductoID'], FILTER_VALIDATE_INT) === false ||
            $datos['ProductoID'] <= 0 ||
            filter_var($datos['Cantidad'], FILTER_VALIDATE_INT) === false ||
            $datos['Cantidad'] <= 0
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'ClienteID, ProductoID y Cantidad deben ser enteros positivos']);
            return;
        }

        $fecha = \DateTime::createFromFormat('!Y-m-d', $datos['FechaEntrega']);

        if (
            !$fecha ||
            $fecha->format('Y-m-d') !== $datos['FechaEntrega'] ||
            $datos['FechaEntrega'] < date('Y-m-d')
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'La fecha de entrega no es válida o es anterior a hoy']);
            return;
        }

        if (
            isset($datos['Observaciones']) &&
            $datos['Observaciones'] !== null &&
            (!is_string($datos['Observaciones']) || strlen($datos['Observaciones']) > 250)
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Las observaciones no pueden superar los 250 caracteres']);
            return;
        }

        try {
            $nuevoPedidoID = $this->pedido->crear($datos);

            if (!$nuevoPedidoID) {
                http_response_code(400);
                echo json_encode([
                    'error' => 'No se pudo registrar el pedido. Verifica el cliente, producto disponible, cantidad, fecha y límite de registros.'
                ]);
                return;
            }

            http_response_code(201);
            echo json_encode([
                'mensaje' => 'Pedido registrado correctamente',
                'PedidoID' => $nuevoPedidoID
            ]);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(['error' => 'No se pudo registrar el pedido. Verifica los datos y las restricciones de la base de datos.']);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno al registrar el pedido']);
        }
    }

    public function modificar(int $id): void
    {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos)) {
            http_response_code(400);
            echo json_encode(['error' => 'JSON inválido']);
            return;
        }

        if (
            !isset(
                $datos['ClienteID'],
                $datos['FechaEntrega'],
                $datos['Estado'],
                $datos['Total']
            )
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Faltan campos obligatorios']);
            return;
        }

        $estados = ['Pendiente', 'En proceso', 'Entregado', 'Cancelado'];

        if (
            !filter_var($datos['ClienteID'], FILTER_VALIDATE_INT) ||
            $datos['ClienteID'] <= 0 ||
            !is_numeric($datos['Total']) ||
            $datos['Total'] <= 0 ||
            !in_array($datos['Estado'], $estados, true)
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Los datos del pedido no son válidos']);
            return;
        }

        try {
            if (!$this->pedido->obtenerPorId($id)) {
                http_response_code(404);
                echo json_encode(['error' => 'Pedido no encontrado']);
                return;
            }

            $this->pedido->actualizar($id, $datos);

            echo json_encode(['mensaje' => 'Pedido actualizado correctamente']);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(['error' => 'No se pudo actualizar el pedido']);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al actualizar el pedido']);
        }
    }

    public function modificarParcial(int $id): void
    {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos) || empty($datos)) {
            http_response_code(400);
            echo json_encode(['error' => 'JSON inválido o vacío']);
            return;
        }

        $permitidos = [
            'ClienteID',
            'FechaEntrega',
            'Estado',
            'Total',
            'Observaciones'
        ];

        foreach ($datos as $campo => $valor) {
            if (!in_array($campo, $permitidos, true)) {
                http_response_code(400);
                echo json_encode(['error' => "Campo no permitido: $campo"]);
                return;
            }
        }

        try {
            $pedidoActual = $this->pedido->obtenerPorId($id);

            if (!$pedidoActual) {
                http_response_code(404);
                echo json_encode(['error' => 'Pedido no encontrado']);
                return;
            }

            $datosActualizados = array_merge($pedidoActual, $datos);

            $estados = ['Pendiente', 'En proceso', 'Entregado', 'Cancelado'];

            if (
                !filter_var($datosActualizados['ClienteID'], FILTER_VALIDATE_INT) ||
                $datosActualizados['ClienteID'] <= 0 ||
                !is_numeric($datosActualizados['Total']) ||
                $datosActualizados['Total'] <= 0 ||
                !in_array($datosActualizados['Estado'], $estados, true)
            ) {
                http_response_code(400);
                echo json_encode(['error' => 'Los datos del pedido no son válidos']);
                return;
            }

            $this->pedido->actualizar($id, $datosActualizados);

            echo json_encode(['mensaje' => 'Pedido actualizado parcialmente']);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(['error' => 'No se pudo actualizar el pedido']);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al actualizar el pedido']);
        }
    }

    public function eliminar(int $id): void
    {
        try {
            if (!$this->pedido->obtenerPorId($id)) {
                http_response_code(404);
                echo json_encode(['error' => 'Pedido no encontrado']);
                return;
            }

            $this->pedido->eliminar($id);

            echo json_encode(['mensaje' => 'Pedido eliminado correctamente']);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(['error' => 'No se puede eliminar el pedido porque tiene detalles o pagos asociados']);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al eliminar el pedido']);
        }
    }
}
