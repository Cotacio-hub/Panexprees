<?php
session_start();

// Registrar el logout en los logs si hay un admin logueado
if (isset($_SESSION['admin_id'])) {
    include 'db.php';
    
    $admin_id = $_SESSION['admin_id'];
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'N/A';
    
    $stmt = $conexion->prepare("INSERT INTO log_admin (admin_id, accion, descripcion, ip_address, fecha_accion) VALUES (?, 'logout', 'Cierre de sesión del administrador', ?, NOW())");
    $stmt->bind_param("is", $admin_id, $ip_address);
    $stmt->execute();
}

// Destruir todas las variables de sesión
$_SESSION = array();

// Si se usa una cookie de sesión, destruirla
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir la sesión
session_destroy();

// Redirigir al inicio
header("Location: index.php");
exit;
?> 