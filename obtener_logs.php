<?php

include 'db.php';

try {
    
    $stmt = $conexion->prepare("
        SELECT l.*, a.nombre, a.apellido, a.usuario 
        FROM log_admin l 
        LEFT JOIN administrador a ON l.admin_id = a.id 
        ORDER BY l.fecha_accion DESC 
        LIMIT 100
    ");
    
    if (!$stmt) {
        throw new Exception("Error al preparar la consulta de logs: " . $conexion->error);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    
    $logs = [];
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    
    $_SESSION['error_admin'] = "Error al obtener logs: " . $e->getMessage();
    $logs = [];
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
