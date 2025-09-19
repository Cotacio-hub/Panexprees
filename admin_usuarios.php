<?php
// Verificar si está logueado como super administrador
session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_rol'] !== 'super_admin') {
    header("Location: admin_login.php");
    exit;
}

// Incluir la lógica de administradores
include 'obtener_administradores.php';

// Convertir el array a un objeto similar a mysqli_result para compatibilidad
$administradores_data = $administradores;
$administradores = new class($administradores_data) {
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
    <title>Gestionar Administradores - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-user-shield text-2xl text-orange-500 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Gestionar Administradores</h1>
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
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <?php
            // Contar total de administradores
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM administrador");
            $stmt->execute();
            $total_admins = $stmt->get_result()->fetch_assoc()['total'];

            // Contar super administradores
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM administrador WHERE rol = 'super_admin'");
            $stmt->execute();
            $super_admins = $stmt->get_result()->fetch_assoc()['total'];

            // Contar administradores activos
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM administrador WHERE activo = 1");
            $stmt->execute();
            $admins_activos = $stmt->get_result()->fetch_assoc()['total'];
            ?>
            
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-user-shield text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Administradores</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($total_admins); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-crown text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Super Administradores</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($super_admins); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-user-check text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Administradores Activos</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($admins_activos); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botón para agregar nuevo administrador -->
        <div class="mb-6">
            <button onclick="mostrarModalNuevo()" 
                    class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg transition font-medium">
                <i class="fas fa-plus mr-2"></i>Agregar Nuevo Administrador
            </button>
        </div>

        <!-- Tabla de Administradores -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Lista de Administradores</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Administrador</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Información</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Creación</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($admin = $administradores->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-orange-100 flex items-center justify-center">
                                            <span class="text-orange-600 font-medium">
                                                <?php echo strtoupper(substr($admin['nombre'], 0, 1) . substr($admin['apellido'], 0, 1)); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($admin['nombre'] . ' ' . $admin['apellido']); ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars($admin['usuario']); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <div><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></div>
                                    <div><strong>Usuario:</strong> <?php echo htmlspecialchars($admin['usuario']); ?></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $rol_colors = [
                                    'super_admin' => 'bg-purple-100 text-purple-800',
                                    'admin' => 'bg-blue-100 text-blue-800'
                                ];
                                $color = $rol_colors[$admin['rol']] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $color; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $admin['rol'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($admin['activo']): ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Activo
                                    </span>
                                <?php else: ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Inactivo
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo date('d/m/Y H:i', strtotime($admin['fecha_creacion'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <?php if ($admin['id'] != $_SESSION['admin_id']): ?>
                                    <button onclick="editarAdmin(<?php echo $admin['id']; ?>)" 
                                            class="text-indigo-600 hover:text-indigo-900 mr-3">
                                        <i class="fas fa-edit"></i> Editar
                                    </button>
                                    <button onclick="cambiarEstado(<?php echo $admin['id']; ?>, <?php echo $admin['activo'] ? 'false' : 'true'; ?>)" 
                                            class="text-<?php echo $admin['activo'] ? 'red' : 'green'; ?>-600 hover:text-<?php echo $admin['activo'] ? 'red' : 'green'; ?>-900 mr-3">
                                        <i class="fas fa-<?php echo $admin['activo'] ? 'ban' : 'check'; ?>"></i> 
                                        <?php echo $admin['activo'] ? 'Desactivar' : 'Activar'; ?>
                                    </button>
                                <?php else: ?>
                                    <span class="text-gray-400">Tu cuenta</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal para agregar/editar administrador -->
    <div id="modalAdmin" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4" id="modalTitle">Agregar Nuevo Administrador</h3>
                <form id="formAdmin" method="POST" action="procesar_admin.php">
                    <input type="hidden" id="admin_id" name="admin_id">
                    <div class="mb-4">
                        <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                        <input type="text" id="nombre" name="nombre" required 
                               class="w-full p-2 border border-gray-300 rounded-md">
                    </div>
                    <div class="mb-4">
                        <label for="apellido" class="block text-sm font-medium text-gray-700 mb-2">Apellido</label>
                        <input type="text" id="apellido" name="apellido" required 
                               class="w-full p-2 border border-gray-300 rounded-md">
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" id="email" name="email" required 
                               class="w-full p-2 border border-gray-300 rounded-md">
                    </div>
                    <div class="mb-4">
                        <label for="usuario" class="block text-sm font-medium text-gray-700 mb-2">Usuario</label>
                        <input type="text" id="usuario" name="usuario" required 
                               class="w-full p-2 border border-gray-300 rounded-md">
                    </div>
                    <div class="mb-4">
                        <label for="contrasena" class="block text-sm font-medium text-gray-700 mb-2">Contraseña</label>
                        <input type="password" id="contrasena" name="contrasena" 
                               class="w-full p-2 border border-gray-300 rounded-md">
                        <p class="text-xs text-gray-500 mt-1">Dejar vacío para mantener la actual (en edición)</p>
                    </div>
                    <div class="mb-4">
                        <label for="rol" class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
                        <select id="rol" name="rol" required class="w-full p-2 border border-gray-300 rounded-md">
                            <option value="admin">Administrador</option>
                            <option value="super_admin">Super Administrador</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="cerrarModal()" 
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function mostrarModalNuevo() {
            document.getElementById('modalTitle').textContent = 'Agregar Nuevo Administrador';
            document.getElementById('formAdmin').reset();
            document.getElementById('admin_id').value = '';
            document.getElementById('modalAdmin').classList.remove('hidden');
        }

        function editarAdmin(adminId) {
            // Aquí podrías hacer una petición AJAX para obtener los datos del admin
            document.getElementById('modalTitle').textContent = 'Editar Administrador';
            document.getElementById('admin_id').value = adminId;
            document.getElementById('modalAdmin').classList.remove('hidden');
        }

        function cambiarEstado(adminId, activo) {
            if (confirm('¿Estás seguro de que quieres cambiar el estado de este administrador?')) {
                // Aquí podrías hacer una petición AJAX para cambiar el estado
                alert('Funcionalidad en desarrollo...');
            }
        }

        function cerrarModal() {
            document.getElementById('modalAdmin').classList.add('hidden');
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('modalAdmin').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });
    </script>
</body>
</html>
