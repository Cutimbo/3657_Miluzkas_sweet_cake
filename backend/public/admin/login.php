<?php
require_once dirname(__DIR__, 2) . '/app/helpers/auth.php';

// Si ya inició sesión, ingresar directamente al dashboard
if (verificarSesion()) {
    header('Location: dashboard.php');
    exit;
}
$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Miluzka's Sweet Cakes</title>
    <link rel="stylesheet" href="../../../src/output.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Pacifico&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-[#fff8f5] font-poppins flex items-center justify-center p-5">

    <main class="w-full max-w-md">

        <div class="bg-white rounded-3xl shadow-xl shadow-pink-100/60 p-8 sm:p-10">

            <div class="text-center mb-8">
                <img
                    src="../../../img/Logo.png"
                    alt="Miluzka's Sweet Cakes"
                    class="w-24 h-24 object-contain mx-auto mb-4"
                >

                <h1 class="font-pacifico text-3xl text-[#a65d68] mb-2">
                    ¡Bienvenido!
                </h1>

                <p class="text-sm text-gray-500">Panel administrativo</p>
                <p class="text-xs text-gray-400 mt-1">Miluzka's Sweet Cakes</p>
            </div>

            <?php if ($error === 'credenciales'): ?>
                <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl p-3 mb-5">
                    Usuario o contraseña incorrectos.
                </div>
            <?php elseif ($error === 'configuracion'): ?>
                <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl p-3 mb-5">
                    No se pudo completar el inicio de sesión. Verifica la configuración.
                </div>
            <?php endif; ?>

            <form action="autenticar.php" method="POST" class="space-y-5">

                <div>
                    <label for="usuario" class="block text-sm font-medium text-gray-700 mb-2">
                        Usuario
                    </label>

                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        required
                        autocomplete="username"
                        placeholder="Ingresa tu usuario"
                        class="w-full px-4 py-3 rounded-xl border border-pink-100 bg-[#fffaf8] text-gray-700 placeholder-gray-400 outline-none focus:border-[#d98d9b] focus:ring-2 focus:ring-pink-100 transition"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Ingresa tu contraseña"
                        class="w-full px-4 py-3 rounded-xl border border-pink-100 bg-[#fffaf8] text-gray-700 placeholder-gray-400 outline-none focus:border-[#d98d9b] focus:ring-2 focus:ring-pink-100 transition"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#c77d89] hover:bg-[#ad6571] text-white font-semibold py-3 rounded-xl transition duration-200 shadow-md shadow-pink-100"
                >
                    Iniciar sesión
                </button>

            </form>

            <div class="text-center mt-7">
                <a
                    href="../../../src/index.html"
                    class="text-sm text-[#a65d68] hover:text-[#824752] transition"
                >
                    Volver a la página principal
                </a>
            </div>

        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            © <?php echo date('Y'); ?> Miluzka's Sweet Cakes
        </p>

    </main>

</body>
</html>
