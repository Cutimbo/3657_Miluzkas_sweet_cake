<?php

namespace App\Controllers;

use App\Models\Cliente;
use PDO;
use PDOException;

class ClienteController
{
    private Cliente $cliente;

    public function __construct(PDO $db)
    {
        $this->cliente = new Cliente($db);
    }

    private function responder(int $codigo, array $datos): void
    {
        http_response_code($codigo);
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    }

    private function validarDatos(array $datos): array|false
    {
        $nombre = $datos['Nombre'] ?? null;
        $apellido = $datos['Apellido'] ?? null;
        $telefono = $datos['Telefono'] ?? null;
        $correo = $datos['Correo'] ?? null;
        $direccion = $datos['Direccion'] ?? null;

        if (
            !is_string($nombre) || trim($nombre) === '' ||
            !is_string($apellido) || trim($apellido) === '' ||
            !is_string($telefono) || trim($telefono) === '' ||
            !is_string($correo) || !filter_var(trim($correo), FILTER_VALIDATE_EMAIL)
        ) {
            return false;
        }

        if ($direccion !== null && !is_string($direccion)) {
            return false;
        }

        return [
            'Nombre' => trim($nombre),
            'Apellido' => trim($apellido),
            'Telefono' => trim($telefono),
            'Correo' => trim($correo),
            'Direccion' => $direccion
        ];
    }

    public function listar(): void
    {
        try {
            $this->responder(200, $this->cliente->obtenerTodos());
        } catch (PDOException $e) {
            $this->responder(500, ['error' => 'No se pudieron obtener los clientes']);
        }
    }

    public function mostrar(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de cliente inválido']);
            return;
        }

        try {
            $cliente = $this->cliente->obtenerPorId($id);

            if (!$cliente) {
                $this->responder(404, ['error' => 'Cliente no encontrado']);
                return;
            }

            $this->responder(200, $cliente);
        } catch (PDOException $e) {
            $this->responder(500, ['error' => 'No se pudo obtener el cliente']);
        }
    }

    public function registrar(): void
    {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos)) {
            $this->responder(400, ['error' => 'El contenido JSON no es válido']);
            return;
        }

        $datosValidados = $this->validarDatos($datos);

        if ($datosValidados === false) {
            $this->responder(400, ['error' => 'Verifique los campos obligatorios del cliente']);
            return;
        }

        try {
            $id = $this->cliente->crear($datosValidados);

            $this->responder(201, [
                'mensaje' => 'Cliente registrado correctamente',
                'ClienteID' => $id
            ]);

        } catch (\RuntimeException $e) {
            $this->responder(409, [
                'error' => $e->getMessage()
            ]);

        } catch (PDOException $e) {
            $this->responder(400, [
                'error' => 'No se pudo registrar el cliente. Verifique los datos'
            ]);
        }
    }

    public function modificar(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de cliente inválido']);
            return;
        }

        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos)) {
            $this->responder(400, ['error' => 'El contenido JSON no es válido']);
            return;
        }

        $datosValidados = $this->validarDatos($datos);

        if ($datosValidados === false) {
            $this->responder(400, ['error' => 'Para PUT debe enviar todos los campos obligatorios']);
            return;
        }

        try {
            $cliente = $this->cliente->obtenerPorId($id);

            if (!$cliente) {
                $this->responder(404, ['error' => 'Cliente no encontrado']);
                return;
            }

            if ($this->cliente->correoExiste($datosValidados['Correo'], $id)) {
                $this->responder(409, [
                    'error' => 'El correo electrónico ya está registrado por otro cliente'
                ]);
                return;
            }

            $this->cliente->actualizar($id, $datosValidados);

            $this->responder(200, [
                'mensaje' => 'Cliente actualizado correctamente'
            ]);

        } catch (PDOException $e) {
            $this->responder(400, [
                'error' => 'No se pudo actualizar el cliente'
            ]);
        }
    }

    public function modificarParcial(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de cliente inválido']);
            return;
        }

        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos) || empty($datos)) {
            $this->responder(400, ['error' => 'Debe enviar datos válidos']);
            return;
        }

        $permitidos = ['Nombre', 'Apellido', 'Telefono', 'Correo', 'Direccion'];

        if (array_diff(array_keys($datos), $permitidos)) {
            $this->responder(400, ['error' => 'Se enviaron campos no permitidos']);
            return;
        }

        try {
            $actual = $this->cliente->obtenerPorId($id);

            if (!$actual) {
                $this->responder(404, ['error' => 'Cliente no encontrado']);
                return;
            }

            $datosCompletos = [
                'Nombre' => $actual['Nombre'],
                'Apellido' => $actual['Apellido'],
                'Telefono' => $actual['Telefono'],
                'Correo' => $actual['Correo'],
                'Direccion' => $actual['Direccion']
            ];

            $datosCompletos = array_merge($datosCompletos, $datos);

            $datosValidados = $this->validarDatos($datosCompletos);

            if ($datosValidados === false) {
                $this->responder(400, ['error' => 'Verifique los datos del cliente']);
                return;
            }

            if ($this->cliente->correoExiste($datosValidados['Correo'], $id)) {
                $this->responder(409, [
                    'error' => 'El correo electrónico ya está registrado por otro cliente'
                ]);
                return;
            }

            $this->cliente->actualizar($id, $datosValidados);

            $this->responder(200, [
                'mensaje' => 'Cliente actualizado parcialmente'
            ]);

        } catch (PDOException $e) {
            $this->responder(400, [
                'error' => 'No se pudo actualizar el cliente'
            ]);
        }
    }

    public function eliminar(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de cliente inválido']);
            return;
        }

        try {
            $eliminado = $this->cliente->eliminar($id);

            if (!$eliminado) {
                $this->responder(404, ['error' => 'Cliente no encontrado']);
                return;
            }

            $this->responder(200, [
                'mensaje' => 'Cliente eliminado correctamente'
            ]);

        } catch (PDOException $e) {
            $this->responder(409, [
                'error' => 'No se puede eliminar el cliente porque tiene pedidos asociados'
            ]);
        }
    }
}
