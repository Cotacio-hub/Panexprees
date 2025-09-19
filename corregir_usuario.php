<?php
include 'db.php';

echo "<h2>Corrigiendo campo usuario en tabla cliente...</h2>";

// Verificar si existe el campo usuario
$result = $conexion->query("SHOW COLUMNS FROM cliente LIKE 'usuario'");

if ($result->num_rows == 0) {
    echo "<p>El campo 'usuario' no existe. Agregándolo...</p>";
    
    // Agregar el campo usuario
    $sql = "ALTER TABLE cliente ADD COLUMN usuario VARCHAR(50) UNIQUE NOT NULL AFTER apellido";
    
    if ($conexion->query($sql)) {
        echo "<p style='color: green;'>✅ Campo 'usuario' agregado exitosamente.</p>";
        
        // Si hay clientes existentes, asignar un usuario temporal
        $result = $conexion->query("SELECT cod_cliente, nombre, apellido FROM cliente WHERE usuario IS NULL OR usuario = ''");
        if ($result->num_rows > 0) {
            echo "<p>Asignando usuarios temporales a clientes existentes...</p>";
            while ($row = $result->fetch_assoc()) {
                $usuario_temp = strtolower($row['nombre']) . $row['cod_cliente'];
                $update_sql = "UPDATE cliente SET usuario = ? WHERE cod_cliente = ?";
                $stmt = $conexion->prepare($update_sql);
                $stmt->bind_param("si", $usuario_temp, $row['cod_cliente']);
                if ($stmt->execute()) {
                    echo "<p>✅ Usuario asignado: " . $usuario_temp . " para " . $row['nombre'] . " " . $row['apellido'] . "</p>";
                }
            }
        }
    } else {
        echo "<p style='color: red;'>❌ Error al agregar campo 'usuario': " . $conexion->error . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ El campo 'usuario' ya existe en la tabla cliente.</p>";
}

echo "<br><a href='index.php'>Volver al inicio</a>";
?> 