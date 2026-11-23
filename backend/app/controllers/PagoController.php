<?php

namespace App\Controllers;

use App\Models\Pago;
use PDOException;
use Throwable;

class PagoController
{
    private Pago $pago;

    public function __construct()
    {
        $this->pago = new Pago();
    }

    public function listar(): void
    {
        try {
            echo json_encode($this->pago->listar());
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al listar los pagos']);
        }
    }

    public function obtener(int $id): void
    {
        try {
            $pago = $this->pago->obtenerPorId($id);

            if (!$pago) {
                http_response_code(404);
                echo json_encode(['error' => 'Pago no encontrado']);
                return;
            }

            echo json_encode($pago);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al consultar el pago']);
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

        if (
            empty($datos['PedidoID']) ||
            !isset($datos['Monto'], $datos['MetodoPago'], $datos['Estado']) ||
            !filter_var($datos['PedidoID'], FILTER_VALIDATE_INT) ||
            $datos['PedidoID'] <= 0 ||
            !is_numeric($datos['Monto']) ||
            $datos['Monto'] <= 0
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Datos obligatorios inválidos']);
            return;
        }

        $metodos = ['Yape', 'Plin', 'Efectivo', 'Transferencia'];
        $estados = ['Pendiente', 'Pagado', 'Rechazado'];

        if (
            !in_array($datos['MetodoPago'], $metodos, true) ||
            !in_array($datos['Estado'], $estados, true)
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Método de pago o estado inválido']);
            return;
        }

        try {
            $this->pago->crear($datos);

            http_response_code(201);
            echo json_encode(['mensaje' => 'Pago registrado correctamente']);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(['error' => 'No se pudo registrar el pago. Verifica el PedidoID y las restricciones de la base de datos.']);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al registrar el pago']);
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
            !isset($datos['PedidoID'], $datos['Monto'], $datos['MetodoPago'], $datos['Estado']) ||
            !filter_var($datos['PedidoID'], FILTER_VALIDATE_INT) ||
            $datos['PedidoID'] <= 0 ||
            !is_numeric($datos['Monto']) ||
            $datos['Monto'] <= 0
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Datos obligatorios inválidos']);
            return;
        }

        $metodos = ['Yape', 'Plin', 'Efectivo', 'Transferencia'];
        $estados = ['Pendiente', 'Pagado', 'Rechazado'];

        if (
            !in_array($datos['MetodoPago'], $metodos, true) ||
            !in_array($datos['Estado'], $estados, true)
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Método de pago o estado inválido']);
            return;
        }

        try {
            if (!$this->pago->obtenerPorId($id)) {
                http_response_code(404);
                echo json_encode(['error' => 'Pago no encontrado']);
                return;
            }

            $this->pago->actualizar($id, $datos);

            echo json_encode(['mensaje' => 'Pago actualizado correctamente']);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(['error' => 'No se pudo actualizar el pago']);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al actualizar el pago']);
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

        $permitidos = ['PedidoID', 'Monto', 'MetodoPago', 'Estado'];

        foreach ($datos as $campo => $valor) {
            if (!in_array($campo, $permitidos, true)) {
                http_response_code(400);
                echo json_encode(['error' => "Campo no permitido: $campo"]);
                return;
            }
        }

        try {
            $pagoActual = $this->pago->obtenerPorId($id);

            if (!$pagoActual) {
                http_response_code(404);
                echo json_encode(['error' => 'Pago no encontrado']);
                return;
            }

            $datosActualizados = array_merge($pagoActual, $datos);

            if (
                !filter_var($datosActualizados['PedidoID'], FILTER_VALIDATE_INT) ||
                $datosActualizados['PedidoID'] <= 0 ||
                !is_numeric($datosActualizados['Monto']) ||
                $datosActualizados['Monto'] <= 0
            ) {
                http_response_code(400);
                echo json_encode(['error' => 'PedidoID o Monto inválido']);
                return;
            }

            $metodos = ['Yape', 'Plin', 'Efectivo', 'Transferencia'];
            $estados = ['Pendiente', 'Pagado', 'Rechazado'];

            if (
                !in_array($datosActualizados['MetodoPago'], $metodos, true) ||
                !in_array($datosActualizados['Estado'], $estados, true)
            ) {
                http_response_code(400);
                echo json_encode(['error' => 'Método de pago o estado inválido']);
                return;
            }

            $this->pago->actualizar($id, $datosActualizados);

            echo json_encode(['mensaje' => 'Pago actualizado parcialmente']);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(['error' => 'No se pudo actualizar el pago']);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al actualizar el pago']);
        }
    }

    public function eliminar(int $id): void
    {
        try {
            if (!$this->pago->obtenerPorId($id)) {
                http_response_code(404);
                echo json_encode(['error' => 'Pago no encontrado']);
                return;
            }

            $this->pago->eliminar($id);

            echo json_encode(['mensaje' => 'Pago eliminado correctamente']);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al eliminar el pago']);
        }
    }
}
