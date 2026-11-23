
<?php

use App\Controllers\ClienteController;
use App\Controllers\CategoriaController;
use App\Controllers\ProductoController;
use App\Controllers\PedidoController;
use App\Controllers\DetallePedidoController;
use App\Controllers\PagoController;

return function (string $method, string $uri, PDO $connection): void {

    $clienteController = new ClienteController($connection);
    $categoriaController = new CategoriaController($connection);
    $productoController = new ProductoController($connection);
    $pedidoController = new PedidoController();
    $detallePedidoController = new DetallePedidoController();
    $pagoController = new PagoController();

    // Rutas de Clientes
    if ($uri === '/api/clientes' && $method === 'GET') {
        $clienteController->listar();
        return;
    }

    if ($uri === '/api/clientes' && $method === 'POST') {
        $clienteController->registrar();
        return;
    }

    if (preg_match('#^/api/clientes/(\d+)$#', $uri, $matches)) {
        $id = (int) $matches[1];

        if ($method === 'GET') {
            $clienteController->mostrar($id);
            return;
        }

        if ($method === 'PUT') {
            $clienteController->modificar($id);
            return;
        }

        if ($method === 'PATCH') {
            $clienteController->modificarParcial($id);
            return;
        }

        if ($method === 'DELETE') {
            $clienteController->eliminar($id);
            return;
        }
    }

    // Rutas de Categorías
    if ($uri === '/api/categorias' && $method === 'GET') {
        $categoriaController->listar();
        return;
    }

    if ($uri === '/api/categorias' && $method === 'POST') {
        $categoriaController->registrar();
        return;
    }

    if (preg_match('#^/api/categorias/(\d+)$#', $uri, $matches)) {
        $id = (int) $matches[1];

        if ($method === 'GET') {
            $categoriaController->mostrar($id);
            return;
        }

        if ($method === 'PUT') {
            $categoriaController->modificar($id);
            return;
        }

        if ($method === 'PATCH') {
            $categoriaController->modificarParcial($id);
            return;
        }

        if ($method === 'DELETE') {
            $categoriaController->eliminar($id);
            return;
        }
    }

    // Rutas de Productos
    if ($uri === '/api/productos' && $method === 'GET') {
        $productoController->listar();
        return;
    }

    if ($uri === '/api/productos' && $method === 'POST') {
        $productoController->registrar();
        return;
    }

    if (preg_match('#^/api/productos/(\d+)$#', $uri, $matches)) {
        $id = (int) $matches[1];

        if ($method === 'GET') {
            $productoController->mostrar($id);
            return;
        }

        if ($method === 'PUT') {
            $productoController->modificar($id);
            return;
        }

        if ($method === 'PATCH') {
            $productoController->modificarParcial($id);
            return;
        }

        if ($method === 'DELETE') {
            $productoController->eliminar($id);
            return;
        }
    }

    // Rutas de Pedidos
    if ($uri === '/api/pedidos' && $method === 'GET') {
        $pedidoController->listar();
        return;
    }

    if ($uri === '/api/pedidos' && $method === 'POST') {
        $pedidoController->registrar();
        return;
    }

    if (preg_match('#^/api/pedidos/(\d+)$#', $uri, $matches)) {
        $id = (int) $matches[1];

        if ($method === 'GET') {
            $pedidoController->obtener($id);
            return;
        }

        if ($method === 'PUT') {
            $pedidoController->modificar($id);
            return;
        }

        if ($method === 'PATCH') {
            $pedidoController->modificarParcial($id);
            return;
        }

        if ($method === 'DELETE') {
            $pedidoController->eliminar($id);
            return;
        }
    }

    // Rutas de DetallePedido
    if ($uri === '/api/detalles-pedido' && $method === 'GET') {
        $detallePedidoController->listar();
        return;
    }

    if ($uri === '/api/detalles-pedido' && $method === 'POST') {
        $detallePedidoController->registrar();
        return;
    }

    if (preg_match('#^/api/detalles-pedido/(\d+)$#', $uri, $matches)) {
        $id = (int) $matches[1];

        if ($method === 'GET') {
            $detallePedidoController->obtener($id);
            return;
        }

        if ($method === 'PUT') {
            $detallePedidoController->modificar($id);
            return;
        }

        if ($method === 'PATCH') {
            $detallePedidoController->modificarParcial($id);
            return;
        }

        if ($method === 'DELETE') {
            $detallePedidoController->eliminar($id);
            return;
        }
    }

    // Rutas de Pagos
    if ($uri === '/api/pagos' && $method === 'GET') {
        $pagoController->listar();
        return;
    }

    if ($uri === '/api/pagos' && $method === 'POST') {
        $pagoController->registrar();
        return;
    }

    if (preg_match('#^/api/pagos/(\d+)$#', $uri, $matches)) {
        $id = (int) $matches[1];

        if ($method === 'GET') {
            $pagoController->obtener($id);
            return;
        }

        if ($method === 'PUT') {
            $pagoController->modificar($id);
            return;
        }

        if ($method === 'PATCH') {
            $pagoController->modificarParcial($id);
            return;
        }

        if ($method === 'DELETE') {
            $pagoController->eliminar($id);
            return;
        }
    }

    http_response_code(404);

    echo json_encode([
        'error' => 'Ruta no encontrada'
    ], JSON_UNESCAPED_UNICODE);
};
