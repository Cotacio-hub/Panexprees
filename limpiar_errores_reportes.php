<?php
session_start();


unset($_SESSION['error_admin']);
unset($_SESSION['mensaje_admin']);

echo "Errores de sesión limpiados. <a href='admin_reportes.php'>Volver a reportes</a>";
?>
