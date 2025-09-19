<?php
// Verificar si está logueado como administrador
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Incluir la conexión a la base de datos
require_once 'db.php';

// Obtener los datos del POST
$data = json_decode(file_get_contents('php://input'), true);
$clienteId = $data['cliente_id'] ?? null;
$nuevoEstado = $data['nuevo_estado'] ?? null;

// Validar los datos
if (!$clienteId || !is_numeric($clienteId) || !is_numeric($nuevoEstado)) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
    exit;
}

try {
    // Actualizar el estado del cliente
    $stmt = $conexion->prepare("UPDATE cliente SET estado = ? WHERE cod_cliente = ?");
    $stmt->bind_param("ii", $nuevoEstado, $clienteId);
    $result = $stmt->execute();
    
    if ($result) {
        echo json_encode([
            'success' => true, 
            'message' => 'Estado actualizado correctamente',
            'nuevo_estado' => $nuevoEstado
        ]);
    } else {
        throw new Exception('Error al actualizar el estado del cliente');
    }
} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode([
        'success' => false, 
        'message' => 'Error en el servidor: ' . $e->getMessage()
    ]);
}

$conexion->close();
?>
