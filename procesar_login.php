<?php
// Iniciar la sesión para manejar la autenticación
session_start();

// Incluir el archivo de conexión a la base de datos
include 'db.php';

// Inicializar el array para almacenar errores de inicio de sesión
$errores_login = [];

// Verificar si la solicitud es de tipo POST (envío del formulario)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiar y obtener los datos del formulario
    $usuario = trim($_POST['usuario']);
    $contrasena = $_POST['contrasena'];

    // Validaciones de los campos del formulario
    if (empty($usuario)) {
        $errores_login[] = "El nombre de usuario es obligatorio.";
    }
    if (empty($contrasena)) {
        $errores_login[] = "La contraseña es obligatoria.";
    }
    // Validar formato del nombre de usuario (4-20 caracteres alfanuméricos o guión bajo)
    if (!empty($usuario) && !preg_match('/^[A-Za-z0-9_]{4,20}$/', $usuario)) {
        $errores_login[] = "El nombre de usuario debe tener entre 4 y 20 caracteres alfanuméricos o guión bajo.";
    }

    // Si hay errores de validación, redirigir de vuelta al formulario
    if (!empty($errores_login)) {
        $_SESSION['errores_login'] = $errores_login;
        $_SESSION['usuario_ingresado'] = $usuario; // Mantener el nombre de usuario ingresado
        header("Location: index.php");
        exit;
    }


    // Primero, verificar si es un administrador
    $stmt = $conexion->prepare("SELECT * FROM administrador WHERE usuario = ? AND activo = 1");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($admin = $result->fetch_assoc()) {
        // Verificar la contraseña usando password_verify para hashes seguros
        if (password_verify($contrasena, $admin['contrasena'])) {
            // Iniciar sesión de administrador exitoso
            // Almacenar datos del administrador en la sesión
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nombre'] = $admin['nombre'];
            $_SESSION['admin_apellido'] = $admin['apellido'];
            $_SESSION['admin_rol'] = $admin['rol'];
            $_SESSION['admin_usuario'] = $admin['usuario'];
            
            // Redirigir al panel de administración
            header("Location: admin_panel.php");
            exit;
        } else {
            // Contraseña incorrecta para administrador
            $errores_login[] = "Contraseña incorrecta.";
        }
    } else {
        // Si no es administrador, verificar si es un cliente
        $stmt = $conexion->prepare("SELECT * FROM cliente WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($cliente = $result->fetch_assoc()) {
            // Verificar la contraseña del cliente
            if (password_verify($contrasena, $cliente['contrasena'])) {
                // Iniciar sesión de cliente exitoso
                // Almacenar datos del cliente en la sesión
                $_SESSION['cliente_id'] = $cliente['cod_cliente'];
                $_SESSION['nombre'] = $cliente['nombre'];
                $_SESSION['usuario'] = $cliente['usuario'];
                
                // Redirigir a la página principal
                header("Location: index.php");
                exit;
            } else {
                // Contraseña incorrecta para cliente
                $errores_login[] = "Contraseña incorrecta.";
            }
        } else {
            // Usuario no encontrado ni en administradores ni en clientes
            $errores_login[] = "El usuario no existe.";
        }
    }
    // Si llegamos aquí, hubo un error en la autenticación
    // Guardar los errores y el nombre de usuario en la sesión para mostrarlos en el formulario
    $_SESSION['errores_login'] = $errores_login;
    $_SESSION['usuario_ingresado'] = $usuario;
    
    // Redirigir de vuelta al formulario de inicio de sesión
    header("Location: index.php");
    exit;
}
