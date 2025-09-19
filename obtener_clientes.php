<?php

include 'db.php';

try {

    $stmt = $conexion->prepare("SELECT * FROM cliente ORDER BY nombre, apellido");

    if (!$stmt) {
        throw new Exception("Error al preparar la consulta: " . $conexion->error);
    }

    $stmt->execute();
    $result = $stmt->get_result();


    $clientes = [];
    while ($row = $result->fetch_assoc()) {
        $clientes[] = $row;
    }

    $stmt->close();
} catch (Exception $e) {

    $_SESSION['error_admin'] = "Error al obtener clientes: " . $e->getMessage();
    $clientes = [];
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
