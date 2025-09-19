<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cliente - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 237, 213, 0.5);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        .input-field {
            transition: all 0.3s ease;
            border: 1px solid #f3f4f6;
        }
        .input-field:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2);
        }
        .btn-primary {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="form-container rounded-2xl w-full max-w-md overflow-hidden">
        <!-- Header with Logo -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 text-center">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                <span class="text-orange-600 text-2xl font-bold">PE</span>
            </div>
            <h1 class="text-2xl font-bold text-white">Crea tu Cuenta</h1>
            <p class="text-white/90 text-sm mt-1">Únete a PanExpress y disfruta de los mejores buñuelos</p>
        </div>

        <div class="p-8">
            <?php
            session_start();
            if (isset($_SESSION['mensaje'])) {
                echo '<div class="mb-6 p-3 bg-red-50 text-red-700 rounded-lg text-sm flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    ' . htmlspecialchars($_SESSION['mensaje']) . '
                </div>';
                unset($_SESSION['mensaje']);
            }
            ?>

            <form action="registro_cliente.php" method="POST" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-orange-400"></i>
                            </div>
                            <input type="text" name="nombre" required 
                                class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Apellido</label>
                        <input type="text" name="apellido" required 
                            class="w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cédula</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-orange-400"></i>
                            </div>
                            <input type="text" name="cedula" required 
                                class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                                placeholder="Número de cédula">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-at text-orange-400"></i>
                            </div>
                            <input type="text" name="usuario" required
                                class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                                placeholder="tu_usuario" minlength="4" maxlength="20"
                                pattern="[A-Za-z0-9_]{4,20}"
                                title="Entre 4 y 20 caracteres, solo letras, números y _">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Nacimiento</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="far fa-calendar text-orange-400"></i>
                        </div>
                        <input type="date" name="fecha_nacimiento" required 
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 pt-3 pointer-events-none">
                            <i class="fas fa-map-marker-alt text-orange-400"></i>
                        </div>
                        <input type="text" name="direccion" required 
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="Tu dirección completa">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-orange-400"></i>
                        </div>
                        <input type="password" name="contrasena" required 
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="••••••••">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Mínimo 8 caracteres, incluyendo mayúsculas y números</p>
                </div>

                <button type="submit" class="w-full py-3 px-4 btn-primary text-white font-semibold rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                    Crear Cuenta
                </button>

                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">¿Ya tienes una cuenta?</span>
                    </div>
                </div>

                <a href="index.php" class="block w-full py-2.5 px-4 border border-orange-200 text-orange-600 font-medium rounded-lg hover:bg-orange-50 text-center transition duration-200">
                    Iniciar Sesión
                </a>
            </form>
        </div>
    </div>
</body>
</html>