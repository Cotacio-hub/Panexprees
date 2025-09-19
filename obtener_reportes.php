<?php

include 'db.php';

try {

    $stats = [];
    
    
    $stmt = $conexion->prepare("SELECT estado, COUNT(*) as total FROM pedido GROUP BY estado");
    if (!$stmt) {
        throw new Exception("Error al preparar consulta de pedidos por estado: " . $conexion->error);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $pedidos_por_estado = [];
    while ($row = $result->fetch_assoc()) {
        $pedidos_por_estado[] = $row;
    }
    $stmt->close();
    
    
    $stmt = $conexion->prepare("SELECT tipo_bunuelo, COUNT(*) as cantidad, SUM(precio_total) as total_ventas FROM pedido WHERE estado != 'cancelado' GROUP BY tipo_bunuelo");
    if (!$stmt) {
        throw new Exception("Error al preparar consulta de ventas por tipo: " . $conexion->error);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $ventas_por_tipo = [];
    while ($row = $result->fetch_assoc()) {
        $ventas_por_tipo[] = $row;
    }
    $stmt->close();
    
    
    $stmt = $conexion->prepare("
        SELECT 
            DATE_FORMAT(fecha_pedido, '%Y-%m') as mes,
            COUNT(*) as cantidad_pedidos,
            SUM(precio_total) as total_ventas
        FROM pedido 
        WHERE fecha_pedido >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        AND estado != 'cancelado'
        GROUP BY DATE_FORMAT(fecha_pedido, '%Y-%m')
        ORDER BY mes DESC
    ");
    if (!$stmt) {
        throw new Exception("Error al preparar consulta de ventas por mes: " . $conexion->error);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $ventas_por_mes = [];
    while ($row = $result->fetch_assoc()) {
        $ventas_por_mes[] = $row;
    }
    $stmt->close();
    
    
    $stmt = $conexion->prepare("
        SELECT c.nombre, c.apellido, c.usuario, COUNT(p.id) as total_pedidos, SUM(p.precio_total) as total_gastado
        FROM cliente c
        LEFT JOIN pedido p ON c.cod_cliente = p.cliente_id
        WHERE p.estado != 'cancelado' OR p.estado IS NULL
        GROUP BY c.cod_cliente
        ORDER BY total_pedidos DESC, total_gastado DESC
        LIMIT 10
    ");
    if (!$stmt) {
        throw new Exception("Error al preparar consulta de clientes activos: " . $conexion->error);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $clientes_activos = [];
    while ($row = $result->fetch_assoc()) {
        $clientes_activos[] = $row;
    }
    $stmt->close();
    
} catch (Exception $e) {
    
    $_SESSION['error_admin'] = "Error al obtener reportes: " . $e->getMessage();
    $pedidos_por_estado = [];
    $ventas_por_tipo = [];
    $ventas_por_mes = [];
    $clientes_activos = [];
}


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
