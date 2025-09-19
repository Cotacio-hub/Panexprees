<?php
session_start();
include 'db.php';


if (!isset($_SESSION['cliente_id'])) {
    $_SESSION['errores_pedido'] = [" Debes iniciar sesión para hacer un pedido."];
    header("Location: index.php");
    exit;
}


$errores_pedido = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_bunuelo = trim($_POST['tipo_bunuelo']);
    $cantidad = (int)$_POST['cantidad'];
    $direccion_entrega = htmlspecialchars(trim($_POST['direccion_entrega']));
    $telefono = trim($_POST['telefono']);
    $notas = htmlspecialchars(trim($_POST['notas']));
    $cliente_id = $_SESSION['cliente_id'];

    
    if (empty($tipo_bunuelo)) {
        $errores_pedido[] = " Debes seleccionar un tipo de buñuelo.";
    }

    if ($cantidad < 1) {
        $errores_pedido[] = " La cantidad debe ser al menos 1.";
    } elseif ($cantidad > 50) {
        $errores_pedido[] = " La cantidad máxima es 50 unidades.";
    }

    if (empty($direccion_entrega)) {
        $errores_pedido[] = "La dirección de entrega es obligatoria.";
    }

    if (empty($telefono)) {
        $errores_pedido[] = " El teléfono es obligatorio.";
    } elseif (!preg_match("/^[0-9]{10}$/", $telefono)) {
        $errores_pedido[] = " El teléfono debe tener exactamente 10 dígitos.";
    }

    
    $tipos_validos = ['tradicional', 'queso', 'chocolate'];
    if (!empty($tipo_bunuelo) && !in_array($tipo_bunuelo, $tipos_validos)) {
        $errores_pedido[] = " Tipo de buñuelo no válido.";
    }

    
    if (!empty($errores_pedido)) {
        $_SESSION['errores_pedido'] = $errores_pedido;
        header("Location: index.php");
        exit;
    }

    
    $precios = [
        'tradicional' => 1500,
        'queso' => 3000,
        'chocolate' => 3500
    ];

    $precio_unitario = $precios[$tipo_bunuelo];
    $precio_total = $precio_unitario * $cantidad;

    
    $numero_pedido = 'PED-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

    
    $stmt = $conexion->prepare("INSERT INTO pedido (
      numero_pedido, cliente_id, tipo_bunuelo, cantidad, precio_unitario,
      precio_total, direccion_entrega, telefono, notas, estado
  ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente')");
  
  $stmt->bind_param("sisddssss", 
      $numero_pedido, $cliente_id, $tipo_bunuelo, $cantidad, 
      $precio_unitario, $precio_total, $direccion_entrega, $telefono, $notas);
  

    if ($stmt->execute()) {
        $pedido_id = $stmt->insert_id;
        
        
        $nombres_tipos = [
            'tradicional' => 'Buñuelo Colombiano',
            'queso' => 'Buñuelo Español',
            'chocolate' => 'Buñuelo Mexicano'
        ];
        
        $nombre_tipo = $nombres_tipos[$tipo_bunuelo];
        $precio_formateado = number_format($precio_total, 0, ',', '.');
        
        // Crear un array con los datos del pedido para la notificación
        $_SESSION['mensaje_pedido'] = [
            'numero_pedido' => $numero_pedido,
            'producto' => $nombre_tipo,
            'cantidad' => $cantidad . ' unidades',
            'total' => '$' . $precio_formateado . ' COP',
            'estado' => 'Pendiente',
            'mensaje' => 'Te contactaremos pronto para confirmar la entrega.'
        ];
        
        // También guardar en sesión para la página de estado
        $_SESSION['ultimo_pedido'] = [
            'numero' => $numero_pedido,
            'fecha' => date('d/m/Y H:i'),
            'producto' => $nombre_tipo,
            'cantidad' => $cantidad,
            'total' => $precio_total,
            'estado' => 'pendiente'
        ];
        
        
        unset($_SESSION['errores_pedido']);
        
        header("Location: index.php");
        exit;
    } else {
        
        $_SESSION['errores_pedido'] = ["X Error al procesar el pedido: " . htmlspecialchars($stmt->error)];
        header("Location: index.php");
        exit;
    }
} else {
    
    header("Location: index.php");
    exit;
}
?>
