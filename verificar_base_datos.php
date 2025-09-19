<?php
include 'db.php';

echo "<h2>Verificando estructura de la base de datos...</h2>";

// Verificar si existe la tabla cliente
$result = $conexion->query("SHOW TABLES LIKE 'cliente'");
if ($result->num_rows == 0) {
    echo "<p style='color: red;'>❌ La tabla 'cliente' no existe.</p>";
    exit;
} else {
    echo "<p style='color: green;'>✅ La tabla 'cliente' existe.</p>";
}

// Verificar estructura de la tabla cliente
$result = $conexion->query("DESCRIBE cliente");
echo "<h3>Estructura actual de la tabla cliente:</h3>";
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Por defecto</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Verificar si existe el campo usuario
$result = $conexion->query("SHOW COLUMNS FROM cliente LIKE 'usuario'");
if ($result->num_rows == 0) {
    echo "<p style='color: red;'>❌ El campo 'usuario' no existe en la tabla cliente.</p>";
    echo "<p>Agregando campo 'usuario'...</p>";
    
    // Agregar el campo usuario
    $sql = "ALTER TABLE cliente ADD COLUMN usuario VARCHAR(50) UNIQUE NOT NULL AFTER apellido";
    if ($conexion->query($sql)) {
        echo "<p style='color: green;'>✅ Campo 'usuario' agregado exitosamente.</p>";
    } else {
        echo "<p style='color: red;'>❌ Error al agregar campo 'usuario': " . $conexion->error . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ El campo 'usuario' ya existe en la tabla cliente.</p>";
}

// Verificar tabla administrador
$result = $conexion->query("SHOW TABLES LIKE 'administrador'");
if ($result->num_rows == 0) {
    echo "<p style='color: red;'>❌ La tabla 'administrador' no existe.</p>";
} else {
    echo "<p style='color: green;'>✅ La tabla 'administrador' existe.</p>";
    
    // Verificar si existe el campo usuario en administrador
    $result = $conexion->query("SHOW COLUMNS FROM administrador LIKE 'usuario'");
    if ($result->num_rows == 0) {
        echo "<p style='color: red;'>❌ El campo 'usuario' no existe en la tabla administrador.</p>";
    } else {
        echo "<p style='color: green;'>✅ El campo 'usuario' existe en la tabla administrador.</p>";
    }
}

echo "<br><a href='index.php'>Volver al inicio</a>";
?> 