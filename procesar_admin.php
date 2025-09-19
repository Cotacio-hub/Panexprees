<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_rol'] !== 'super_admin') {
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'crear_admin':
            crearAdministrador();
            break;
        case 'editar_admin':
            editarAdministrador();
            break;
        case 'cambiar_estado':
            cambiarEstadoAdministrador();
            break;
        default:
            $_SESSION['error_admin'] = 'Acción no válida';
            header("Location: admin_usuarios.php");
            exit;
    }
} else {
    header("Location: admin_usuarios.php");
    exit;
}

function crearAdministrador() {
    global $conexion;
    
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';
    $rol = $_POST['rol'] ?? 'admin';
    
    if (empty($nombre) || empty($apellido) || empty($email) || empty($usuario) || empty($contrasena)) {
        $_SESSION['error_admin'] = 'Todos los campos son obligatorios';
        header("Location: admin_usuarios.php");
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_admin'] = 'El email no es válido';
        header("Location: admin_usuarios.php");
        exit;
    }
    
    
    $stmt = $conexion->prepare("SELECT id FROM administrador WHERE usuario = ? OR email = ?");
    $stmt->bind_param("ss", $usuario, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['error_admin'] = 'El usuario o email ya existe';
        header("Location: admin_usuarios.php");
        exit;
    }
    
    $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
    
   
    $stmt = $conexion->prepare("INSERT INTO administrador (nombre, apellido, email, usuario, contrasena, rol, activo, fecha_creacion) VALUES (?, ?, ?, ?, ?, ?, 1, NOW())");
    $stmt->bind_param("ssssss", $nombre, $apellido, $email, $usuario, $contrasena_hash, $rol);
    
    if ($stmt->execute()) {
        
        $admin_id = $conexion->insert_id;
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'N/A';
        $descripcion = "Creó nuevo administrador: $nombre $apellido ($usuario)";
        
        $log_stmt = $conexion->prepare("INSERT INTO log_admin (admin_id, accion, descripcion, ip_address, fecha_accion) VALUES (?, 'crear_admin', ?, ?, NOW())");
        $log_stmt->bind_param("iss", $_SESSION['admin_id'], $descripcion, $ip_address);
        $log_stmt->execute();
        
        $_SESSION['mensaje_admin'] = 'Administrador creado exitosamente';
    } else {
        $_SESSION['error_admin'] = 'Error al crear el administrador: ' . $stmt->error;
    }
    
    header("Location: admin_usuarios.php");
    exit;
}

function editarAdministrador() {
    global $conexion;
    
    $admin_id = $_POST['admin_id'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';
    $rol = $_POST['rol'] ?? 'admin';
    
    
    if (empty($admin_id) || empty($nombre) || empty($apellido) || empty($email) || empty($usuario)) {
        $_SESSION['error_admin'] = 'Los campos obligatorios no pueden estar vacíos';
        header("Location: admin_usuarios.php");
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_admin'] = 'El email no es válido';
        header("Location: admin_usuarios.php");
        exit;
    }
    
    
    $stmt = $conexion->prepare("SELECT id FROM administrador WHERE (usuario = ? OR email = ?) AND id != ?");
    $stmt->bind_param("ssi", $usuario, $email, $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['error_admin'] = 'El usuario o email ya existe';
        header("Location: admin_usuarios.php");
        exit;
    }
    
    
    if (!empty($contrasena)) {
        
        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $stmt = $conexion->prepare("UPDATE administrador SET nombre = ?, apellido = ?, email = ?, usuario = ?, contrasena = ?, rol = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $nombre, $apellido, $email, $usuario, $contrasena_hash, $rol, $admin_id);
    } else {
        
        $stmt = $conexion->prepare("UPDATE administrador SET nombre = ?, apellido = ?, email = ?, usuario = ?, rol = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $nombre, $apellido, $email, $usuario, $rol, $admin_id);
    }
    
    if ($stmt->execute()) {
        
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'N/A';
        $descripcion = "Editó administrador: $nombre $apellido ($usuario)";
        
        $log_stmt = $conexion->prepare("INSERT INTO log_admin (admin_id, accion, descripcion, ip_address, fecha_accion) VALUES (?, 'editar_admin', ?, ?, NOW())");
        $log_stmt->bind_param("iss", $_SESSION['admin_id'], $descripcion, $ip_address);
        $log_stmt->execute();
        
        $_SESSION['mensaje_admin'] = 'Administrador actualizado exitosamente';
    } else {
        $_SESSION['error_admin'] = 'Error al actualizar el administrador: ' . $stmt->error;
    }
    
    header("Location: admin_usuarios.php");
    exit;
}

function cambiarEstadoAdministrador() {
    global $conexion;
    
    $admin_id = $_POST['admin_id'] ?? '';
    $nuevo_estado = $_POST['nuevo_estado'] ?? '';
    
    if (empty($admin_id) || !in_array($nuevo_estado, ['0', '1'])) {
        $_SESSION['error_admin'] = 'Parámetros inválidos';
        header("Location: admin_usuarios.php");
        exit;
    }
    
    
    if ($admin_id == $_SESSION['admin_id']) {
        $_SESSION['error_admin'] = 'No puedes desactivar tu propia cuenta';
        header("Location: admin_usuarios.php");
        exit;
    }
    
    
    $stmt = $conexion->prepare("SELECT nombre, apellido, usuario FROM administrador WHERE id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    
    if (!$admin) {
        $_SESSION['error_admin'] = 'Administrador no encontrado';
        header("Location: admin_usuarios.php");
        exit;
    }
    

    $stmt = $conexion->prepare("UPDATE administrador SET activo = ? WHERE id = ?");
    $stmt->bind_param("ii", $nuevo_estado, $admin_id);
    
    if ($stmt->execute()) {
        
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'N/A';
        $estado_texto = $nuevo_estado == '1' ? 'activó' : 'desactivó';
        $descripcion = "$estado_texto administrador: {$admin['nombre']} {$admin['apellido']} ({$admin['usuario']})";
        
        $log_stmt = $conexion->prepare("INSERT INTO log_admin (admin_id, accion, descripcion, ip_address, fecha_accion) VALUES (?, 'cambiar_estado', ?, ?, NOW())");
        $log_stmt->bind_param("iss", $_SESSION['admin_id'], $descripcion, $ip_address);
        $log_stmt->execute();
        
        $_SESSION['mensaje_admin'] = 'Estado del administrador actualizado exitosamente';
    } else {
        $_SESSION['error_admin'] = 'Error al actualizar el estado: ' . $stmt->error;
    }
    
    header("Location: admin_usuarios.php");
    exit;
}
?> 