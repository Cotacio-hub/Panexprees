<?php
session_start();
include 'db.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['cliente_id'])) {
    header("Location: index.php");
    exit;
}

// Inicializar el array de errores
$errores = [];
$mensaje_exito = '';

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar el asunto
    $asunto = trim($_POST['asunto'] ?? '');
    if (empty($asunto)) {
        $errores[] = "El campo 'Asunto' es obligatorio.";
    }
    
    // Validar el mensaje
    $mensaje = trim($_POST['mensaje'] ?? '');
    if (empty($mensaje)) {
        $errores[] = "El campo 'Mensaje' es obligatorio.";
    } elseif (strlen($mensaje) < 10) {
        $errores[] = "El mensaje debe tener al menos 10 caracteres.";
    }
    
    // Procesar el archivo adjunto si se subió
    $archivo_adjunto = null;
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
        $archivo = $_FILES['archivo'];
        $nombre_archivo = $archivo['name'];
        $tipo_archivo = $archivo['type'];
        $tamano_archivo = $archivo['size'];
        $ruta_temporal = $archivo['tmp_name'];
        
        // Validar el tipo de archivo
        $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
        $extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));
        
        if (!in_array($extension, $extensiones_permitidas)) {
            $errores[] = "Tipo de archivo no permitido. Solo se permiten JPG, PNG, PDF, DOC y DOCX.";
        }
        
        // Validar el tamaño del archivo (máximo 5MB)
        $tamano_maximo = 5 * 1024 * 1024; // 5MB en bytes
        if ($tamano_archivo > $tamano_maximo) {
            $errores[] = "El archivo es demasiado grande. El tamaño máximo permitido es 5MB.";
        }
        
        // Mover el archivo a una ubicación permanente si no hay errores
        if (empty($errores)) {
            $directorio_archivos = 'archivos_soporte/';
            if (!is_dir($directorio_archivos)) {
                mkdir($directorio_archivos, 0777, true);
            }
            
            // Generar un nombre único para el archivo
            $nombre_unico = uniqid() . '_' . time() . '.' . $extension;
            $ruta_destino = $directorio_archivos . $nombre_unico;
            
            if (move_uploaded_file($ruta_temporal, $ruta_destino)) {
                $archivo_adjunto = $ruta_destino;
            } else {
                $errores[] = "Hubo un error al subir el archivo. Por favor, inténtalo de nuevo.";
            }
        }
    }
    
    // Si no hay errores, guardar en la base de datos
    if (empty($errores)) {
        try {
            $cliente_id = $_SESSION['cliente_id'];
            $fecha = date('Y-m-d H:i:s');
            $estado = 'pendiente'; // Estado inicial del ticket
            
            // Insertar en la base de datos
            $stmt = $conexion->prepare("INSERT INTO soporte (cliente_id, asunto, mensaje, archivo_adjunto, fecha_creacion, estado) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssss", $cliente_id, $asunto, $mensaje, $archivo_adjunto, $fecha, $estado);
            
            if ($stmt->execute()) {
                $mensaje_exito = "Tu solicitud de soporte ha sido enviada con éxito. Nos pondremos en contacto contigo pronto.";
                
                // Aquí podrías agregar el envío de un correo electrónico de notificación
                // mail('soporte@panexpress.com', 'Nueva solicitud de soporte', "Nueva solicitud de soporte de " . $_SESSION['nombre']);
                
                // Limpiar el formulario
                $_POST = [];
                
                // Redirigir para evitar reenvío del formulario
                $_SESSION['mensaje_exito'] = $mensaje_exito;
                header("Location: soporte_usuario.php?exito=1");
                exit;
            } else {
                $errores[] = "Hubo un error al enviar tu solicitud. Por favor, inténtalo de nuevo más tarde.";
            }
        } catch (Exception $e) {
            $errores[] = "Error en la base de datos: " . $e->getMessage();
        }
    }
}

// Si hay errores, mostrarlos en la sesión para mostrarlos al redirigir
if (!empty($errores)) {
    $_SESSION['errores_soporte'] = $errores;
    $_SESSION['datos_formulario'] = $_POST;
    header("Location: soporte_usuario.php?error=1");
    exit;
}
?>
