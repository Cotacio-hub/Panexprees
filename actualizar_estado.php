<?php
session_start();
include 'db.php';

// Verificar si está logueado como administrador
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pedido_id = (int)$_POST['pedido_id'];
    $nuevo_estado = $_POST['nuevo_estado'];
    
    // Validar estado válido
    $estados_validos = ['pendiente', 'solicitado', 'en_preparacion', 'en_camino', 'cancelado'];
    
    if (!in_array($nuevo_estado, $estados_validos)) {
        $_SESSION['error_admin'] = "Estado no válido.";
        header("Location: admin_panel.php");
        exit;
    }
    
    // Actualizar estado del pedido
    $stmt = $conexion->prepare("UPDATE pedido SET estado = ?, fecha_actualizacion = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->bind_param("si", $nuevo_estado, $pedido_id);
    
    if ($stmt->execute()) {
        // Registrar en log
        $admin_id = $_SESSION['admin_id'];
        $descripcion = "Cambió estado del pedido ID $pedido_id a: $nuevo_estado";
        
        $log_stmt = $conexion->prepare("INSERT INTO log_admin (admin_id, accion, descripcion, tabla_afectada, registro_id) VALUES (?, 'actualizar_estado', ?, 'pedido', ?)");
        $log_stmt->bind_param("isi", $admin_id, $descripcion, $pedido_id);
        $log_stmt->execute();
        
        $_SESSION['mensaje_admin'] = "Estado del pedido actualizado correctamente.";
    } else {
        $_SESSION['error_admin'] = "Error al actualizar el estado: " . $stmt->error;
    }
    
    header("Location: admin_panel.php");
    exit;
} else {
    header("Location: admin_panel.php");
    exit;
}
?>
