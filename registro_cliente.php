<?php
// Iniciar la sesión para manejar mensajes y autenticación
session_start();

// Configuración para mostrar errores (solo para desarrollo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluir el archivo de conexión a la base de datos
include 'db.php';

// Inicializar array para almacenar errores de validación
$errores_mostrar = [];

// Verificar si el formulario fue enviado por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiar y obtener los datos del formulario
    $nombre = htmlspecialchars(trim($_POST["nombre"]));
    $apellido = htmlspecialchars(trim($_POST["apellido"]));
    $cedula = trim($_POST["cedula"]);
    $fecha_nacimiento = $_POST["fecha_nacimiento"];
    $direccion = htmlspecialchars(trim($_POST["direccion"]));
    $telefono = trim($_POST["telefono"] ?? '');
    $contrasena = $_POST["contrasena"];
    $usuario = trim($_POST["usuario"]);

    // Inicializar array para almacenar errores de validación
    $errores = [];

    // ===== VALIDACIONES DE CAMPOS OBLIGATORIOS =====
    
    // Validar que los campos obligatorios no estén vacíos
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio.";
    }
    if (empty($apellido)) {
        $errores[] = "El apellido es obligatorio.";
    }
    if (empty($cedula)) {
        $errores[] = "La cédula es obligatoria.";
    }
    if (empty($fecha_nacimiento)) {
        $errores[] = "La fecha de nacimiento es obligatoria.";
    }
    if (empty($direccion)) {
        $errores[] = "La dirección es obligatoria.";
    }
    if (empty($contrasena)) {
        $errores[] = "La contraseña es obligatoria.";
    }
    if (empty($usuario)) {
        $errores[] = "El usuario es obligatorio.";
    } elseif (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $usuario)) {
        $errores[] = "El usuario debe tener entre 4 y 20 caracteres alfanuméricos o guion bajo.";
    } else {
        // Verificar si el usuario ya existe en la tabla de clientes
        $stmt = $conexion->prepare("SELECT 1 FROM cliente WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errores[] = "Ese usuario ya está registrado.";
        }
        
        // Verificar si el usuario ya existe en la tabla de administradores
        $stmt = $conexion->prepare("SELECT 1 FROM administrador WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errores[] = "Ese usuario ya está registrado como administrador.";
        }
    }

    
    // ===== VALIDACIONES DE FORMATO =====
    
    // Validar formato del nombre (solo letras y espacios, incluyendo acentos)
    if (!empty($nombre) && !preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $nombre)) {
        $errores[] = "El nombre solo puede contener letras y espacios.";
    }
    // Validar formato del apellido (solo letras y espacios, incluyendo acentos)
    if (!empty($apellido) && !preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $apellido)) {
        $errores[] = "El apellido solo puede contener letras y espacios.";
    }

    
    // Validar formato de cédula (10 dígitos numéricos)
    if (!empty($cedula) && !preg_match("/^[0-9]{10}$/", $cedula)) {
        $errores[] = "La cédula debe tener exactamente 10 dígitos numéricos.";
    }

    // Validar formato de teléfono (10 dígitos numéricos)
    if (!empty($telefono) && !preg_match("/^[0-9]{10}$/", $telefono)) {
        $errores[] = "El teléfono debe tener exactamente 10 dígitos numéricos.";
    }

    
    // Validaciones de fecha de nacimiento
    if (!empty($fecha_nacimiento)) {
        $fecha_actual = new DateTime();
        $fecha_nac = new DateTime($fecha_nacimiento);
        $edad = $fecha_actual->diff($fecha_nac)->y;
        
        // Verificar edad mínima (18 años)
        if ($edad < 18) {
            $errores[] = "Debes ser mayor de 18 años para registrarte.";
        }
        // Verificar edad máxima razonable
        if ($edad > 100) {
            $errores[] = "La fecha de nacimiento no parece válida.";
        }
        // Verificar que la fecha no sea futura
        if ($fecha_nac > $fecha_actual) {
            $errores[] = "La fecha de nacimiento no puede ser futura.";
        }
    }


    // ===== VALIDACIONES DE CONTRASEÑA =====
    if (!empty($contrasena)) {
        // Longitud mínima de 8 caracteres
        if (strlen($contrasena) < 8) {
            $errores[] = "La contraseña debe tener al menos 8 caracteres.";
        }
        // Debe contener al menos una letra
        if (!preg_match("/[A-Za-z]/", $contrasena)) {
            $errores[] = "La contraseña debe contener al menos una letra.";
        }
        // Debe contener al menos un número
        if (!preg_match("/[0-9]/", $contrasena)) {
            $errores[] = "La contraseña debe contener al menos un número.";
        }
        // Debe contener al menos un carácter especial
        if (!preg_match("/[@$!%*?&]/", $contrasena)) {
            $errores[] = "La contraseña debe contener al menos un carácter especial (@$!%*?&).";
        }
    }

    // ===== MANEJO DE ERRORES =====
    // Si hay errores de validación, guardarlos para mostrar al usuario
    if (!empty($errores)) {
        $errores_mostrar = $errores;
        // Mantener los datos del formulario para no perder lo que el usuario ya ingresó
        $datos_formulario = [
            'nombre' => $nombre,
            'apellido' => $apellido,
            'cedula' => $cedula,
            'fecha_nacimiento' => $fecha_nacimiento,
            'direccion' => $direccion,
            'telefono' => $telefono,
            'usuario' => $usuario
        ];
    } else {
        // Si no hay errores, proceder con el registro
        // ===== REGISTRO DEL CLIENTE =====
        // Hashear la contraseña antes de guardarla en la base de datos
        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
        
        // Preparar la consulta SQL para insertar el nuevo cliente
        $stmt = $conexion->prepare("INSERT INTO cliente (nombre, apellido, usuario, cedula, fecha_nacimiento, direccion, telefono, contrasena) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $nombre, $apellido, $usuario, $cedula, $fecha_nacimiento, $direccion, $telefono, $contrasena_hash);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            // Si el registro es exitoso, establecer las variables de sesión
            $_SESSION['cliente_id'] = $stmt->insert_id; // ID generado automáticamente
            $_SESSION['nombre'] = $nombre;
            
            // Establecer mensaje de éxito y redirigir al inicio
            $_SESSION['mensaje_exito'] = "¡Registro exitoso! Bienvenido a PanExpress.";
            header("Location: index.php");
            exit;
        } else {
            // Si hay un error en la base de datos, mostrar el mensaje de error
            $errores_mostrar = ["Error al registrar: " . htmlspecialchars($stmt->error)];
            
            // Mantener los datos del formulario para no perder lo que el usuario ya ingresó
            $datos_formulario = [
                'nombre' => $nombre,
                'apellido' => $apellido,
                'cedula' => $cedula,
                'fecha_nacimiento' => $fecha_nacimiento,
                'direccion' => $direccion,
                'usuario' => $usuario
            ];
        }
    }
}

