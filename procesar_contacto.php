<?php
session_start();

// Configuración para el correo
$destinatario = "info@panexpress.com";
$asunto = "Nuevo mensaje de contacto desde PanExpress";

// Validar y limpiar datos del formulario
$nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING) ?? '';
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '';
$telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING) ?? '';
$asunto_mensaje = filter_input(INPUT_POST, 'asunto', FILTER_SANITIZE_STRING) ?? '';
$mensaje = filter_input(INPUT_POST, 'mensaje', FILTER_SANITIZE_STRING) ?? '';

// Validaciones
$errores = [];

if (empty($nombre)) {
    $errores[] = "El campo nombre es obligatorio.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "Por favor, ingresa un correo electrónico válido.";
}

if (empty($asunto_mensaje)) {
    $errores[] = "Por favor, especifica un asunto para tu mensaje.";
}

if (empty($mensaje)) {
    $errores[] = "El campo mensaje es obligatorio.";
}

// Si hay errores, redirigir de vuelta al formulario
if (!empty($errores)) {
    $_SESSION['errores_contacto'] = $errores;
    $_SESSION['datos_formulario'] = [
        'nombre' => $nombre,
        'email' => $email,
        'telefono' => $telefono,
        'asunto' => $asunto_mensaje,
        'mensaje' => $mensaje
    ];
    header('Location: contacto.php');
    exit;
}

// Construir el mensaje de correo
$contenido = "Has recibido un nuevo mensaje a través del formulario de contacto de PanExpress:\n\n";
$contenido .= "Nombre: $nombre\n";
$contenido .= "Email: $email\n";
$contenido .= "Teléfono: " . ($telefono ?: "No especificado") . "\n\n";
$contenido .= "Asunto: $asunto_mensaje\n\n";
$contenido .= "Mensaje:\n$mensaje\n\n";
$contenido .= "---\n";
$contenido .= "Este mensaje fue enviado desde el formulario de contacto de PanExpress.";

// Cabeceras del correo
$cabeceras = "From: $nombre <$email>\r\n";
$cabeceras .= "Reply-To: $email\r\n";
$cabeceras .= "X-Mailer: PHP/" . phpversion();

// Enviar el correo
$enviado = mail($destinatario, $asunto, $contenido, $cabeceras);

// Redirigir con mensaje de éxito o error
if ($enviado) {
    $_SESSION['mensaje_exito'] = "¡Gracias por contactarnos, $nombre! Hemos recibido tu mensaje y nos pondremos en contacto contigo lo antes posible.";
} else {
    $_SESSION['errores_contacto'] = ["Lo sentimos, ha ocurrido un error al enviar tu mensaje. Por favor, inténtalo de nuevo más tarde."];
}

header('Location: contacto.php');
exit;
?>
