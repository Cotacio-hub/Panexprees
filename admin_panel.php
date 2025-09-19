<?php
session_start();
include 'db.php';

// Verificar si está logueado como administrador
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Obtener estadísticas básicas
$stats = [];

// Total de clientes
$stmt = $conexion->prepare("SELECT COUNT(*) as total FROM cliente WHERE rol = 'cliente'");
$stmt->execute();
$result = $stmt->get_result();
$stats['clientes'] = $result->fetch_assoc()['total'];

// Total de pedidos
$stmt = $conexion->prepare("SELECT COUNT(*) as total FROM pedido");
$stmt->execute();
$result = $stmt->get_result();
$stats['pedidos'] = $result->fetch_assoc()['total'];

// Pedidos pendientes
$stmt = $conexion->prepare("SELECT COUNT(*) as total FROM pedido WHERE estado = 'pendiente'");
$stmt->execute();
$result = $stmt->get_result();
$stats['pendientes'] = $result->fetch_assoc()['total'];

// Ventas totales
$stmt = $conexion->prepare("SELECT SUM(precio_total) as total FROM pedido WHERE estado != 'cancelado'");
$stmt->execute();
$result = $stmt->get_result();
$stats['ventas'] = $result->fetch_assoc()['total'] ?? 0;

// Pedidos recientes (últimos 5)
$stmt = $conexion->prepare("
    SELECT p.*, c.nombre, c.apellido 
    FROM pedido p 
    JOIN cliente c ON p.cliente_id = c.cod_cliente 
    ORDER BY p.fecha_pedido DESC 
    LIMIT 5
");
$stmt->execute();
$pedidos_recientes = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-shield-alt text-2xl text-orange-500 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Panel Administrativo</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">
                        <i class="fas fa-user mr-2"></i>
                        <?php echo htmlspecialchars($_SESSION['admin_nombre'] . ' ' . $_SESSION['admin_apellido']); ?>
                        <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs ml-2">
                            <?php echo ucfirst($_SESSION['admin_rol']); ?>
                        </span>
                    </span>
                    <a href="admin_logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg min-h-screen">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Menú de Administración</h2>
                <nav class="space-y-2">
                    <a href="admin_panel.php" class="flex items-center px-4 py-3 text-orange-600 bg-orange-50 rounded-lg">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>
                    
                    <a href="admin_pedidos.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-shopping-cart mr-3"></i>
                        Gestionar Pedidos
                    </a>
                    
                    <a href="admin_clientes.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-users mr-3"></i>
                        Gestionar Clientes
                    </a>
                    
                    <?php if ($_SESSION['admin_rol'] == 'super_admin'): ?>
                    <a href="admin_usuarios.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-user-shield mr-3"></i>
                        Gestionar Administradores
                    </a>
                    
                    <a href="admin_logs.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-history mr-3"></i>
                        Logs del Sistema
                    </a>
                    
                    <a href="admin_database.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-database mr-3"></i>
                        Gestión de Base de Datos
                    </a>
                    <?php endif; ?>
                    
                    <a href="admin_reportes.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-chart-bar mr-3"></i>
                        Reportes
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard</h1>
                <p class="text-gray-600">Bienvenido al panel de administración de PanExpress</p>
            </div>

            <!-- Estadísticas -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-md card-hover">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Clientes</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['clientes']); ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md card-hover">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <i class="fas fa-shopping-cart text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Pedidos</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['pedidos']); ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md card-hover">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                            <i class="fas fa-clock text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Pedidos Pendientes</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['pendientes']); ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md card-hover">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                            <i class="fas fa-dollar-sign text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Ventas Totales</p>
                            <p class="text-2xl font-bold text-gray-800">$<?php echo number_format($stats['ventas'], 0, ',', '.'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acciones Rápidas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Acciones Rápidas</h3>
                    <div class="space-y-3">
                        <a href="admin_pedidos.php" class="flex items-center p-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition">
                            <i class="fas fa-eye mr-3"></i>
                            Ver Pedidos Pendientes
                        </a>
                        <a href="admin_clientes.php" class="flex items-center p-3 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition">
                            <i class="fas fa-user-plus mr-3"></i>
                            Gestionar Clientes
                        </a>
                        <a href="admin_reportes.php" class="flex items-center p-3 bg-purple-50 text-purple-700 rounded-lg hover:bg-purple-100 transition">
                            <i class="fas fa-chart-line mr-3"></i>
                            Ver Reportes
                        </a>
                        <a href="soporte_tecnico.php" class="flex items-center p-3 bg-orange-50 text-orange-700 rounded-lg hover:bg-orange-100 transition">
                            <i class="fas fa-headset mr-3"></i>
                            Soporte Técnico
                        </a>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Información del Sistema</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Rol actual:</span>
                            <span class="font-medium"><?php echo ucfirst($_SESSION['admin_rol']); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Usuario:</span>
                            <span class="font-medium"><?php echo htmlspecialchars($_SESSION['admin_usuario']); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Último acceso:</span>
                            <span class="font-medium"><?php echo date('d/m/Y H:i'); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Versión del sistema:</span>
                            <span class="font-medium">v1.0.0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pedidos Recientes -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Pedidos Recientes</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pedido</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php while ($pedido = $pedidos_recientes->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($pedido['numero_pedido']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($pedido['nombre'] . ' ' . $pedido['apellido']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo ucfirst(htmlspecialchars($pedido['tipo_bunuelo'])); ?> (<?php echo $pedido['cantidad']; ?>)
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    $<?php echo number_format($pedido['precio_total'], 0, ',', '.'); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $estado_colors = [
                                        'pendiente' => 'bg-yellow-100 text-yellow-800',
                                        'confirmado' => 'bg-blue-100 text-blue-800',
                                        'en_preparacion' => 'bg-orange-100 text-orange-800',
                                        'en_camino' => 'bg-purple-100 text-purple-800',
                                        'entregado' => 'bg-green-100 text-green-800',
                                        'cancelado' => 'bg-red-100 text-red-800'
                                    ];
                                    $color = $estado_colors[$pedido['estado']] ?? 'bg-gray-100 text-gray-800';
                                    ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $color; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $pedido['estado'])); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 