<?php
require_once dirname(__DIR__, 2) . '/app/helpers/auth.php';

// Proteger el dashboard: requiere una sesión activa
requerirSesion();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administrativo | Miluzka's Sweet Cakes</title>
    <link rel="stylesheet" href="../../../src/output.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Pacifico&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-[#fff8f5] font-poppins text-gray-700">

    <div class="min-h-screen flex">

        <!-- Menú lateral -->
        <aside class="w-64 bg-white border-r border-pink-100 flex flex-col">

            <div class="px-6 py-7 text-center border-b border-pink-100">
                <img
                    src="../../../img/Logo.png"
                    alt="Miluzka's Sweet Cakes"
                    class="w-16 h-16 object-contain mx-auto mb-3"
                >

                <h1 class="font-pacifico text-xl text-[#a65d68]">
                    Miluzka's Sweet Cakes
                </h1>

                <p class="text-xs text-gray-400 mt-2">
                    Panel administrativo
                </p>
            </div>

            <nav class="flex-1 p-4 space-y-2">

                <a
                    href="dashboard.php"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#fce9ec] text-[#a65d68] font-semibold"
                >
                    <span>⌂</span>
                    Inicio
                </a>

                <a
                    href="productos.php"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-[#fff1f2] hover:text-[#a65d68] transition"
                >
                    <span>▧</span>
                    Productos
                </a>

                <a
                    href="pedidos.php"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-[#fff1f2] hover:text-[#a65d68] transition"
                >
                    <span>▤</span>
                    Pedidos
                </a>

            </nav>

            <div class="p-4 border-t border-pink-100">
                <a
                    href="logout.php"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 transition"
                >
                    <span>↪</span>
                    Cerrar sesión
                </a>
            </div>

        </aside>

        <!-- Contenido principal -->
        <main class="flex-1 p-6 sm:p-10">

            <header class="mb-10">
                <p class="text-sm text-[#c77d89] font-medium mb-2">
                    PANEL DE CONTROL
                </p>

                <h2 class="text-2xl sm:text-3xl font-semibold text-[#754b50]">
                    ¡Bienvenido al panel administrativo!
                </h2>

                <p class="text-gray-500 mt-3">
                    Desde aquí podrás administrar los productos y pedidos de tu pastelería.
                </p>
            </header>

            <section class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <a
                    href="productos.php"
                    class="bg-white rounded-2xl border border-pink-100 p-7 hover:shadow-lg hover:shadow-pink-100/50 hover:-translate-y-1 transition duration-200"
                >
                    <div class="w-12 h-12 rounded-xl bg-[#fce9ec] flex items-center justify-center text-2xl mb-5">
                        🧁
                    </div>

                    <h3 class="text-lg font-semibold text-[#754b50]">
                        Gestionar productos
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Registrar, consultar, modificar y eliminar los productos de la pastelería.
                    </p>

                    <p class="text-sm font-semibold text-[#c77d89] mt-5">
                        Administrar productos →
                    </p>
                </a>

                <a
                    href="pedidos.php"
                    class="bg-white rounded-2xl border border-pink-100 p-7 hover:shadow-lg hover:shadow-pink-100/50 hover:-translate-y-1 transition duration-200"
                >
                    <div class="w-12 h-12 rounded-xl bg-[#fce9ec] flex items-center justify-center text-2xl mb-5">
                        📋
                    </div>

                    <h3 class="text-lg font-semibold text-[#754b50]">
                        Gestionar pedidos
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Consultar y realizar el seguimiento de los pedidos registrados.
                    </p>

                    <p class="text-sm font-semibold text-[#c77d89] mt-5">
                        Administrar pedidos →
                    </p>
                </a>

            </section>

            <footer class="mt-12 text-xs text-gray-400">
                © <?php echo date('Y'); ?> Miluzka's Sweet Cakes. Todos los derechos reservados.
            </footer>

        </main>

    </div>

</body>
</html>
