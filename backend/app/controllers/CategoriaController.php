<?php

namespace App\Controllers;

use App\Models\Categoria;
use PDO;
use PDOException;

class CategoriaController
{
    private Categoria $categoria;

    public function __construct(PDO $db)
    {
        $this->categoria = new Categoria($db);
    }

    private function responder(int $codigo, array $datos): void
    {
        http_response_code($codigo);
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    }

    private function validarDatos(array $datos): array|false
    {
        $nombre = $datos['Nombre'] ?? null;
        $descripcion = $datos['Descripcion'] ?? null;
        $estado = $datos['Estado'] ?? null;

        if (!is_string($nombre) || trim($nombre) === '') {
            return false;
        }

        if ($descripcion !== null && !is_string($descripcion)) {
            return false;
        }

        if (
            !is_string($estado) ||
            !in_array($estado, ['Activa', 'Inactiva'], true)
        ) {
            return false;
        }

        return [
            'Nombre' => trim($nombre),
            'Descripcion' => $descripcion,
            'Estado' => $estado
        ];
    }

    public function listar(): void
    {
        try {
            $this->responder(200, $this->categoria->obtenerTodas());
        } catch (PDOException $e) {
            $this->responder(500, ['error' => 'No se pudieron obtener las categorías']);
        }
    }

    public function mostrar(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de categoría inválido']);
            return;
        }

        try {
            $categoria = $this->categoria->obtenerPorId($id);

            if (!$categoria) {
                $this->responder(404, ['error' => 'Categoría no encontrada']);
                return;
            }

            $this->responder(200, $categoria);

        } catch (PDOException $e) {
            $this->responder(500, ['error' => 'No se pudo obtener la categoría']);
        }
    }

    public function registrar(): void
    {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos)) {
            $this->responder(400, ['error' => 'El contenido JSON no es válido']);
            return;
        }

        $datos['Estado'] = $datos['Estado'] ?? 'Activa';

        $datosValidados = $this->validarDatos($datos);

        if ($datosValidados === false) {
            $this->responder(400, ['error' => 'Verifique los datos de la categoría']);
            return;
        }

        try {
            $id = $this->categoria->crear($datosValidados);

            $this->responder(201, [
                'mensaje' => 'Categoría registrada correctamente',
                'CategoriaID' => $id
            ]);

        } catch (\RuntimeException $e) {
            $this->responder(409, [
                'error' => $e->getMessage()
            ]);

        } catch (PDOException $e) {
            $this->responder(400, [
                'error' => 'No se pudo registrar la categoría. Verifique los datos'
            ]);
        }
    }

    public function modificar(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de categoría inválido']);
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
            $categoria = $this->categoria->obtenerPorId($id);

            if (!$categoria) {
                $this->responder(404, ['error' => 'Categoría no encontrada']);
                return;
            }

            $this->categoria->actualizar($id, $datosValidados);

            $this->responder(200, [
                'mensaje' => 'Categoría actualizada correctamente'
            ]);

        } catch (\RuntimeException $e) {
            $this->responder(409, [
                'error' => $e->getMessage()
            ]);

        } catch (PDOException $e) {
            $this->responder(400, [
                'error' => 'No se pudo actualizar la categoría'
            ]);
        }
    }

    public function modificarParcial(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de categoría inválido']);
            return;
        }

        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos) || empty($datos)) {
            $this->responder(400, ['error' => 'Debe enviar datos válidos']);
            return;
        }

        $permitidos = ['Nombre', 'Descripcion', 'Estado'];

        if (array_diff(array_keys($datos), $permitidos)) {
            $this->responder(400, ['error' => 'Se enviaron campos no permitidos']);
            return;
        }

        try {
            $actual = $this->categoria->obtenerPorId($id);

            if (!$actual) {
                $this->responder(404, ['error' => 'Categoría no encontrada']);
                return;
            }

            $datosCompletos = [
                'Nombre' => $actual['Nombre'],
                'Descripcion' => $actual['Descripcion'],
                'Estado' => $actual['Estado']
            ];

            $datosCompletos = array_merge($datosCompletos, $datos);

            $datosValidados = $this->validarDatos($datosCompletos);

            if ($datosValidados === false) {
                $this->responder(400, ['error' => 'Verifique los datos de la categoría']);
                return;
            }

            $this->categoria->actualizar($id, $datosValidados);

            $this->responder(200, [
                'mensaje' => 'Categoría actualizada parcialmente'
            ]);

        } catch (\RuntimeException $e) {
            $this->responder(409, [
                'error' => $e->getMessage()
            ]);

        } catch (PDOException $e) {
            $this->responder(400, [
                'error' => 'No se pudo actualizar la categoría'
            ]);
        }
    }

    public function eliminar(int $id): void
    {
        if ($id <= 0) {
            $this->responder(400, ['error' => 'ID de categoría inválido']);
            return;
        }

        try {
            $eliminado = $this->categoria->eliminar($id);

            if (!$eliminado) {
                $this->responder(404, ['error' => 'Categoría no encontrada']);
                return;
            }

            $this->responder(200, [
                'mensaje' => 'Categoría eliminada correctamente'
            ]);

        } catch (PDOException $e) {
            $this->responder(409, [
                'error' => 'No se puede eliminar la categoría porque tiene productos asociados'
            ]);
        }
    }
}
