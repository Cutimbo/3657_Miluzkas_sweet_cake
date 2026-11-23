<?php

namespace App\Controllers;

use App\Models\Producto;
use PDO;
use PDOException;

class ProductoController
{
    private Producto $producto;

    public function __construct(PDO $db)
    {
        $this->producto = new Producto($db);
    }

    private function responder(int $codigo, array $datos): void
    {
        http_response_code($codigo);
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    }

    private function validarDatos(array $datos): array|false
    {
        $categoriaID = filter_var(
            $datos['CategoriaID'] ?? null,
            FILTER_VALIDATE_INT
        );

        $nombre = $datos['Nombre'] ?? null;
        $descripcion = $datos['Descripcion'] ?? null;
        $precio = $datos['Precio'] ?? null;
        $estado = $datos['Estado'] ?? null;

        if ($categoriaID === false || $categoriaID === null || $categoriaID <= 0) {
            return false;
        }

        if (!is_string($nombre) || trim($nombre) === '') {
            return false;
        }

        if ($descripcion !== null && !is_string($descripcion)) {
            return false;
        }

        if (!is_numeric($precio) || (float) $precio <= 0) {
            return false;
        }

        if (!is_string($estado) ||
            !in_array($estado, ['Disponible', 'No disponible'], true)) {
            return false;
        }

        return [
            'CategoriaID' => $categoriaID,
            'Nombre' => trim($nombre),
            'Descripcion' => $descripcion,
            'Precio' => (float) $precio,
            'Estado' => $estado
        ];
    }

    public function listar(): void
    {
        try {
            $this->responder(200, $this->producto->obtenerTodos());
        } catch (PDOException $e) {
            $this->responder(500, ['error' => 'No se pudieron obtener los productos']);
        }
    }

    public function mostrar(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de producto inválido']);
            return;
        }

        try {
            $producto = $this->producto->obtenerPorId($id);

            if (!$producto) {
                $this->responder(404, ['error' => 'Producto no encontrado']);
                return;
            }

            $this->responder(200, $producto);
        } catch (PDOException $e) {
            $this->responder(500, ['error' => 'No se pudo obtener el producto']);
        }
    }

    public function registrar(): void
    {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos)) {
            $this->responder(400, ['error' => 'El contenido JSON no es válido']);
            return;
        }

        $datos['Estado'] = $datos['Estado'] ?? 'Disponible';

        $datosValidados = $this->validarDatos($datos);

        if ($datosValidados === false) {
            $this->responder(400, ['error' => 'Verifique los campos y valores del producto']);
            return;
        }

        try {
            $id = $this->producto->crear($datosValidados);

            $this->responder(201, [
                'mensaje' => 'Producto registrado correctamente',
                'ProductoID' => $id
            ]);
        } catch (PDOException $e) {
            $this->responder(400, ['error' => 'No se pudo registrar el producto. Verifique la categoría y los datos']);
        }
    }

    public function modificar(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de producto inválido']);
            return;
        }

        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos)) {
            $this->responder(400, ['error' => 'El contenido JSON no es válido']);
            return;
        }

        $datosValidados = $this->validarDatos($datos);

        if ($datosValidados === false) {
            $this->responder(400, ['error' => 'Para PUT debe enviar todos los campos requeridos']);
            return;
        }

        try {
            $producto = $this->producto->obtenerPorId($id);

            if (!$producto) {
                $this->responder(404, ['error' => 'Producto no encontrado']);
                return;
            }

            $this->producto->actualizar($id, $datosValidados);

            $this->responder(200, ['mensaje' => 'Producto actualizado correctamente']);
        } catch (PDOException $e) {
            $this->responder(400, ['error' => 'No se pudo actualizar el producto. Verifique la categoría y los datos']);
        }
    }

    public function modificarParcial(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de producto inválido']);
            return;
        }

        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos) || empty($datos)) {
            $this->responder(400, ['error' => 'Debe enviar datos válidos']);
            return;
        }

        $permitidos = [
            'CategoriaID',
            'Nombre',
            'Descripcion',
            'Precio',
            'Estado'
        ];

        if (array_diff(array_keys($datos), $permitidos)) {
            $this->responder(400, ['error' => 'Se enviaron campos no permitidos']);
            return;
        }

        try {
            $actual = $this->producto->obtenerPorId($id);

            if (!$actual) {
                $this->responder(404, ['error' => 'Producto no encontrado']);
                return;
            }

            $datosCompletos = [
                'CategoriaID' => $actual['CategoriaID'],
                'Nombre' => $actual['Nombre'],
                'Descripcion' => $actual['Descripcion'],
                'Precio' => $actual['Precio'],
                'Estado' => $actual['Estado']
            ];

            $datosCompletos = array_merge($datosCompletos, $datos);

            $datosValidados = $this->validarDatos($datosCompletos);

            if ($datosValidados === false) {
                $this->responder(400, ['error' => 'Verifique los campos y valores del producto']);
                return;
            }

            $this->producto->actualizar($id, $datosValidados);

            $this->responder(200, ['mensaje' => 'Producto actualizado parcialmente']);
        } catch (PDOException $e) {
            $this->responder(400, ['error' => 'No se pudo actualizar el producto']);
        }
    }

    public function eliminar(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de producto inválido']);
            return;
        }

        try {
            $eliminado = $this->producto->eliminar($id);

            if (!$eliminado) {
                $this->responder(404, ['error' => 'Producto no encontrado']);
                return;
            }

            $this->responder(200, ['mensaje' => 'Producto eliminado correctamente']);
        } catch (PDOException $e) {
            $this->responder(409, ['error' => 'No se puede eliminar el producto porque tiene detalles de pedidos asociados']);
        }
    }
}
