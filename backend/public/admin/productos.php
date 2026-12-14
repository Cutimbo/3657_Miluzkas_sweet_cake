<?php
require_once dirname(__DIR__, 2) . '/app/helpers/auth.php';

// Proteger el módulo
requerirSesion();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | Miluzka's Sweet Cakes</title>

    <link rel="stylesheet" href="../../../src/output.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Pacifico&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-[#fff8f5] font-poppins text-gray-700">

    <div class="min-h-screen flex">

        <!-- Menú lateral -->
        <aside class="w-64 bg-white border-r border-pink-100 flex flex-col shrink-0">

            <div class="px-6 py-7 text-center border-b border-pink-100">
                <img
                    src="../../../img/Logo.png"
                    alt="Miluzka's Sweet Cakes"
                    class="w-16 h-16 object-contain mx-auto mb-3">

                <h1 class="font-pacifico text-xl text-[#a65d68]">
                    Miluzka's Sweet Cakes
                </h1>

                <p class="text-xs text-gray-400 mt-2">
                    Panel administrativo
                </p>
            </div>

            <nav class="flex-1 p-4 space-y-2">

                <a href="dashboard.php"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-[#fff1f2] hover:text-[#a65d68] transition">
                    <span>⌂</span>
                    Inicio
                </a>

                <a href="productos.php"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#fce9ec] text-[#a65d68] font-semibold">
                    <span>▧</span>
                    Productos
                </a>

                <a href="pedidos.php"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-[#fff1f2] hover:text-[#a65d68] transition">
                    <span>▤</span>
                    Pedidos
                </a>

            </nav>

            <div class="p-4 border-t border-pink-100">
                <a href="logout.php"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 transition">
                    <span>↪</span>
                    Cerrar sesión
                </a>
            </div>

        </aside>

        <!-- Contenido principal -->
        <main class="flex-1 min-w-0 p-6 sm:p-10">

            <header class="mb-8">
                <p class="text-sm text-[#c77d89] font-medium mb-2">
                    ADMINISTRACIÓN
                </p>

                <h2 class="text-2xl sm:text-3xl font-semibold text-[#754b50]">
                    Gestión de productos
                </h2>

                <p class="text-gray-500 mt-2">
                    Administra los productos disponibles en la pastelería.
                </p>
            </header>

            <!-- Acciones -->
            <section class="bg-white rounded-2xl border border-pink-100 p-5 mb-6">

                <div class="flex flex-col sm:flex-row gap-4 justify-between sm:items-center">

                    <div class="flex-1 max-w-md">
                        <label for="buscarProducto" class="block text-sm font-medium text-gray-600 mb-2">
                            Buscar producto
                        </label>

                        <input
                            type="search"
                            id="buscarProducto"
                            placeholder="Escribe el nombre del producto..."
                            class="w-full px-4 py-3 rounded-xl border border-pink-100 bg-[#fffaf8] outline-none focus:border-[#d98d9b] focus:ring-2 focus:ring-pink-100">
                    </div>

                    <button
                        type="button"
                        id="btnNuevoProducto"
                        class="bg-[#c77d89] hover:bg-[#ad6571] text-white font-semibold px-6 py-3 rounded-xl transition">
                        + Nuevo producto
                    </button>

                </div>

            </section>

            <!-- Tabla de productos -->
            <section class="bg-white rounded-2xl border border-pink-100 overflow-hidden">

                <div class="p-5 border-b border-pink-100">
                    <h3 class="font-semibold text-[#754b50] text-lg">
                        Productos registrados
                    </h3>

                    <p class="text-sm text-gray-400 mt-1">
                        Consulta y administra los productos de la pastelería.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-[#fff8f5] text-[#754b50]">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Producto</th>
                                <th class="px-5 py-4 font-semibold">Categoría</th>
                                <th class="px-5 py-4 font-semibold">Precio</th>
                                <th class="px-5 py-4 font-semibold">Estado</th>
                                <th class="px-5 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>

                        <tbody id="tablaProductos" class="divide-y divide-pink-50">

                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-gray-400">
                                    Cargando productos...
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </section>

            <!-- Ventana para registrar y editar productos -->
            <div
                id="modalProducto"
                class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">

                <div class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl shadow-xl p-6">

                    <div class="flex justify-between items-center mb-6">

                        <h3 id="tituloModal" class="text-xl font-semibold text-[#754b50]">
                            Nuevo producto
                        </h3>

                        <button
                            type="button"
                            id="btnCerrarModal"
                            class="text-gray-400 hover:text-red-500 text-2xl">
                            &times;
                        </button>

                    </div>

                    <form id="formProducto" class="space-y-4">

                        <input type="hidden" id="productoID">

                        <div>
                            <label for="nombre" class="block text-sm font-medium mb-2">
                                Nombre del producto
                            </label>

                            <input
                                type="text"
                                id="nombre"
                                maxlength="100"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-pink-100 outline-none focus:border-[#c77d89]"
                                placeholder="Ej. Torta de chocolate">
                        </div>

                        <div>
                            <label for="descripcion" class="block text-sm font-medium mb-2">
                                Descripción
                            </label>

                            <textarea
                                id="descripcion"
                                rows="3"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-pink-100 outline-none focus:border-[#c77d89]"
                                placeholder="Describe el producto..."></textarea>
                        </div>

                        <div>
                            <label for="categoria" class="block text-sm font-medium mb-2">
                                Categoría
                            </label>

                            <select
                                id="categoria"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-pink-100 outline-none focus:border-[#c77d89]">

                                <option value="">
                                    Selecciona una categoría
                                </option>

                            </select>
                        </div>

                        <div>
                            <label for="precio" class="block text-sm font-medium mb-2">
                                Precio (S/)
                            </label>

                            <input
                                type="number"
                                id="precio"
                                min="0.01"
                                step="0.01"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-pink-100 outline-none focus:border-[#c77d89]"
                                placeholder="Ej. 25.00">
                        </div>

                        <div>
                            <label for="estado" class="block text-sm font-medium mb-2">
                                Estado
                            </label>

                            <select
                                id="estado"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-pink-100 outline-none focus:border-[#c77d89]">

                                <option value="Disponible">Disponible</option>
                                <option value="No disponible">No disponible</option>

                            </select>
                        </div>

                        <div class="flex justify-end gap-3 pt-4">

                            <button
                                type="button"
                                id="btnCancelar"
                                class="px-5 py-3 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50">
                                Cancelar
                            </button>

                            <button
                                type="submit"
                                id="btnGuardarProducto"
                                class="px-5 py-3 rounded-xl bg-[#c77d89] hover:bg-[#ad6571] text-white font-semibold">
                                Guardar producto
                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <footer class="mt-10 text-xs text-gray-400">
                © <?php echo date('Y'); ?> Miluzka's Sweet Cakes. Todos los derechos reservados.
            </footer>

        </main>

    </div>

    <script src="js/productos.js"></script>

</body>

</html>
