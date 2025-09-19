<?php
// Verificar si está logueado como administrador
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Incluir la conexión a la base de datos
require_once 'db.php';

// Obtener el ID del cliente a editar
$clienteId = $_GET['id'] ?? null;

if (!$clienteId || !is_numeric($clienteId)) {
    header("Location: admin_clientes.php?error=ID de cliente no válido");
    exit;
}

// Obtener los datos del cliente
$stmt = $conexion->prepare("SELECT * FROM cliente WHERE cod_cliente = ?");
$stmt->bind_param("i", $clienteId);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();

if (!$cliente) {
    header("Location: admin_clientes.php?error=Cliente no encontrado");
    exit;
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y limpiar los datos
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $cedula = trim($_POST['cedula'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $estado = isset($_POST['estado']) ? 1 : 0;

    // Validaciones básicas
    $errores = [];
    if (empty($nombre)) $errores[] = "El nombre es obligatorio";
    if (empty($apellido)) $errores[] = "El apellido es obligatorio";
    if (empty($cedula)) $errores[] = "La cédula es obligatoria";

    if (empty($errores)) {
        try {
            $stmt = $conexion->prepare("UPDATE cliente SET nombre = ?, apellido = ?, cedula = ?, telefono = ?, direccion = ?, estado = ? WHERE cod_cliente = ?");
            $stmt->bind_param("sssssii", $nombre, $apellido, $cedula, $telefono, $direccion, $estado, $clienteId);
            
            if ($stmt->execute()) {
                header("Location: admin_clientes.php?mensaje=Cliente actualizado correctamente");
                exit;
            } else {
                $errores[] = "Error al actualizar el cliente: " . $conexion->error;
            }
        } catch (Exception $e) {
            $errores[] = "Error en la base de datos: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-user-edit text-2xl text-orange-500 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Editar Cliente</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="admin_clientes.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-arrow-left mr-2"></i>Volver
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <?php if (!empty($errores)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <h4 class="font-bold">Error:</h4>
                <ul class="list-disc list-inside">
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <form method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" 
                               class="w-full p-2 border border-gray-300 rounded-md" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Apellido *</label>
                        <input type="text" name="apellido" value="<?php echo htmlspecialchars($cliente['apellido']); ?>" 
                               class="w-full p-2 border border-gray-300 rounded-md" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cédula *</label>
                        <input type="text" name="cedula" value="<?php echo htmlspecialchars($cliente['cedula']); ?>" 
                               class="w-full p-2 border border-gray-300 rounded-md" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                        <input type="tel" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono'] ?? ''); ?>" 
                               class="w-full p-2 border border-gray-300 rounded-md">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                        <input type="text" name="direccion" value="<?php echo htmlspecialchars($cliente['direccion']); ?>" 
                               class="w-full p-2 border border-gray-300 rounded-md">
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="estado" id="estado" 
                               class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded"
                               <?php echo ($cliente['estado'] ?? 1) == 1 ? 'checked' : ''; ?>>
                        <label for="estado" class="ml-2 block text-sm text-gray-700">
                            Cliente Activo
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="admin_clientes.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md">
                        <i class="fas fa-save mr-2"></i>Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
