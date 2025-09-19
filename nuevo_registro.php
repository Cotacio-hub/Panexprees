<?php
session_start();
include 'db.php';

// Inicializar array para almacenar errores de validación
$errores_mostrar = [];
$datos_formulario = [
    'nombre' => '',
    'apellido' => '',
    'cedula' => '',
    'fecha_nacimiento' => '',
    'direccion' => '',
    'telefono' => '',
    'usuario' => ''
];

// Verificar si el formulario fue enviado por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiar y obtener los datos del formulario
    $datos_formulario = [
        'nombre' => htmlspecialchars(trim($_POST["nombre"] ?? '')),
        'apellido' => htmlspecialchars(trim($_POST["apellido"] ?? '')),
        'cedula' => trim($_POST["cedula"] ?? ''),
        'fecha_nacimiento' => $_POST["fecha_nacimiento"] ?? '',
        'direccion' => htmlspecialchars(trim($_POST["direccion"] ?? '')),
        'telefono' => trim($_POST["telefono"] ?? ''),
        'usuario' => trim($_POST["usuario"] ?? ''),
        'contrasena' => $_POST["contrasena"] ?? ''
    ];

    // Validaciones
    $errores = [];

    // Validar campos obligatorios
    $campos_requeridos = [
        'nombre' => 'El nombre es obligatorio',
        'apellido' => 'El apellido es obligatorio',
        'cedula' => 'La cédula es obligatoria',
        'fecha_nacimiento' => 'La fecha de nacimiento es obligatoria',
        'direccion' => 'La dirección es obligatoria',
        'usuario' => 'El usuario es obligatorio',
        'contrasena' => 'La contraseña es obligatoria'
    ];

    foreach ($campos_requeridos as $campo => $mensaje) {
        if (empty($datos_formulario[$campo])) {
            $errores[] = $mensaje;
        }
    }

    // Validar formato de cédula (10 dígitos)
    if (!empty($datos_formulario['cedula']) && !preg_match("/^[0-9]{10}$/", $datos_formulario['cedula'])) {
        $errores[] = "La cédula debe tener exactamente 10 dígitos numéricos.";
    }

    // Validar formato de teléfono (opcional, pero si se ingresa debe ser válido)
    if (!empty($datos_formulario['telefono']) && !preg_match("/^[0-9]{10}$/", $datos_formulario['telefono'])) {
        $errores[] = "El teléfono debe tener exactamente 10 dígitos numéricos.";
    }

    // Validar formato de usuario
    if (!empty($datos_formulario['usuario'])) {
        if (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $datos_formulario['usuario'])) {
            $errores[] = "El usuario debe tener entre 4 y 20 caracteres alfanuméricos o guion bajo.";
        } else {
            // Verificar si el usuario ya existe
            $stmt = $conexion->prepare("SELECT 1 FROM cliente WHERE usuario = ?");
            $stmt->bind_param("s", $datos_formulario['usuario']);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $errores[] = "El nombre de usuario ya está en uso.";
            }
        }
    }

    // Validar contraseña
    if (!empty($datos_formulario['contrasena']) && strlen($datos_formulario['contrasena']) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres.";
    }

    // Si no hay errores, proceder con el registro
    if (empty($errores)) {
        $hashed_password = password_hash($datos_formulario['contrasena'], PASSWORD_DEFAULT);
        
        $stmt = $conexion->prepare("INSERT INTO cliente (nombre, apellido, cedula, fecha_nacimiento, direccion, telefono, usuario, contrasena) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", 
            $datos_formulario['nombre'],
            $datos_formulario['apellido'],
            $datos_formulario['cedula'],
            $datos_formulario['fecha_nacimiento'],
            $datos_formulario['direccion'],
            $datos_formulario['telefono'],
            $datos_formulario['usuario'],
            $hashed_password
        );
        
        if ($stmt->execute()) {
            $_SESSION['mensaje_exito'] = "¡Registro exitoso! Por favor inicia sesión.";
            header("Location: index.php");
            exit();
        } else {
            $errores[] = "Error al registrar el usuario. Por favor intenta nuevamente.";
        }
    } else {
        $errores_mostrar = $errores;
    }
}
?>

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
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 237, 213, 0.5);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            width: 100%;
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
    <div class="form-container rounded-2xl w-full max-w-3xl overflow-hidden">
        <!-- Header with Logo -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 text-center">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                <span class="text-orange-600 text-2xl font-bold">PE</span>
            </div>
            <h1 class="text-2xl font-bold text-white">Crea tu Cuenta</h1>
            <p class="text-white/90 text-sm mt-1">Únete a PanExpress y disfruta de los mejores buñuelos</p>
        </div>

        <div class="p-8 w-full">
            <?php if (!empty($errores_mostrar)): ?>
                <div class="mb-6 p-3 bg-red-50 text-red-700 rounded-lg text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        <?php foreach ($errores_mostrar as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="nuevo_registro.php" method="POST" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Nombre -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Nombre</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-orange-400 text-sm"></i>
                            </div>
                            <input type="text" name="nombre" required 
                                value="<?php echo htmlspecialchars($datos_formulario['nombre']); ?>"
                                class="text-sm pl-9 w-full px-3 py-2 rounded-lg border input-field focus:outline-none focus:ring-1 focus:ring-orange-200"
                                placeholder="Tu nombre">
                        </div>
                    </div>

                    <!-- Apellido -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Apellido</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-orange-400 text-sm"></i>
                            </div>
                            <input type="text" name="apellido" required 
                                value="<?php echo htmlspecialchars($datos_formulario['apellido']); ?>"
                                class="text-sm pl-9 w-full px-3 py-2 rounded-lg border input-field focus:outline-none focus:ring-1 focus:ring-orange-200"
                                placeholder="Tu apellido">
                        </div>
                    </div>

                    <!-- Cédula -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Cédula</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-orange-400 text-sm"></i>
                            </div>
                            <input type="text" name="cedula" required 
                                value="<?php echo htmlspecialchars($datos_formulario['cedula']); ?>"
                                pattern="[0-9]{10}" maxlength="10"
                                title="Debe contener exactamente 10 dígitos"
                                class="text-sm pl-9 w-full px-3 py-2 rounded-lg border input-field focus:outline-none focus:ring-1 focus:ring-orange-200"
                                placeholder="1234567890">
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">10 dígitos</p>
                    </div>

                    <!-- Fecha de Nacimiento -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Fecha Nac.</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="far fa-calendar text-orange-400 text-sm"></i>
                            </div>
                            <input type="date" name="fecha_nacimiento" required 
                                value="<?php echo htmlspecialchars($datos_formulario['fecha_nacimiento']); ?>"
                                class="text-sm pl-9 w-full px-3 py-2 rounded-lg border input-field focus:outline-none focus:ring-1 focus:ring-orange-200">
                        </div>
                    </div>
                </div>

                <!-- Segunda fila de campos -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Dirección -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Dirección</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 pt-3 pointer-events-none">
                                <i class="fas fa-map-marker-alt text-orange-400 text-sm"></i>
                            </div>
                            <input type="text" name="direccion" required 
                                value="<?php echo htmlspecialchars($datos_formulario['direccion']); ?>"
                                class="text-sm pl-9 w-full px-3 py-2 rounded-lg border input-field focus:outline-none focus:ring-1 focus:ring-orange-200"
                                placeholder="Dirección completa">
                        </div>
                    </div>

                    <!-- Teléfono -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Teléfono</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-orange-400 text-sm"></i>
                            </div>
                            <input type="tel" name="telefono" 
                                value="<?php echo htmlspecialchars($datos_formulario['telefono']); ?>"
                                pattern="[0-9]{10}" maxlength="10"
                                title="10 dígitos"
                                class="text-sm pl-9 w-full px-3 py-2 rounded-lg border input-field focus:outline-none focus:ring-1 focus:ring-orange-200"
                                placeholder="0987654321">
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">Opcional - 10 dígitos</p>
                    </div>

                    <!-- Usuario -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Usuario</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-circle text-orange-400 text-sm"></i>
                            </div>
                            <input type="text" name="usuario" required 
                                value="<?php echo htmlspecialchars($datos_formulario['usuario']); ?>"
                                pattern="[A-Za-z0-9_]+" minlength="4" maxlength="20"
                                title="Solo letras, números y _"
                                class="text-sm pl-9 w-full px-3 py-2 rounded-lg border input-field focus:outline-none focus:ring-1 focus:ring-orange-200"
                                placeholder="nombre_usuario">
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">4-20 caracteres (a-z, 0-9, _)</p>
                    </div>

                    <!-- Contraseña -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Contraseña</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-orange-400 text-sm"></i>
                            </div>
                            <input type="password" name="contrasena" required 
                                minlength="8"
                                class="text-sm pl-9 w-full px-3 py-2 rounded-lg border input-field focus:outline-none focus:ring-1 focus:ring-orange-200"
                                placeholder="Crea tu contraseña">
                        </div>
                        <div class="text-xs text-gray-600 mt-1 p-2 bg-gray-50 rounded">
                            <p class="font-medium text-gray-700 mb-1">Requisitos:</p>
                            <ul class="text-xs space-y-0.5">
                                <li class="flex items-center">
                                    <i class="fas fa-check text-green-500 mr-1 text-xs"></i>
                                    Mínimo 8 caracteres
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-green-500 mr-1 text-xs"></i>
                                    Al menos 1 mayúscula
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-green-500 mr-1 text-xs"></i>
                                    Al menos 1 número
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-green-500 mr-1 text-xs"></i>
                                    Al menos 1 carácter especial
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 px-4 bg-orange-600 text-white font-semibold rounded-lg hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition duration-200">
                    Crear Cuenta
                </button>

                <div class="text-center text-sm text-gray-600 mt-4">
                    ¿Ya tienes una cuenta? 
                    <a href="index.php" class="text-orange-600 hover:text-orange-800 font-medium">Inicia sesión aquí</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
