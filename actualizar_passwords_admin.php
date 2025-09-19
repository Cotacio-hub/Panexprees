<?php
include 'db.php';

// Contraseña que queremos usar para ambos administradores
$password = 'admin123'; // Cambia esto por la contraseña que desees
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Actualizar contraseña del super admin
$stmt = $conexion->prepare("UPDATE administrador SET contrasena = ? WHERE usuario = 'superadmin'");
$stmt->bind_param("s", $password_hash);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "✅ Contraseña del Super Admin actualizada correctamente.<br>";
} else {
    echo "❌ Error al actualizar contraseña del Super Admin.<br>";
}

// Actualizar contraseña del admin
$stmt = $conexion->prepare("UPDATE administrador SET contrasena = ? WHERE usuario = 'admin'");
$stmt->bind_param("s", $password_hash);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "✅ Contraseña del Admin actualizada correctamente.<br>";
} else {
    echo "❌ Error al actualizar contraseña del Admin.<br>";
}

echo "<br><strong>Credenciales actualizadas:</strong><br>";
echo "Super Admin: superadmin / $password<br>";
echo "Admin: admin / $password<br>";
echo "<br><a href='admin_login.php'>Ir al login de administrador</a>";
?> 