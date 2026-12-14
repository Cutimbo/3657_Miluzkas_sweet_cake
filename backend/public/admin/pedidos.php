<?php
require_once dirname(__DIR__, 2) . '/app/helpers/auth.php';
requerirSesion();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de pedidos | Miluzka's Sweet Cakes</title>
    <link rel="stylesheet" href="/src/output.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Pacifico&display=swap" rel="stylesheet">
</head>

<body class="bg-[#fff8f5] font-[Poppins] text-gray-700">

    <div class="min-h-screen flex">

        <aside class="w-64 bg-white border-r border-[#f1e4df] p-6 flex flex-col">
            <h1 class="font-[Pacifico] text-2xl text-[#bd7884] mb-10">
                Miluzka's
            </h1>

            <nav class="space-y-2">
                <a href="dashboard.php"
                    class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-[#fff1ed]">
                    Inicio
                </a>

                <a href="productos.php"
                    class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-[#fff1ed]">
                    Productos
                </a>

                <a href="pedidos.php"
                    class="block px-4 py-3 rounded-xl bg-[#f9e5e3] text-[#a85f6d] font-semibold">
                    Pedidos
                </a>
            </nav>

            <a href="logout.php"
                class="mt-auto px-4 py-3 rounded-xl text-red-500 hover:bg-red-50">
                Cerrar sesión
            </a>
        </aside>

        <main class="flex-1 p-8">

            <div class="mb-8">
                <h2 class="text-2xl font-semibold text-gray-800">
                    Gestión de pedidos
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Consulta y administra los pedidos de tus clientes.
                </p>
            </div>

            <section class="bg-white rounded-2xl shadow-sm border border-[#f1e4df] p-6">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Lista de pedidos
                        </h3>
                        <p class="text-sm text-gray-400 mt-1">
                            Pedidos registrados en el sistema.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <input
                            type="text"
                            id="buscarPedido"
                            placeholder="Buscar por cliente o estado..."
                            class="w-full md:w-80 px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#e8b8bd]">

                        <button
                            type="button"
                            id="btnAbrirRegistro"
                            class="px-5 py-3 rounded-xl bg-[#bd7884] text-white font-medium hover:bg-[#a96673] whitespace-nowrap">
                            + Registrar pedido
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#fff8f5] text-gray-500">
                            <tr>
                                <th class="px-5 py-4 font-medium">Pedido</th>
                                <th class="px-5 py-4 font-medium">Cliente</th>
                                <th class="px-5 py-4 font-medium">Fecha de pedido</th>
                                <th class="px-5 py-4 font-medium">Fecha de entrega</th>
                                <th class="px-5 py-4 font-medium">Total</th>
                                <th class="px-5 py-4 font-medium">Estado</th>
                                <th class="px-5 py-4 font-medium">Acciones</th>
                            </tr>
                        </thead>

                        <tbody id="tablaPedidos" class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                                    Cargando pedidos...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </section>

            <!-- Ventana de registro de pedidos -->
            <div id="modalRegistrar" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">

                <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl p-6 max-h-[90vh] overflow-y-auto">

                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">
                                Registrar pedido
                            </h3>
                            <p class="text-sm text-gray-400 mt-1">
                                Registra los datos del cliente y su pedido.
                            </p>
                        </div>

                        <button
                            type="button"
                            id="btnCerrarRegistro"
                            class="text-gray-400 hover:text-gray-700 text-2xl">
                            &times;
                        </button>
                    </div>

                    <form id="formPedido" class="space-y-5">

                        <div>
                            <h4 class="font-semibold text-[#bd7884] mb-3">
                                Datos del nuevo cliente
                            </h4>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nombreCliente" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nombre
                                </label>
                                <input
                                    type="text"
                                    id="nombreCliente"
                                    name="Nombre"
                                    maxlength="100"
                                    required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#e8b8bd]">
                            </div>

                            <div>
                                <label for="apellidoCliente" class="block text-sm font-medium text-gray-700 mb-2">
                                    Apellido
                                </label>
                                <input
                                    type="text"
                                    id="apellidoCliente"
                                    name="Apellido"
                                    maxlength="100"
                                    required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#e8b8bd]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="telefonoCliente" class="block text-sm font-medium text-gray-700 mb-2">
                                    Teléfono
                                </label>
                                <input
                                    type="tel"
                                    id="telefonoCliente"
                                    name="Telefono"
                                    maxlength="20"
                                    required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#e8b8bd]">
                            </div>

                            <div>
                                <label for="correoCliente" class="block text-sm font-medium text-gray-700 mb-2">
                                    Correo electrónico
                                </label>
                                <input
                                    type="email"
                                    id="correoCliente"
                                    name="Correo"
                                    maxlength="150"
                                    required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#e8b8bd]">
                            </div>
                        </div>

                        <div>
                            <label for="direccionCliente" class="block text-sm font-medium text-gray-700 mb-2">
                                Dirección (opcional)
                            </label>
                            <input
                                type="text"
                                id="direccionCliente"
                                name="Direccion"
                                maxlength="250"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#e8b8bd]">
                        </div>

                        <div class="border-t border-gray-100 pt-5">
                            <h4 class="font-semibold text-[#bd7884] mb-3">
                                Datos del pedido
                            </h4>
                        </div>

                        <div>
                            <label for="selectProducto" class="block text-sm font-medium text-gray-700 mb-2">
                                Producto
                            </label>
                            <select
                                id="selectProducto"
                                name="ProductoID"
                                required
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#e8b8bd]">
                                <option value="">Seleccionar producto</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="cantidadPedido" class="block text-sm font-medium text-gray-700 mb-2">
                                    Cantidad
                                </label>
                                <input
                                    type="number"
                                    id="cantidadPedido"
                                    name="Cantidad"
                                    min="1"
                                    value="1"
                                    required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#e8b8bd]">
                            </div>

                            <div>
                                <label for="fechaEntrega" class="block text-sm font-medium text-gray-700 mb-2">
                                    Fecha de entrega
                                </label>
                                <input
                                    type="date"
                                    id="fechaEntrega"
                                    name="FechaEntrega"
                                    required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#e8b8bd]">
                            </div>
                        </div>

                        <div>
                            <label for="observacionesPedido" class="block text-sm font-medium text-gray-700 mb-2">
                                Observaciones
                            </label>
                            <textarea
                                id="observacionesPedido"
                                name="Observaciones"
                                rows="3"
                                maxlength="250"
                                placeholder="Indicaciones adicionales del pedido..."
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#e8b8bd] resize-none"></textarea>
                            <p class="text-xs text-gray-400 mt-1">
                                Máximo 250 caracteres.
                            </p>
                        </div>

                        <div class="bg-[#fff8f5] rounded-xl p-4 flex items-center justify-between">
                            <span class="font-medium text-gray-700">
                                Total del pedido
                            </span>
                            <span id="totalPedidoRegistro" class="text-xl font-semibold text-[#bd7884]">
                                S/ 0.00
                            </span>
                        </div>

                        <p id="mensajeRegistro" class="hidden text-sm rounded-xl p-3"></p>

                        <div class="flex justify-end gap-3 pt-2">
                            <button
                                type="button"
                                id="btnCancelarRegistro"
                                class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50">
                                Cancelar
                            </button>

                            <button
                                type="submit"
                                id="btnGuardarPedido"
                                class="px-5 py-2.5 rounded-xl bg-[#bd7884] text-white hover:bg-[#a96673]">
                                Guardar pedido
                            </button>
                        </div>

                    </form>

                </div>
            </div>

            <!-- Ventana de detalles del pedido -->

            <!-- Ventana de detalles del pedido -->
            <div id="modalDetalles" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">

                <div class="bg-white rounded-2xl shadow-xl w-full max-w-3xl p-6 max-h-[90vh] overflow-y-auto">

                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">
                                Detalles del pedido
                            </h3>
                            <p id="numeroPedidoDetalle" class="text-sm text-gray-400 mt-1"></p>
                        </div>

                        <button
                            type="button"
                            id="btnCerrarDetalles"
                            class="text-gray-400 hover:text-gray-700 text-2xl">
                            &times;
                        </button>
                    </div>

                    <!-- Información del cliente -->
                    <div class="bg-[#fff8f5] rounded-xl p-5 mb-6">

                        <h4 class="font-semibold text-gray-800 mb-4">
                            Información del cliente
                        </h4>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

                            <div>
                                <p class="text-gray-400 mb-1">Nombre completo</p>
                                <p id="detalleNombreCliente" class="font-medium text-gray-700">
                                    -
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-400 mb-1">Teléfono</p>
                                <p id="detalleTelefonoCliente" class="font-medium text-gray-700">
                                    -
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-400 mb-1">Correo electrónico</p>
                                <p id="detalleCorreoCliente" class="font-medium text-gray-700 break-all">
                                    -
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-400 mb-1">Dirección</p>
                                <p id="detalleDireccionCliente" class="font-medium text-gray-700">
                                    -
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Productos del pedido -->
                    <div class="mb-2">
                        <h4 class="font-semibold text-gray-800 mb-3">
                            Productos del pedido
                        </h4>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#fff8f5] text-gray-500">
                                <tr>
                                    <th class="px-4 py-3">Producto</th>
                                    <th class="px-4 py-3">Cantidad</th>
                                    <th class="px-4 py-3">Precio unitario</th>
                                    <th class="px-4 py-3">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody id="tablaDetalles" class="divide-y divide-gray-100">
                            </tbody>
                        </table>
                    </div>

                    <!-- Total del pedido -->
                    <div class="flex justify-between items-center mt-6 pt-4 border-t border-gray-100">
                        <span class="font-semibold text-gray-700">
                            Total del pedido
                        </span>

                        <span id="totalPedidoDetalle" class="text-xl font-semibold text-[#bd7884]">
                            S/ 0.00
                        </span>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button
                            type="button"
                            id="btnCerrarDetallesInferior"
                            class="px-5 py-2.5 rounded-xl bg-[#bd7884] text-white hover:bg-[#a96673]">
                            Cerrar
                        </button>
                    </div>

                </div>
            </div>

        </main>
    </div>

    <script src="js/pedidos.js"></script>
</body>

</html>