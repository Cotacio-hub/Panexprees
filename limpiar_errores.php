<?php
session_start();


unset($_SESSION['errores_login']);
unset($_SESSION['cedula_ingresada']);


header("Location: index.php");
exit;
?> 