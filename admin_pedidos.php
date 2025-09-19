<?php
session_start();
include 'db.php';

// Verificar si está logueado como administrador
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Obtener todos los pedidos con información del cliente
$stmt = $conexion->prepare("
    SELECT p.*, c.nombre, c.apellido, c.telefono as telefono_cliente
    FROM pedido p 
    JOIN cliente c ON p.cliente_id = c.cod_cliente 
    ORDER BY p.fecha_pedido DESC
");
$stmt->execute();
$pedidos = $stmt->get_result();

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
    <title>Gestionar Pedidos - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-shopping-cart text-2xl text-orange-500 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Gestionar Pedidos</h1>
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

        <!-- Filtros -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Filtros</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                    <select id="filtro-estado" class="w-full p-2 border border-gray-300 rounded-md">
                        <option value="">Todos los estados</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="confirmado">Confirmado</option>
                        <option value="en_preparacion">En Preparación</option>
                        <option value="en_camino">En Camino</option>
                        <option value="entregado">Entregado</option>
                        <option value="cancelado">Cancelado</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Buñuelo</label>
                    <select id="filtro-tipo" class="w-full p-2 border border-gray-300 rounded-md">
                        <option value="">Todos los tipos</option>
                        <option value="tradicional">Tradicional</option>
                        <option value="queso">Queso</option>
                        <option value="chocolate">Chocolate</option>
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

        <!-- Tabla de Pedidos -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Lista de Pedidos</h2>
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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($pedido = $pedidos->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 pedido-row" 
                            data-estado="<?php echo $pedido['estado']; ?>"
                            data-tipo="<?php echo $pedido['tipo_bunuelo']; ?>"
                            data-fecha="<?php echo $pedido['fecha_pedido']; ?>">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($pedido['numero_pedido']); ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    ID: <?php echo $pedido['id']; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($pedido['nombre'] . ' ' . $pedido['apellido']); ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    Tel: <?php echo htmlspecialchars($pedido['telefono_cliente']); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <?php 
                                    $nombres_tipos = [
                                        'tradicional' => 'Buñuelo Colombiano',
                                        'queso' => 'Buñuelo Español',
                                        'chocolate' => 'Buñuelo Mexicano'
                                    ];
                                    echo $nombres_tipos[$pedido['tipo_bunuelo']] ?? ucfirst($pedido['tipo_bunuelo']);
                                    ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    Cantidad: <?php echo $pedido['cantidad']; ?>
                                </div>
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
                                    <?php 
                                    $estados_espanol = [
                                        'pendiente' => 'Pendiente',
                                        'confirmado' => 'Confirmado',
                                        'en_preparacion' => 'En Preparación',
                                        'en_camino' => 'En Camino',
                                        'entregado' => 'Entregado',
                                        'cancelado' => 'Cancelado'
                                    ];
                                    echo $estados_espanol[$pedido['estado']] ?? $pedido['estado'];
                                    ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="mostrarModal(<?php echo $pedido['id']; ?>, '<?php echo $pedido['estado']; ?>')" 
                                        class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    <i class="fas fa-edit"></i> Cambiar Estado
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal para cambiar estado -->
    <div id="modalEstado" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Cambiar Estado del Pedido</h3>
                <form id="formEstado" method="POST" action="actualizar_estado.php">
                    <input type="hidden" id="pedido_id" name="pedido_id">
                    <div class="mb-4">
                        <label for="nuevo_estado" class="block text-sm font-medium text-gray-700 mb-2">Nuevo Estado:</label>
                        <select id="nuevo_estado" name="nuevo_estado" class="w-full p-2 border border-gray-300 rounded-md">
                            <option value="pendiente">Pendiente</option>
                            <option value="confirmado">Confirmado</option>
                            <option value="en_preparacion">En Preparación</option>
                            <option value="en_camino">En Camino</option>
                            <option value="entregado">Entregado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="cerrarModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                            Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function mostrarModal(pedidoId, estadoActual) {
            document.getElementById('pedido_id').value = pedidoId;
            document.getElementById('nuevo_estado').value = estadoActual;
            document.getElementById('modalEstado').classList.remove('hidden');
        }

        function cerrarModal() {
            document.getElementById('modalEstado').classList.add('hidden');
        }

        // Filtros
        document.getElementById('filtro-estado').addEventListener('change', filtrarPedidos);
        document.getElementById('filtro-tipo').addEventListener('change', filtrarPedidos);
        document.getElementById('filtro-fecha-desde').addEventListener('change', filtrarPedidos);
        document.getElementById('filtro-fecha-hasta').addEventListener('change', filtrarPedidos);

        function filtrarPedidos() {
            const estado = document.getElementById('filtro-estado').value;
            const tipo = document.getElementById('filtro-tipo').value;
            const fechaDesde = document.getElementById('filtro-fecha-desde').value;
            const fechaHasta = document.getElementById('filtro-fecha-hasta').value;

            const filas = document.querySelectorAll('.pedido-row');
            
            filas.forEach(fila => {
                let mostrar = true;
                
                if (estado && fila.dataset.estado !== estado) {
                    mostrar = false;
                }
                
                if (tipo && fila.dataset.tipo !== tipo) {
                    mostrar = false;
                }
                
                if (fechaDesde) {
                    const fechaPedido = new Date(fila.dataset.fecha);
                    const fechaDesdeObj = new Date(fechaDesde);
                    if (fechaPedido < fechaDesdeObj) {
                        mostrar = false;
                    }
                }
                
                if (fechaHasta) {
                    const fechaPedido = new Date(fila.dataset.fecha);
                    const fechaHastaObj = new Date(fechaHasta);
                    if (fechaPedido > fechaHastaObj) {
                        mostrar = false;
                    }
                }
                
                fila.style.display = mostrar ? '' : 'none';
            });
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('modalEstado').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });
    </script>
</body>
</html>