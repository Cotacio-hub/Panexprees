<?php
session_start();
include 'db.php';


if (!isset($_SESSION['cliente_id'])) {
    header("Location: index.php");
    exit;
}

$cliente_id = $_SESSION['cliente_id'];


$stmt = $conexion->prepare("SELECT * FROM pedido WHERE cliente_id = ? ORDER BY fecha_pedido DESC");
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$resultado = $stmt->get_result();
$pedidos = $resultado->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Pedidos - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-orange-50 to-orange-100 flex flex-col">

    
    <nav class="bg-gradient-to-r from-orange-500 to-orange-600 shadow-lg p-4 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-md border-2 border-orange-400">
                <span class="text-orange-600 font-bold text-xl">PE</span>
            </div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-orange-600 to-orange-800 bg-clip-text text-transparent">
                PanExpress
            </h1>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-white font-medium">Hola, <?php echo htmlspecialchars(ucfirst(explode(' ', $_SESSION['nombre'])[0])); ?> 👋</span>
            <a href="index.php" class="bg-white text-orange-600 hover:bg-orange-50 font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md flex items-center gap-2">
                <span class="text-lg">🛒</span> Nuevo Pedido
            </a>
            <a href="logout.php" class="bg-white/10 hover:bg-white/20 text-white border border-white/30 font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105">
                Cerrar sesión
            </a>
        </div>
    </nav>

    <main class="p-6 md:p-8 flex-grow">
        <div class="max-w-5xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-orange-100">
                <h2 class="text-3xl md:text-4xl font-bold text-black mb-2 text-center">Mis Pedidos</h2>
                <p class="text-center text-orange-600 max-w-2xl mx-auto">Revisa el estado de tus pedidos y su historial</p>
            </div>
            
            <?php if (empty($pedidos)): ?>
                <div class="bg-white p-8 rounded-xl shadow-sm text-center border border-orange-100 hover:shadow-md transition-shadow">
                    <div class="text-7xl mb-6 text-orange-400">🛒</div>
                    <h3 class="text-2xl font-bold text-orange-800 mb-3">No tienes pedidos aún</h3>
                    <p class="text-orange-600 mb-6 max-w-md mx-auto">¡Haz tu primer pedido y descubre el auténtico sabor de nuestros buñuelos artesanales!</p>
                    <a href="index.php" class="inline-block bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-8 py-3 rounded-full text-lg font-semibold shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5">
                        Hacer mi primer pedido <span class="ml-2">→</span>
                    </a>
                </div>
            <?php else: ?>
                <div class="grid gap-6">
                    <?php foreach ($pedidos as $pedido): ?>
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-orange-100 hover:shadow-md transition-all duration-200 hover:border-orange-200">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-orange-900">
                                        Pedido #<?php echo htmlspecialchars($pedido['numero_pedido']); ?>
                                    </h3>
                                    <p class="text-sm text-orange-600">
                                        <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?>
                                    </p>
                                </div>
                                <div class="text-right">
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold shadow-sm
                                        <?php 
                                        switch($pedido['estado']) {
                                            case 'pendiente':
                                                echo 'bg-yellow-100 text-yellow-800 border border-yellow-200';
                                                break;
                                            case 'confirmado':
                                                echo 'bg-blue-50 text-blue-800 border border-blue-100';
                                                break;
                                            case 'en_preparacion':
                                                echo 'bg-orange-50 text-orange-800 border border-orange-100';
                                                break;
                                            case 'en_camino':
                                                echo 'bg-purple-50 text-purple-800 border border-purple-100';
                                                break;
                                            case 'entregado':
                                                echo 'bg-green-50 text-green-800 border border-green-100';
                                                break;
                                            case 'cancelado':
                                                echo 'bg-red-50 text-red-800 border border-red-100';
                                                break;
                                            default:
                                                echo 'bg-gray-50 text-gray-800 border border-gray-100';
                                        }
                                        ?>">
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
                                </div>
                            </div>
                            
                            <div class="grid md:grid-cols-2 gap-6 mb-5">
                                <div>
                                    <h4 class="font-semibold text-orange-800 mb-3 text-lg border-b border-orange-100 pb-2">Detalles del Pedido</h4>
                                        <div class="space-y-2 text-sm text-gray-700">
                                        <p class="flex items-start"><span class="font-medium text-gray-900 w-32 flex-shrink-0">Producto:</span> 
                                            <?php 
                                            $nombres_tipos = [
                                                'tradicional' => 'Buñuelo Colombiano',
                                                'queso' => 'Buñuelo Español',
                                                'chocolate' => 'Buñuelo Mexicano'
                                            ];
                                            echo $nombres_tipos[$pedido['tipo_bunuelo']] ?? $pedido['tipo_bunuelo'];
                                            ?>
                                        </p>
                                        <p class="flex items-start"><span class="font-medium text-gray-900 w-32 flex-shrink-0">Cantidad:</span> <?php echo $pedido['cantidad']; ?> unidades</p>
                                        <p class="flex items-start"><span class="font-medium text-gray-900 w-32 flex-shrink-0">Precio unitario:</span> $<?php echo number_format($pedido['precio_unitario'], 0, ',', '.'); ?> COP</p>
                                        <p class="flex items-start"><span class="font-medium text-gray-900 w-32 flex-shrink-0">Total:</span> $<?php echo number_format($pedido['precio_total'], 0, ',', '.'); ?> COP</p>
                                    </div>
                                </div>
                                
                                <div>
                                    <h4 class="font-semibold text-orange-800 mb-3 text-lg border-b border-orange-100 pb-2">Información de Entrega</h4>
                                        <div class="space-y-2 text-sm text-gray-700">
                                        <p class="flex items-start"><span class="font-medium text-gray-900 w-32 flex-shrink-0">Dirección:</span> <?php echo htmlspecialchars($pedido['direccion_entrega']); ?></p>
                                        <p class="flex items-start"><span class="font-medium text-gray-900 w-32 flex-shrink-0">Teléfono:</span> <?php echo htmlspecialchars($pedido['telefono']); ?></p>
                                        <?php if (!empty($pedido['notas'])): ?>
                                            <p class="flex items-start"><span class="font-medium text-gray-900 w-32 flex-shrink-0">Notas:</span> <?php echo htmlspecialchars($pedido['notas']); ?></p>
                                        <?php endif; ?>
                                    </div>
                            </div>
                            
                            <?php if ($pedido['estado'] === 'pendiente'): ?>
                                <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-r-lg p-4 mt-4">
                                    <p class="text-sm text-yellow-800">
                                        <strong>📞</strong> Te contactaremos pronto para confirmar tu pedido y coordinar la entrega.
                                    </p>
                                </div>
                            <?php elseif ($pedido['estado'] === 'en_camino'): ?>
                                <div class="bg-purple-50 border-l-4 border-purple-400 rounded-r-lg p-4 mt-4">
                                    <p class="text-sm text-purple-800">
                                        <strong>🚚</strong> Tu pedido está en camino. Prepárate para recibirlo.
                                    </p>
                                </div>
                            <?php elseif ($pedido['estado'] === 'entregado'): ?>
                                <div class="bg-green-50 border-l-4 border-green-400 rounded-r-lg p-4 mt-4">
                                    <p class="text-sm text-green-800">
                                        <strong>✅</strong> ¡Tu pedido ha sido entregado! ¡Disfruta de tus buñuelos.
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-orange-500 to-orange-600 text-center py-6 w-full">
        <p class="text-white font-medium">PanExpress - Todos los derechos reservados © 2025</p>
    </footer>

</body>
</html>