// Inicializar array de datos del formulario si no existe
// Esto evita advertencias de variables no definidas en el formulario
if (!isset($datos_formulario)) {
    $datos_formulario = [
        'nombre' => '',
        'apellido' => '',
        'cedula' => '',
        'fecha_nacimiento' => '',
        'direccion' => '',
        'telefono' => '',
        'usuario' => ''
    ];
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
        .error-message {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen bg-orange-100">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-yellow-800">Registro de Cliente</h2>

        <?php
        // Mostrar errores si existen
        if (!empty($errores_mostrar)) {
            echo '<div class="error-message bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 shadow-sm">';
            echo '<div class="flex items-center mb-2">';
            echo '<svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">';
            echo '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>';
            echo '</svg>';
            echo '<span class="font-semibold">Errores de validación:</span>';
            echo '</div>';
            echo '<ul class="list-disc list-inside space-y-1">';
            foreach ($errores_mostrar as $error) {
                echo '<li class="text-sm">' . htmlspecialchars($error) . '</li>';
            }
            echo '</ul>';
            echo '</div>';
        }
        ?>

        <?php
        if (isset($_SESSION['mensaje'])) {
            echo '<div class="mb-6 p-3 bg-red-50 text-red-700 rounded-lg text-sm flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                ' . htmlspecialchars($_SESSION['mensaje']) . '
            </div>';
            unset($_SESSION['mensaje']);
        } else if (!empty($errores_mostrar)) {
            echo '<div class="mb-6 p-3 bg-red-50 text-red-700 rounded-lg text-sm">';
            echo '<ul class="list-disc pl-5 space-y-1">';
            foreach ($errores_mostrar as $error) {
                echo '<li>' . htmlspecialchars($error) . '</li>';
            }
            echo '</ul></div>';
        }
        ?>

        <form action="registro_cliente.php" method="POST" class="space-y-5" id="registroForm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-orange-400"></i>
                        </div>
                        <input type="text" name="nombre" required 
                            value="<?php echo htmlspecialchars($datos_formulario['nombre'] ?? ''); ?>"
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="Tu nombre">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Apellido</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-orange-400"></i>
                        </div>
                        <input type="text" name="apellido" required 
                            value="<?php echo htmlspecialchars($datos_formulario['apellido'] ?? ''); ?>"
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="Tu apellido">
                    </div>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cédula</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-id-card text-orange-400"></i>
                        </div>
                        <input type="text" name="cedula" required 
                            value="<?php echo htmlspecialchars($datos_formulario['cedula'] ?? ''); ?>"
                            pattern="[0-9]{10}" maxlength="10" 
                            title="Debe tener exactamente 10 números" 
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="1234567890">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Ingresa exactamente 10 dígitos numéricos</p>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Nacimiento</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-alt text-orange-400"></i>
                        </div>
                        <input type="date" name="fecha_nacimiento" required 
                            value="<?php echo htmlspecialchars($datos_formulario['fecha_nacimiento'] ?? ''); ?>"
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="Fecha de nacimiento">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Debes ser mayor de 18 años</p>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-map-marker-alt text-orange-400"></i>
                        </div>
                        <input type="text" name="direccion" required 
                            value="<?php echo htmlspecialchars($datos_formulario['direccion'] ?? ''); ?>"
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="Tu dirección completa">
                    </div>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-phone-alt text-orange-400"></i>
                        </div>
                        <input type="tel" name="telefono" 
                            value="<?php echo htmlspecialchars($datos_formulario['telefono'] ?? ''); ?>"
                            pattern="[0-9]{10}" maxlength="10" 
                            title="Debe tener exactamente 10 números" 
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="0991234567">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Opcional - Ingresa 10 dígitos numéricos</p>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user-circle text-orange-400"></i>
                        </div>
                        <input type="text" name="usuario" required 
                            value="<?php echo htmlspecialchars($datos_formulario['usuario'] ?? ''); ?>"
                            pattern="[A-Za-z0-9_]{4,20}" maxlength="20" minlength="4"
                            title="Debe tener entre 4 y 20 caracteres alfanuméricos o guion bajo" 
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="Elige un nombre de usuario">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Entre 4 y 20 caracteres, solo letras, números y _</p>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-orange-400"></i>
                        </div>
                        <input type="password" name="contrasena" required 
                            minlength="8" 
                            class="pl-10 w-full px-4 py-2.5 rounded-lg border input-field focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="Crea una contraseña segura">
                    </div>
                    <div class="text-xs text-gray-600 mt-2 p-2 bg-gray-50 rounded">
                        <p class="font-medium mb-1">La contraseña debe contener:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Mínimo 8 caracteres</li>
                            <li>Al menos una letra</li>
                            <li>Al menos un número</li>
                            <li>Al menos un carácter especial (@$!%*?&)</li>
                        </ul>
                    </div>
            </div>
            
            <div>
                <label for="cedula" class="block text-sm font-medium text-gray-700 mb-1">Cédula </label>
                <input type="text" id="cedula" name="cedula" placeholder="1234567890" 
                       value="<?php echo htmlspecialchars($datos_formulario['cedula'] ?? ''); ?>"
                       pattern="[0-9]{10}" maxlength="10" 
                       title="Debe tener exactamente 10 números" 
                       required class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition duration-200">
                <p class="text-xs text-gray-500 mt-1">Ingresa exactamente 10 dígitos numéricos</p>
            </div>
            
            <div>
                <label for="fecha_nacimiento" class="block text-sm font-medium text-gray-700 mb-1">Fecha de Nacimiento </label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" 
                       title="Debe tener exactamente 10 dígitos numéricos" 
                       class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition duration-200">
                <p class="text-xs text-gray-500 mt-1">Opcional - Ingresa 10 dígitos numéricos</p>
            </div>
            
            <div>
                <label for="usuario" class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
                <input type="text" id="usuario" name="usuario" placeholder="Elige un nombre de usuario" 
                       value="<?php echo htmlspecialchars($datos_formulario['usuario'] ?? ''); ?>"
                       pattern="[A-Za-z0-9_]{4,20}" maxlength="20" minlength="4"
                       title="Debe tener entre 4 y 20 caracteres alfanuméricos o guion bajo" 
                       required class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition duration-200">
                <p class="text-xs text-gray-500 mt-1">Entre 4 y 20 caracteres, solo letras, números y _</p>
            </div>
            
            <div>
                <label for="contrasena" class="block text-sm font-medium text-gray-700 mb-1">Contraseña </label>
                <input type="password" id="contrasena" name="contrasena" placeholder="Crea una contraseña segura" 
                       minlength="8" required 
                       class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition duration-200">
                <div class="text-xs text-gray-600 mt-2 p-2 bg-gray-50 rounded">
                    <p class="font-medium mb-1">La contraseña debe contener:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Mínimo 8 caracteres</li>
                        <li>Al menos una letra</li>
                        <li>Al menos un número</li>
                        <li>Al menos un carácter especial (@$!%*?&)</li>
                    </ul>
                </div>
            </div>

            <button type="submit" class="w-full bg-yellow-500 text-white py-3 px-4 rounded-md hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition duration-200 font-medium">
                <span class="flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Registrarse
                </span>
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            ¿Ya tienes cuenta? 
            <a href="index.php" class="text-blue-600 underline hover:text-blue-800 font-medium">Inicia sesión aquí</a>
        </p>
    </div>

    <script>
        // Validación del lado del cliente
        document.getElementById('registroForm').addEventListener('submit', function(e) {
            const cedula = document.querySelector('input[name="cedula"]').value;
            const contrasena = document.querySelector('input[name="contrasena"]').value;
            const fechaNac = document.querySelector('input[name="fecha_nacimiento"]').value;
            const usuario = document.querySelector('input[name="usuario"]').value;
            
            let errores = [];
            
            // Validar cédula
            if (!/^[0-9]{10}$/.test(cedula)) {
                errores.push('La cédula debe tener exactamente 10 dígitos numéricos.');
            }
            
            // Validar contraseña
            if (contrasena.length < 8) {
                errores.push('La contraseña debe tener al menos 8 caracteres.');
            }
            if (!/[A-Za-z]/.test(contrasena)) {
                errores.push('La contraseña debe contener al menos una letra.');
            }
            if (!/[0-9]/.test(contrasena)) {
                errores.push('La contraseña debe contener al menos un número.');
            }
            if (!/[@$!%*?&]/.test(contrasena)) {
                errores.push('La contraseña debe contener al menos un carácter especial (@$!%*?&).');
            }

            // Validar usuario
            if (usuario.length < 4 || usuario.length > 20) {
                errores.push('El usuario debe tener entre 4 y 20 caracteres.');
            }
            if (!/^[A-Za-z0-9_]+$/.test(usuario)) {
                errores.push('El usuario solo puede contener letras, números y guiones bajos.');
            }
            
            // Validar fecha de nacimiento
            if (fechaNac) {
                const fechaActual = new Date();
                const fechaNacimiento = new Date(fechaNac);
                const edad = fechaActual.getFullYear() - fechaNacimiento.getFullYear();
                
                if (edad < 18) {
                    errores.push('Debes ser mayor de 18 años para registrarte.');
                }
                if (fechaNacimiento > fechaActual) {
                    errores.push('La fecha de nacimiento no puede ser futura.');
                }
            }
            
            if (errores.length > 0) {
                e.preventDefault();
                
                // Crear mensaje de error visual
                let mensaje = 'Errores de validación:\n\n';
                errores.forEach((error, index) => {
                    mensaje += `${index + 1}. ${error}\n`;
                });
                
                alert(mensaje);
                
                // Agregar efecto shake al formulario
                const form = document.getElementById('registroForm');
                form.classList.add('shake');
                setTimeout(() => {
                    form.classList.remove('shake');
                }, 500);
            }
        });

        // Validación en tiempo real para la cédula
        document.getElementById('cedula').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
        });

        // Validación en tiempo real para el usuario
        document.getElementById('usuario').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^A-Za-z0-9_]/g, ''); // Solo letras, números y guiones bajos
            if (this.value.length > 20) {
                this.value = this.value.slice(0, 20);
            }
        });
    </script>
</body>
</html>
