<?php
// Verificar si está logueado como super administrador
session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_rol'] !== 'super_admin') {
    header("Location: admin_login.php");
    exit;
}

// Incluir la lógica de logs
include 'obtener_logs.php';

// Convertir el array a un objeto similar a mysqli_result para compatibilidad
$logs_data = $logs;
$logs = new class($logs_data) {
    private $data;
    private $position = 0;
    
    public function __construct($data) {
        $this->data = $data;
        $this->position = 0;
    }
    
    public function fetch_assoc() {
        if ($this->position < count($this->data)) {
            return $this->data[$this->position++];
        }
        return null;
    }
    
    public function num_rows() {
        return count($this->data);
    }
};

// Los mensajes ya están manejados en obtener_logs.php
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
    <title>Logs del Sistema - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-history text-2xl text-orange-500 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Logs del Sistema</h1>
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

        <!-- Estadísticas -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <?php
            // Contar total de logs
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM log_admin");
            $stmt->execute();
            $total_logs = $stmt->get_result()->fetch_assoc()['total'];

            // Contar logs de hoy
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM log_admin WHERE DATE(fecha_accion) = CURDATE()");
            $stmt->execute();
            $logs_hoy = $stmt->get_result()->fetch_assoc()['total'];

            // Contar logs de esta semana
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM log_admin WHERE fecha_accion >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
            $stmt->execute();
            $logs_semana = $stmt->get_result()->fetch_assoc()['total'];

            // Contar acciones únicas
            $stmt = $conexion->prepare("SELECT COUNT(DISTINCT accion) as total FROM log_admin");
            $stmt->execute();
            $acciones_unicas = $stmt->get_result()->fetch_assoc()['total'];
            ?>
            
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-list text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Logs</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($total_logs); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-calendar-day text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Logs Hoy</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($logs_hoy); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-calendar-week text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Esta Semana</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($logs_semana); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                        <i class="fas fa-tasks text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Tipos de Acción</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($acciones_unicas); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Filtros</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Acción</label>
                    <select id="filtro-accion" class="w-full p-2 border border-gray-300 rounded-md">
                        <option value="">Todas las acciones</option>
                        <option value="actualizar_estado">Actualizar Estado</option>
                        <option value="crear_admin">Crear Administrador</option>
                        <option value="editar_admin">Editar Administrador</option>
                        <option value="login">Inicio de Sesión</option>
                        <option value="logout">Cierre de Sesión</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Administrador</label>
                    <select id="filtro-admin" class="w-full p-2 border border-gray-300 rounded-md">
                        <option value="">Todos los administradores</option>
                        <?php
                        $stmt = $conexion->prepare("SELECT DISTINCT a.id, a.nombre, a.apellido FROM administrador a JOIN log_admin l ON a.id = l.admin_id ORDER BY a.nombre");
                        $stmt->execute();
                        $admins = $stmt->get_result();
                        while ($admin = $admins->fetch_assoc()) {
                            echo '<option value="' . $admin['id'] . '">' . htmlspecialchars($admin['nombre'] . ' ' . $admin['apellido']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Desde</label>
                    <input type="date" id="filtro-fecha-desde" class="w-full p-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Hasta</label>
                    <input type="date" id="filtro-fecha-hasta" class="w-full p-2 border border-gray-300 rounded-md">
                </div>
            </div>
        </div>

        <!-- Tabla de Logs -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-800">Historial de Actividad</h2>
                <button onclick="exportarLogs()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-download mr-2"></i>Exportar
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha y Hora</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Administrador</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acción</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Detalles</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($log = $logs->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 log-row" 
                            data-accion="<?php echo $log['accion']; ?>"
                            data-admin="<?php echo $log['admin_id']; ?>"
                            data-fecha="<?php echo $log['fecha_accion']; ?>">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo date('d/m/Y H:i:s', strtotime($log['fecha_accion'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-orange-100 flex items-center justify-center">
                                            <span class="text-orange-600 font-medium text-sm">
                                                <?php 
                                                if ($log['nombre'] && $log['apellido']) {
                                                    echo strtoupper(substr($log['nombre'], 0, 1) . substr($log['apellido'], 0, 1));
                                                } else {
                                                    echo '?';
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php 
                                            if ($log['nombre'] && $log['apellido']) {
                                                echo htmlspecialchars($log['nombre'] . ' ' . $log['apellido']);
                                            } else {
                                                echo '<span class="text-gray-400">Administrador eliminado</span>';
                                            }
                                            ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars($log['usuario'] ?? 'N/A'); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $accion_colors = [
                                    'actualizar_estado' => 'bg-blue-100 text-blue-800',
                                    'crear_admin' => 'bg-green-100 text-green-800',
                                    'editar_admin' => 'bg-yellow-100 text-yellow-800',
                                    'login' => 'bg-purple-100 text-purple-800',
                                    'logout' => 'bg-gray-100 text-gray-800'
                                ];
                                $color = $accion_colors[$log['accion']] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $color; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $log['accion'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <div class="max-w-xs truncate">
                                    <?php echo htmlspecialchars($log['descripcion']); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($log['ip_address'] ?? 'N/A'); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="verDetallesLog(<?php echo $log['id']; ?>)" 
                                        class="text-indigo-600 hover:text-indigo-900">
                                    <i class="fas fa-eye"></i> Ver
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal para ver detalles del log -->
    <div id="modalLog" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Detalles del Log</h3>
                    <button onclick="cerrarModalLog()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="detallesLog">
                    <!-- Los detalles se cargarán aquí -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function verDetallesLog(logId) {
            document.getElementById('modalLog').classList.remove('hidden');
            document.getElementById('detallesLog').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-spinner fa-spin text-2xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Cargando detalles del log...</p>
                </div>
            `;
            
            // Aquí podrías hacer una petición AJAX para cargar los detalles
            setTimeout(() => {
                document.getElementById('detallesLog').innerHTML = `
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600">Funcionalidad de detalles en desarrollo...</p>
                        <p class="text-sm text-gray-500 mt-2">Aquí se mostrarían detalles completos del log seleccionado.</p>
                    </div>
                `;
            }, 1000);
        }

        function cerrarModalLog() {
            document.getElementById('modalLog').classList.add('hidden');
        }

        function exportarLogs() {
            alert('Funcionalidad de exportación en desarrollo...');
        }

        // Filtros
        document.getElementById('filtro-accion').addEventListener('change', filtrarLogs);
        document.getElementById('filtro-admin').addEventListener('change', filtrarLogs);
        document.getElementById('filtro-fecha-desde').addEventListener('change', filtrarLogs);
        document.getElementById('filtro-fecha-hasta').addEventListener('change', filtrarLogs);

        function filtrarLogs() {
            const accion = document.getElementById('filtro-accion').value;
            const admin = document.getElementById('filtro-admin').value;
            const fechaDesde = document.getElementById('filtro-fecha-desde').value;
            const fechaHasta = document.getElementById('filtro-fecha-hasta').value;

            const filas = document.querySelectorAll('.log-row');
            
            filas.forEach(fila => {
                let mostrar = true;
                
                // Filtro por acción
                if (accion && fila.dataset.accion !== accion) {
                    mostrar = false;
                }
                
                // Filtro por administrador
                if (admin && fila.dataset.admin !== admin) {
                    mostrar = false;
                }
                
                // Filtro por fecha
                if (fechaDesde) {
                    const fechaLog = new Date(fila.dataset.fecha);
                    const fechaDesdeObj = new Date(fechaDesde);
                    if (fechaLog < fechaDesdeObj) {
                        mostrar = false;
                    }
                }
                
                if (fechaHasta) {
                    const fechaLog = new Date(fila.dataset.fecha);
                    const fechaHastaObj = new Date(fechaHasta);
                    if (fechaLog > fechaHastaObj) {
                        mostrar = false;
                    }
                }
                
                fila.style.display = mostrar ? '' : 'none';
            });
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('modalLog').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModalLog();
            }
        });
    </script>
</body>
</html>
