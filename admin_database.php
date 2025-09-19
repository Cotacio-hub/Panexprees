<?php
session_start();
include 'db.php';

// Verificar si está logueado como super administrador
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_rol'] !== 'super_admin') {
    header("Location: admin_login.php");
    exit;
}

// Obtener información de la base de datos
$tables = [];
$table_sizes = [];

// Obtener lista de tablas
$result = $conexion->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    $table_name = $row[0];
    $tables[] = $table_name;
    
    // Obtener información de cada tabla
    $count_result = $conexion->query("SELECT COUNT(*) as count FROM `$table_name`");
    $count = $count_result->fetch_assoc()['count'];
    
    $size_result = $conexion->query("
        SELECT 
            ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'size_mb'
        FROM information_schema.tables 
        WHERE table_schema = 'panexpress' 
        AND table_name = '$table_name'
    ");
    $size = $size_result->fetch_assoc()['size_mb'] ?? 0;
    
    $table_sizes[$table_name] = [
        'count' => $count,
        'size_mb' => $size
    ];
}

// Mostrar mensajes de éxito o error
$mensaje = '';
if (isset($_SESSION['mensaje_admin'])) {
    $mensaje = $_SESSION['mensaje_admin'];
    unset($_SESSION['mensaje_admin']);
}

$error = '';
if (isset($_SESSION['error_admin'])) {
    $error = $_SESSION['error_admin'];
    unset($_SESSION['error_admin']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Base de Datos - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-database text-2xl text-orange-500 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Gestión de Base de Datos</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">
                        <i class="fas fa-user mr-2"></i>
                        <?php echo htmlspecialchars($_SESSION['admin_nombre'] . ' ' . $_SESSION['admin_apellido']); ?>
                        <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs ml-2">
                            Super Admin
                        </span>
                    </span>
                    <a href="admin_panel.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-arrow-left mr-2"></i>Volver
                    </a>
                    <a href="admin_logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <?php if (!empty($mensaje)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Información de la Base de Datos -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <?php
            // Información general de la BD
            $db_info = $conexion->query("SELECT DATABASE() as db_name")->fetch_assoc();
            $db_name = $db_info['db_name'];
            
            // Tamaño total de la BD
            $total_size_result = $conexion->query("
                SELECT 
                    ROUND(SUM(((data_length + index_length) / 1024 / 1024)), 2) AS 'total_size_mb'
                FROM information_schema.tables 
                WHERE table_schema = '$db_name'
            ");
            $total_size = $total_size_result->fetch_assoc()['total_size_mb'] ?? 0;
            
            // Total de registros
            $total_records = array_sum(array_column($table_sizes, 'count'));
            ?>
            
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-database text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Base de Datos</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo strtoupper($db_name); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-table text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Tablas</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo count($tables); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-list text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Registros</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($total_records); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                        <i class="fas fa-hdd text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Tamaño Total</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo $total_size; ?> MB</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Acciones de Base de Datos -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <button onclick="crearBackup()" 
                    class="bg-green-500 hover:bg-green-600 text-white p-6 rounded-lg shadow-md transition">
                <i class="fas fa-download text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold">Crear Backup</h4>
                <p class="text-sm opacity-90">Exportar base de datos</p>
            </button>

            <button onclick="optimizarBD()" 
                    class="bg-blue-500 hover:bg-blue-600 text-white p-6 rounded-lg shadow-md transition">
                <i class="fas fa-tools text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold">Optimizar BD</h4>
                <p class="text-sm opacity-90">Optimizar tablas</p>
            </button>

            <button onclick="limpiarLogs()" 
                    class="bg-orange-500 hover:bg-orange-600 text-white p-6 rounded-lg shadow-md transition">
                <i class="fas fa-broom text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold">Limpiar Logs</h4>
                <p class="text-sm opacity-90">Eliminar logs antiguos</p>
            </button>

            <button onclick="eliminarBaseDatos()" 
                    class="bg-red-600 hover:bg-red-700 text-white p-6 rounded-lg shadow-md transition">
                <i class="fas fa-database text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold">Eliminar BD</h4>
                <p class="text-sm opacity-90">⚠️ PELIGRO: Eliminar todo</p>
            </button>
        </div>

        <!-- Tabla de Información de Tablas -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Información de Tablas</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tabla</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registros</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tamaño</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($tables as $table): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-orange-100 flex items-center justify-center">
                                            <i class="fas fa-table text-orange-600 text-sm"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($table); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo number_format($table_sizes[$table]['count']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo $table_sizes[$table]['size_mb']; ?> MB
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Activa
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="verEstructura('<?php echo $table; ?>')" 
                                        class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    <i class="fas fa-eye"></i> Estructura
                                </button>
                                <button onclick="vaciarTabla('<?php echo $table; ?>')" 
                                        class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash"></i> Vaciar
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Información del Sistema -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Información del Servidor</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Versión MySQL:</span>
                        <span class="font-medium"><?php echo $conexion->server_info; ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Host:</span>
                        <span class="font-medium"><?php echo $conexion->host_info; ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Protocolo:</span>
                        <span class="font-medium"><?php echo $conexion->protocol_version; ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Caracteres:</span>
                        <span class="font-medium"><?php echo $conexion->character_set_name(); ?></span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Estado del Sistema</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Conexión:</span>
                        <span class="font-medium text-green-600">Activa</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Última verificación:</span>
                        <span class="font-medium"><?php echo date('d/m/Y H:i:s'); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tiempo de respuesta:</span>
                        <span class="font-medium"><?php echo round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 3); ?>s</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Memoria usada:</span>
                        <span class="font-medium"><?php echo round(memory_get_usage() / 1024 / 1024, 2); ?> MB</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para ver estructura de tabla -->
    <div id="modalEstructura" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Estructura de la Tabla</h3>
                    <button onclick="cerrarModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="estructuraTabla">
                    <!-- La estructura se cargará aquí -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function crearBackup() {
            if (confirm('¿Estás seguro de que quieres crear un backup de la base de datos?')) {
                // Aquí podrías hacer una petición AJAX para crear el backup
                alert('Funcionalidad de backup en desarrollo...');
            }
        }

        function optimizarBD() {
            if (confirm('¿Estás seguro de que quieres optimizar la base de datos?')) {
                // Aquí podrías hacer una petición AJAX para optimizar
                alert('Funcionalidad de optimización en desarrollo...');
            }
        }

        function limpiarLogs() {
            if (confirm('¿Estás seguro de que quieres limpiar los logs antiguos? Esta acción no se puede deshacer.')) {
                // Aquí podrías hacer una petición AJAX para limpiar logs
                alert('Funcionalidad de limpieza en desarrollo...');
            }
        }

        function verEstructura(tabla) {
            document.getElementById('modalEstructura').classList.remove('hidden');
            document.getElementById('estructuraTabla').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-spinner fa-spin text-2xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Cargando estructura de la tabla ${tabla}...</p>
                </div>
            `;
            
            // Aquí podrías hacer una petición AJAX para cargar la estructura
            setTimeout(() => {
                document.getElementById('estructuraTabla').innerHTML = `
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600">Funcionalidad de estructura en desarrollo...</p>
                        <p class="text-sm text-gray-500 mt-2">Aquí se mostraría la estructura completa de la tabla ${tabla}.</p>
                    </div>
                `;
            }, 1000);
        }

        function vaciarTabla(tabla) {
            if (confirm(`¿Estás seguro de que quieres vaciar la tabla ${tabla}? Esta acción no se puede deshacer.`)) {
                // Aquí podrías hacer una petición AJAX para vaciar la tabla
                alert('Funcionalidad de vaciado en desarrollo...');
            }
        }

        function cerrarModal() {
            document.getElementById('modalEstructura').classList.add('hidden');
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('modalEstructura').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });
    </script>
</body>
</html> 