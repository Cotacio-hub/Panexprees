<?php
// Verificar si está logueado como administrador
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Incluir la lógica de reportes
include 'obtener_reportes.php';

// Convertir los arrays a objetos similares a mysqli_result para compatibilidad
$pedidos_por_estado_data = $pedidos_por_estado;
$pedidos_por_estado = new class($pedidos_por_estado_data) {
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
    
    public function data_seek($offset) {
        $this->position = $offset;
        return true;
    }
};

$ventas_por_tipo_data = $ventas_por_tipo;
$ventas_por_tipo = new class($ventas_por_tipo_data) {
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
    
    public function data_seek($offset) {
        $this->position = $offset;
        return true;
    }
};

$ventas_por_mes_data = $ventas_por_mes;
$ventas_por_mes = new class($ventas_por_mes_data) {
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
    
    public function data_seek($offset) {
        $this->position = $offset;
        return true;
    }
};

$top_clientes = $clientes_activos; // Renombrar para compatibilidad
$top_clientes_data = $top_clientes;
$top_clientes = new class($top_clientes_data) {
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

// Los mensajes ya están manejados en obtener_reportes.php
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-chart-bar text-2xl text-orange-500 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Reportes y Estadísticas</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">
                        <i class="fas fa-user mr-2"></i>
                        <?php echo htmlspecialchars($_SESSION['admin_nombre'] . ' ' . $_SESSION['admin_apellido']); ?>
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

        <!-- Estadísticas Generales -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <?php
            // Total de ventas
            $stmt = $conexion->prepare("SELECT SUM(precio_total) as total FROM pedido WHERE estado != 'cancelado'");
            $stmt->execute();
            $total_ventas = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

            // Total de pedidos
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM pedido");
            $stmt->execute();
            $total_pedidos = $stmt->get_result()->fetch_assoc()['total'];

            // Promedio por pedido
            $promedio_pedido = $total_pedidos > 0 ? $total_ventas / $total_pedidos : 0;

            // Pedidos de hoy
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM pedido WHERE DATE(fecha_pedido) = CURDATE()");
            $stmt->execute();
            $pedidos_hoy = $stmt->get_result()->fetch_assoc()['total'];
            ?>
            
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-dollar-sign text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Ventas</p>
                        <p class="text-2xl font-bold text-gray-800">$<?php echo number_format($total_ventas, 0, ',', '.'); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Pedidos</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($total_pedidos); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Promedio por Pedido</p>
                        <p class="text-2xl font-bold text-gray-800">$<?php echo number_format($promedio_pedido, 0, ',', '.'); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                        <i class="fas fa-calendar-day text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Pedidos Hoy</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($pedidos_hoy); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráficos -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Gráfico de Pedidos por Estado -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pedidos por Estado</h3>
                <canvas id="chartEstados" width="400" height="200"></canvas>
            </div>

            <!-- Gráfico de Ventas por Tipo -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Ventas por Tipo de Buñuelo</h3>
                <canvas id="chartTipos" width="400" height="200"></canvas>
            </div>
        </div>

        <!-- Gráfico de Ventas por Mes -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Ventas por Mes (Últimos 6 meses)</h3>
            <canvas id="chartMeses" width="400" height="200"></canvas>
        </div>

        <!-- Top 5 Clientes -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 5 Clientes</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pedidos</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Gastado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Promedio por Pedido</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($cliente = $top_clientes->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-orange-100 flex items-center justify-center">
                                            <span class="text-orange-600 font-medium">
                                                <?php echo strtoupper(substr($cliente['nombre'], 0, 1) . substr($cliente['apellido'], 0, 1)); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars($cliente['usuario']); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo number_format($cliente['total_pedidos']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                $<?php echo number_format($cliente['total_gastado'] ?? 0, 0, ',', '.'); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                $<?php 
                                $promedio = $cliente['total_pedidos'] > 0 ? ($cliente['total_gastado'] ?? 0) / $cliente['total_pedidos'] : 0;
                                echo number_format($promedio, 0, ',', '.');
                                ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <button onclick="exportarReporte()" 
                    class="bg-green-500 hover:bg-green-600 text-white p-6 rounded-lg shadow-md transition">
                <i class="fas fa-file-excel text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold">Exportar Reporte</h4>
                <p class="text-sm opacity-90">Generar reporte en Excel</p>
            </button>

            <button onclick="imprimirReporte()" 
                    class="bg-blue-500 hover:bg-blue-600 text-white p-6 rounded-lg shadow-md transition">
                <i class="fas fa-print text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold">Imprimir Reporte</h4>
                <p class="text-sm opacity-90">Imprimir versión PDF</p>
            </button>

            <button onclick="actualizarDatos()" 
                    class="bg-purple-500 hover:bg-purple-600 text-white p-6 rounded-lg shadow-md transition">
                <i class="fas fa-sync-alt text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold">Actualizar Datos</h4>
                <p class="text-sm opacity-90">Refrescar estadísticas</p>
            </button>
        </div>
    </div>

    <script>
        // Datos para los gráficos
        const datosEstados = {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [
                    '#FCD34D', // Pendiente
                    '#3B82F6', // Confirmado
                    '#F97316', // En Preparación
                    '#8B5CF6', // En Camino
                    '#10B981', // Entregado
                    '#EF4444'  // Cancelado
                ]
            }]
        };

        const datosTipos = {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [
                    '#F59E0B', // Tradicional
                    '#10B981', // Queso
                    '#8B5CF6'  // Chocolate
                ]
            }]
        };

        const datosMeses = {
            labels: [],
            datasets: [{
                label: 'Ventas ($)',
                data: [],
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4
            }]
        };

        // Llenar datos desde PHP
        <?php
        $pedidos_por_estado->data_seek(0);
        while ($row = $pedidos_por_estado->fetch_assoc()) {
            echo "datosEstados.labels.push('" . ucfirst($row['estado']) . "');";
            echo "datosEstados.datasets[0].data.push(" . $row['total'] . ");";
        }

        $ventas_por_tipo->data_seek(0);
        while ($row = $ventas_por_tipo->fetch_assoc()) {
            $nombres_tipos = [
                'tradicional' => 'Tradicional',
                'queso' => 'Queso',
                'chocolate' => 'Chocolate'
            ];
            echo "datosTipos.labels.push('" . $nombres_tipos[$row['tipo_bunuelo']] . "');";
            echo "datosTipos.datasets[0].data.push(" . $row['total_ventas'] . ");";
        }

        $ventas_por_mes->data_seek(0);
        while ($row = $ventas_por_mes->fetch_assoc()) {
            $mes = date('M Y', strtotime($row['mes'] . '-01'));
            echo "datosMeses.labels.push('" . $mes . "');";
            echo "datosMeses.datasets[0].data.push(" . $row['total_ventas'] . ");";
        }
        ?>

        // Crear gráficos
        const ctxEstados = document.getElementById('chartEstados').getContext('2d');
        const chartEstados = new Chart(ctxEstados, {
            type: 'doughnut',
            data: datosEstados,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        const ctxTipos = document.getElementById('chartTipos').getContext('2d');
        const chartTipos = new Chart(ctxTipos, {
            type: 'pie',
            data: datosTipos,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        const ctxMeses = document.getElementById('chartMeses').getContext('2d');
        const chartMeses = new Chart(ctxMeses, {
            type: 'line',
            data: datosMeses,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        function exportarReporte() {
            alert('Funcionalidad de exportación en desarrollo...');
        }

        function imprimirReporte() {
            alert('Funcionalidad de impresión en desarrollo...');
        }

        function actualizarDatos() {
            location.reload();
        }
    </script>
</body>
</html>
