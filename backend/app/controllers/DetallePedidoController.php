<?php

namespace App\Controllers;

use App\Models\DetallePedido;
use PDOException;
use Exception;

class DetallePedidoController
{
    private $detalle;

    public function __construct()
    {
        $this->detalle = new DetallePedido();
    }

    public function listar()
    {
        try {
            $detalles = $this->detalle->listar();

            http_response_code(200);
            echo json_encode($detalles, JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "error" => "Error al listar los detalles de pedidos"
            ]);
        }
    }

    public function obtener($id)
    {
        try {
            $detalle = $this->detalle->obtenerPorId($id);

            if (!$detalle) {
                http_response_code(404);
                echo json_encode([
                    "error" => "Detalle de pedido no encontrado"
                ]);
                return;
            }

            http_response_code(200);
            echo json_encode($detalle, JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "error" => "Error al obtener el detalle de pedido"
            ]);
        }
    }

    public function registrar()
    {
        $datos = json_decode(file_get_contents("php://input"), true);

        if (!is_array($datos) || !$this->validarDatos($datos)) {
            http_response_code(400);
            echo json_encode([
                "error" => "Verifique los campos y valores del detalle"
            ]);
            return;
        }

        try {
            $id = $this->detalle->crear($datos);

            http_response_code(201);
            echo json_encode([
                "mensaje" => "Detalle de pedido registrado correctamente",
                "DetallePedidoID" => $id
            ], JSON_UNESCAPED_UNICODE);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode([
                "error" => "No se pudo registrar el detalle. Verifique el pedido, producto o si ya existe esa combinación"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "error" => "Error al registrar el detalle de pedido"
            ]);
        }
    }

    public function modificar($id)
    {
        $datos = json_decode(file_get_contents("php://input"), true);

        if (!is_array($datos) || !$this->validarDatos($datos)) {
            http_response_code(400);
            echo json_encode([
                "error" => "Verifique los campos y valores del detalle"
            ]);
            return;
        }

        try {
            $actual = $this->detalle->obtenerPorId($id);

            if (!$actual) {
                http_response_code(404);
                echo json_encode([
                    "error" => "Detalle de pedido no encontrado"
                ]);
                return;
            }

            $this->detalle->actualizar($id, $datos);

            http_response_code(200);
            echo json_encode([
                "mensaje" => "Detalle de pedido actualizado correctamente"
            ], JSON_UNESCAPED_UNICODE);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode([
                "error" => "No se pudo actualizar el detalle. Verifique los datos enviados"
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "error" => "Error al actualizar el detalle de pedido"
            ]);
        }
    }

    public function modificarParcial($id)
    {
        $datos = json_decode(file_get_contents("php://input"), true);

        if (!is_array($datos) || empty($datos)) {
            http_response_code(400);
            echo json_encode([
                "error" => "Debe enviar al menos un campo para modificar"
            ]);
            return;
        }

        $permitidos = [
            'PedidoID',
            'ProductoID',
            'Cantidad',
            'PrecioUnitario',
            'Subtotal'
        ];

        foreach ($datos as $campo => $valor) {
            if (!in_array($campo, $permitidos, true)) {
                http_response_code(400);
                echo json_encode([
                    "error" => "Campo no permitido: " . $campo
                ]);
                return;
            }
        }

        try {
            $actual = $this->detalle->obtenerPorId($id);

            if (!$actual) {
                http_response_code(404);
                echo json_encode([
                    "error" => "Detalle de pedido no encontrado"
                ]);
                return;
            }

            $datosFinales = [
                'PedidoID' => $datos['PedidoID'] ?? $actual['PedidoID'],
                'ProductoID' => $datos['ProductoID'] ?? $actual['ProductoID'],
                'Cantidad' => $datos['Cantidad'] ?? $actual['Cantidad'],
                'PrecioUnitario' => $datos['PrecioUnitario'] ?? $actual['PrecioUnitario'],
                'Subtotal' => $datos['Subtotal'] ?? $actual['Subtotal']
            ];

            if (!$this->validarDatos($datosFinales)) {
                http_response_code(400);
                echo json_encode([
                    "error" => "Verifique los campos y valores del detalle"
                ]);
                return;
            }

            $this->detalle->actualizar($id, $datosFinales);

            http_response_code(200);
            echo json_encode([
                "mensaje" => "Detalle de pedido actualizado correctamente"
            ], JSON_UNESCAPED_UNICODE);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode([
                "error" => "No se pudo actualizar el detalle. Verifique los datos enviados"
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "error" => "Error al actualizar el detalle de pedido"
            ]);
        }
    }



    public function eliminar($id)
    {
        try {
            $actual = $this->detalle->obtenerPorId($id);

            if (!$actual) {
                http_response_code(404);
                echo json_encode([
                    "error" => "Detalle de pedido no encontrado"
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            $resultado = $this->detalle->eliminar($id);

            if (!$resultado) {
                http_response_code(409);
                echo json_encode([
                    "error" => "No se puede eliminar el último detalle de un pedido"
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            http_response_code(200);
            echo json_encode([
                "mensaje" => "Detalle de pedido eliminado correctamente"
            ], JSON_UNESCAPED_UNICODE);
        } catch (\RuntimeException $e) {
            http_response_code(409);
            echo json_encode([
                "error" => "No se puede eliminar el último detalle de un pedido"
            ], JSON_UNESCAPED_UNICODE);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode([
                "error" => "No se pudo eliminar el detalle de pedido"
            ], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode([
                "error" => "Error al eliminar el detalle de pedido"
            ], JSON_UNESCAPED_UNICODE);
        }
    }



    private function validarDatos($datos)
    {
        $camposObligatorios = [
            'PedidoID',
            'ProductoID',
            'Cantidad',
            'PrecioUnitario',
            'Subtotal'
        ];

        foreach ($camposObligatorios as $campo) {
            if (!array_key_exists($campo, $datos) || $datos[$campo] === '') {
                return false;
            }
        }

        foreach (['PedidoID', 'ProductoID', 'Cantidad'] as $campo) {
            if (
                filter_var($datos[$campo], FILTER_VALIDATE_INT) === false ||
                (int)$datos[$campo] <= 0
            ) {
                return false;
            }
        }

        if (
            !is_numeric($datos['PrecioUnitario']) ||
            (float)$datos['PrecioUnitario'] <= 0
        ) {
            return false;
        }

        if (
            !is_numeric($datos['Subtotal']) ||
            (float)$datos['Subtotal'] <= 0
        ) {
            return false;
        }

        $subtotalCalculado = round(
            (int)$datos['Cantidad'] * (float)$datos['PrecioUnitario'],
            2
        );

        if (abs($subtotalCalculado - (float)$datos['Subtotal']) > 0.001) {
            return false;
        }

        return true;
    }
}
