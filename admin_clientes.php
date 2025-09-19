<?php
// Verificar si está logueado como administrador
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Incluir la lógica de clientes
include 'obtener_clientes.php';

// Convertir el array a un objeto similar a mysqli_result para compatibilidad
$clientes_data = $clientes;
$clientes = new class($clientes_data) {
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
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Clientes - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-users text-2xl text-orange-500 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Gestionar Clientes</h1>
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

        <!-- Estadísticas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <?php
            // Contar total de clientes
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM cliente");
            $stmt->execute();
            $total_clientes = $stmt->get_result()->fetch_assoc()['total'];

            // Contar clientes activos (con pedidos)
            $stmt = $conexion->prepare("SELECT COUNT(DISTINCT cliente_id) as total FROM pedido");
            $stmt->execute();
            $clientes_activos = $stmt->get_result()->fetch_assoc()['total'];

            // Contar pedidos totales
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM pedido");
            $stmt->execute();
            $total_pedidos = $stmt->get_result()->fetch_assoc()['total'];
            ?>
            
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Clientes</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($total_clientes); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-user-check text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Clientes Activos</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($clientes_activos); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Pedidos</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($total_pedidos); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Filtros</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Buscar por nombre</label>
                    <input type="text" id="filtro-nombre" placeholder="Buscar cliente..." 
                           class="w-full p-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Filtrar por actividad</label>
                    <select id="filtro-actividad" class="w-full p-2 border border-gray-300 rounded-md">
                        <option value="">Todos los clientes</option>
                        <option value="activos">Solo activos</option>
                        <option value="inactivos">Solo inactivos</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ordenar por</label>
                    <select id="ordenar-por" class="w-full p-2 border border-gray-300 rounded-md">
                        <option value="nombre">Nombre</option>
                        <option value="pedidos">Número de pedidos</option>
                        <option value="total">Total gastado</option>
                        <option value="ultimo">Último pedido</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabla de Clientes -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Lista de Clientes</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Información</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estadísticas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($cliente = $clientes->fetch_assoc()): ?>
                        <?php
                        // Obtener estadísticas del cliente
                        $stmt = $conexion->prepare("SELECT COUNT(*) as total_pedidos, SUM(precio_total) as total_gastado, MAX(fecha_pedido) as ultimo_pedido FROM pedido WHERE cliente_id = ?");
                        $stmt->bind_param("i", $cliente['cod_cliente']);
                        $stmt->execute();
                        $stats = $stmt->get_result()->fetch_assoc();
                        ?>
                        <tr class="hover:bg-gray-50 cliente-row" 
                            data-nombre="<?php echo strtolower($cliente['nombre'] . ' ' . $cliente['apellido']); ?>"
                            data-pedidos="<?php echo $stats['total_pedidos']; ?>"
                            data-total="<?php echo $stats['total_gastado'] ?? 0; ?>"
                            data-activo="<?php echo $stats['total_pedidos'] > 0 ? 'activos' : 'inactivos'; ?>">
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
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <div><strong>Cédula:</strong> <?php echo htmlspecialchars($cliente['cedula']); ?></div>
                                    <div><strong>Teléfono:</strong> <?php echo htmlspecialchars($cliente['telefono'] ?? 'No registrado'); ?></div>
                                    <div><strong>Dirección:</strong> <?php echo htmlspecialchars($cliente['direccion']); ?></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    <?php echo $stats['total_pedidos']; ?> pedidos
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo (isset($cliente['estado']) ? $cliente['estado'] : 1) == 1 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                    <?php echo (isset($cliente['estado']) ? $cliente['estado'] : 1) == 1 ? 'Activo' : 'Inactivo'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex space-x-2">
                                    <button onclick="verDetalles(<?php echo $cliente['cod_cliente']; ?>)" class="bg-blue-100 text-blue-600 hover:bg-blue-200 px-3 py-1 rounded text-sm font-medium transition">
                                        <i class="fas fa-eye mr-1"></i> Ver
                                    </button>
                                    <button onclick="editarCliente(<?php echo $cliente['cod_cliente']; ?>)" class="bg-yellow-100 text-yellow-600 hover:bg-yellow-200 px-3 py-1 rounded text-sm font-medium transition">
                                        <i class="fas fa-edit mr-1"></i> Editar
                                    </button>
                                    <?php $estado = isset($cliente['estado']) ? $cliente['estado'] : 1; ?>
                                    <button onclick="cambiarEstado(<?php echo $cliente['cod_cliente']; ?>, <?php echo $estado; ?>)" class="<?php echo $estado == 1 ? 'bg-red-100 text-red-600 hover:bg-red-200' : 'bg-green-100 text-green-600 hover:bg-green-200'; ?> px-3 py-1 rounded text-sm font-medium transition">
                                        <i class="fas <?php echo $estado == 1 ? 'fa-user-slash' : 'fa-user-check'; ?> mr-1"></i>
                                        <?php echo $estado == 1 ? 'Desactivar' : 'Activar'; ?>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal para ver detalles del cliente -->
    <div id="modalDetalles" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Detalles del Cliente</h3>
                    <button onclick="cerrarModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="detallesCliente">
                    <!-- Los detalles se cargarán aquí -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para ver pedidos del cliente -->
    <div id="modalPedidos" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Pedidos del Cliente</h3>
                    <button onclick="cerrarModalPedidos()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="pedidosCliente">
                    <!-- Los pedidos se cargarán aquí -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function mostrarMensaje(mensaje, tipo = 'success') {
            const contenedor = document.createElement('div');
            contenedor.className = `fixed top-4 right-4 p-4 rounded-md ${tipo === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
            contenedor.textContent = mensaje;
            document.body.appendChild(contenedor);
            
            setTimeout(() => {
                contenedor.remove();
            }, 3000);
        }

        function editarCliente(clienteId) {
            // Redirigir a la página de edición con el ID del cliente
            window.location.href = `editar_cliente.php?id=${clienteId}`;
        }

        async function cambiarEstado(clienteId, estadoActual) {
            if (!confirm(`¿Está seguro que desea ${estadoActual == 1 ? 'desactivar' : 'activar'} este cliente?`)) {
                return;
            }

            const nuevoEstado = estadoActual == 1 ? 0 : 1;
            const boton = document.querySelector(`button[onclick*="cambiarEstado(${clienteId},`);
            const fila = boton.closest('tr');
            const celdaEstado = fila.querySelector('td:nth-child(4)');
            const spanEstado = celdaEstado.querySelector('span');
            
            // Deshabilitar botón mientras se procesa
            const botonOriginal = boton.outerHTML;
            boton.disabled = true;
            boton.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Procesando...';

            try {
                const response = await fetch('actualizar_estado_cliente.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        cliente_id: clienteId,
                        nuevo_estado: nuevoEstado
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Actualizar el estado visualmente
                    if (nuevoEstado == 1) {
                        spanEstado.className = 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800';
                        spanEstado.textContent = 'Activo';
                        boton.className = 'bg-red-100 text-red-600 hover:bg-red-200 px-3 py-1 rounded text-sm font-medium transition';
                        boton.innerHTML = '<i class="fas fa-user-slash mr-1"></i> Desactivar';
                        boton.setAttribute('onclick', `cambiarEstado(${clienteId}, 1)`);
                    } else {
                        spanEstado.className = 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800';
                        spanEstado.textContent = 'Inactivo';
                        boton.className = 'bg-green-100 text-green-600 hover:bg-green-200 px-3 py-1 rounded text-sm font-medium transition';
                        boton.innerHTML = '<i class="fas fa-user-check mr-1"></i> Activar';
                        boton.setAttribute('onclick', `cambiarEstado(${clienteId}, 0)`);
                    }
                    
                    mostrarMensaje(data.message || 'Estado actualizado correctamente');
                } else {
                    throw new Error(data.message || 'Error al actualizar el estado');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarMensaje(error.message || 'Error al actualizar el estado', 'error');
            } finally {
                // Restaurar botón
                boton.disabled = false;
                boton.outerHTML = botonOriginal;
            }
        }

        function verDetalles(clienteId) {
            document.getElementById('modalDetalles').classList.remove('hidden');
            document.getElementById('detallesCliente').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-spinner fa-spin text-2xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Cargando detalles del cliente...</p>
                </div>
            `;
            
            // Aquí podrías hacer una petición AJAX para cargar los detalles
            setTimeout(() => {
                document.getElementById('detallesCliente').innerHTML = `
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600">Funcionalidad de detalles en desarrollo...</p>
                        <p class="text-sm text-gray-500 mt-2">Aquí se mostrarían detalles completos del cliente, historial de pedidos, etc.</p>
                    </div>
                `;
            }, 1000);
        }

        function verPedidos(clienteId) {
            document.getElementById('modalPedidos').classList.remove('hidden');
            document.getElementById('pedidosCliente').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-spinner fa-spin text-2xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Cargando pedidos del cliente...</p>
                </div>
            `;
            
            // Aquí podrías hacer una petición AJAX para cargar los pedidos
            setTimeout(() => {
                document.getElementById('pedidosCliente').innerHTML = `
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600">Funcionalidad de pedidos en desarrollo...</p>
                        <p class="text-sm text-gray-500 mt-2">Aquí se mostrarían todos los pedidos del cliente seleccionado.</p>
                    </div>
                `;
            }, 1000);
        }

        function cerrarModal() {
            document.getElementById('modalDetalles').classList.add('hidden');
        }

        function cerrarModalPedidos() {
            document.getElementById('modalPedidos').classList.add('hidden');
        }

        // Filtros
        document.getElementById('filtro-nombre').addEventListener('input', filtrarClientes);
        document.getElementById('filtro-actividad').addEventListener('change', filtrarClientes);
        document.getElementById('ordenar-por').addEventListener('change', filtrarClientes);

        function filtrarClientes() {
            const nombre = document.getElementById('filtro-nombre').value.toLowerCase();
            const actividad = document.getElementById('filtro-actividad').value;
            const ordenar = document.getElementById('ordenar-por').value;

            const filas = document.querySelectorAll('.cliente-row');
            
            filas.forEach(fila => {
                let mostrar = true;
                
                // Filtro por nombre
                if (nombre && !fila.dataset.nombre.includes(nombre)) {
                    mostrar = false;
                }
                
                // Filtro por actividad
                if (actividad && fila.dataset.activo !== actividad) {
                    mostrar = false;
                }
                
                fila.style.display = mostrar ? '' : 'none';
            });
        }

        // Cerrar modales al hacer clic fuera
        document.getElementById('modalDetalles').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });

        document.getElementById('modalPedidos').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModalPedidos();
            }
        });
    </script>
</body>
</html>
