<?php
session_start();
include 'db.php';

// Si ya está logueado como admin, redirigir al panel
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_panel.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $contrasena = $_POST['contrasena'];

    if (empty($usuario) || empty($contrasena)) {
        $error = "⚠️ Usuario y contraseña son obligatorios.";
    } else {
        // Buscar en la tabla administrador
        $stmt = $conexion->prepare("SELECT * FROM administrador WHERE usuario = ? AND activo = 1");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows == 1) {
            $admin = $resultado->fetch_assoc();
            
            if (password_verify($contrasena, $admin['contrasena'])) {
                // Login exitoso
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_nombre'] = $admin['nombre'];
                $_SESSION['admin_apellido'] = $admin['apellido'];
                $_SESSION['admin_usuario'] = $admin['usuario'];
                $_SESSION['admin_rol'] = $admin['rol'];
                
                // Registrar en logs
                $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'N/A';
                $descripcion = "Inicio de sesión exitoso del administrador: " . $admin['nombre'] . " " . $admin['apellido'];
                $stmt = $conexion->prepare("INSERT INTO log_admin (admin_id, accion, descripcion, ip_address, fecha_accion) VALUES (?, 'login', ?, ?, NOW())");
                $stmt->bind_param("iss", $admin['id'], $descripcion, $ip_address);
                $stmt->execute();
                
                header("Location: admin_panel.php");
                exit;
            } else {
                $error = "❌ Contraseña incorrecta.";
            }
        } else {
            $error = "❌ Usuario no encontrado o inactivo.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-orange-100 to-yellow-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <div class="text-center mb-8">
            <i class="fas fa-shield-alt text-4xl text-orange-500 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-800">Acceso Administrativo</h2>
            <p class="text-gray-600 mt-2">PanExpress - Panel de Control</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div>
                <label for="usuario" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-user mr-2"></i>Usuario
                </label>
                <input type="text" id="usuario" name="usuario" 
                       value="<?php echo htmlspecialchars($_POST['usuario'] ?? ''); ?>"
                       required 
                       class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
            </div>

            <div>
                <label for="contrasena" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-lock mr-2"></i>Contraseña
                </label>
                <input type="password" id="contrasena" name="contrasena" 
                       required 
                       class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
            </div>

            <button type="submit" 
                    class="w-full bg-orange-500 text-white py-3 px-4 rounded-md hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition font-medium">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Iniciar Sesión
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                ¿Eres cliente? 
                <a href="index.php" class="text-orange-600 hover:text-orange-800 font-medium">Accede aquí</a>
            </p>
        </div>

        <div class="mt-6 p-4 bg-gray-50 rounded-md">
            <h4 class="font-medium text-gray-800 mb-2">Credenciales de prueba:</h4>
            <div class="text-sm text-gray-600 space-y-1">
                <p><strong>Super Admin:</strong> superadmin / admin123</p>
                <p><strong>Admin:</strong> admin / admin123</p>
            </div>
        </div>
    </div>
</body>
</html> 