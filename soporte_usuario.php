<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['cliente_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soporte al Cliente - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #f59e0b;
            --primary-dark: #d97706;
            --light: #fef3c7;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .nav-gradient {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Barra de navegación -->
    <nav class="nav-gradient shadow-lg p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-white">PanExpress</a>
            <div class="flex items-center space-x-4">
                <a href="index.php" class="text-white hover:bg-yellow-600 px-3 py-2 rounded">
                    <i class="fas fa-home mr-1"></i> Inicio
                </a>
                <a href="historia_bunuelo.php" class="text-white hover:bg-yellow-600 px-3 py-2 rounded">
                    <i class="fas fa-book mr-1"></i> Historia
                </a>
                <div class="relative group">
                    <button class="flex items-center text-white hover:bg-yellow-600 px-3 py-2 rounded">
                        <i class="fas fa-user-circle mr-1"></i> <?php echo htmlspecialchars($_SESSION['nombre']); ?>
                        <i class="fas fa-chevron-down ml-1 text-xs"></i>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 hidden group-hover:block">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user mr-2"></i> Mi Perfil
                        </a>
                        <a href="soporte_usuario.php" class="block px-4 py-2 text-sm bg-yellow-50 text-yellow-700">
                            <i class="fas fa-headset mr-2"></i> Soporte
                        </a>
                        <a href="logout.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-yellow-800 mb-2">Soporte al Cliente</h1>
            <p class="text-gray-600 mb-8">Estamos aquí para ayudarte con cualquier consulta o problema que tengas.</p>
            
            <!-- Tarjetas de ayuda -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-md card-hover">
                    <div class="text-yellow-600 text-3xl mb-4">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Llámanos</h3>
                    <p class="text-gray-600 mb-4">Nuestro equipo está disponible para atenderte.</p>
                    <a href="tel:+573001234567" class="inline-flex items-center text-yellow-700 font-medium">
                        <i class="fas fa-phone mr-2"></i> +57 300 123 4567
                    </a>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md card-hover">
                    <div class="text-yellow-600 text-3xl mb-4">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Escríbenos</h3>
                    <p class="text-gray-600 mb-4">Responde en menos de 24 horas hábiles.</p>
                    <a href="mailto:soporte@panexpress.com" class="inline-flex items-center text-yellow-700 font-medium">
                        <i class="fas fa-envelope mr-2"></i> soporte@panexpress.com
                    </a>
                </div>
            </div>
            
            <!-- Formulario de contacto -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-semibold text-yellow-800 mb-6">Envíanos un mensaje</h2>
                <form action="procesar_soporte.php" method="POST" class="space-y-4">
                    <div>
                        <label for="asunto" class="block text-sm font-medium text-gray-700 mb-1">Asunto</label>
                        <select id="asunto" name="asunto" class="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                            <option value="">Selecciona un asunto</option>
                            <option value="problema_pedido">Problema con mi pedido</option>
                            <option value="cambio_direccion">Cambio de dirección de entrega</option>
                            <option value="devolucion">Solicitud de devolución</option>
                            <option value="otro">Otra consulta</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="mensaje" class="block text-sm font-medium text-gray-700 mb-1">Mensaje</label>
                        <textarea id="mensaje" name="mensaje" rows="4" class="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" placeholder="Describe tu consulta en detalle..."></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Adjuntar archivo (opcional)</label>
                        <input type="file" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-yellow-50 file:text-yellow-700 hover:file:bg-yellow-100">
                        <p class="mt-1 text-xs text-gray-500">Puedes adjuntar capturas de pantalla u otros archivos (máx. 5MB)</p>
                    </div>
                    
                    <div class="pt-2">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-md font-medium transition duration-200">
                            <i class="fas fa-paper-plane mr-2"></i> Enviar Mensaje
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Preguntas frecuentes -->
            <div class="mt-12">
                <h2 class="text-2xl font-semibold text-yellow-800 mb-6">Preguntas Frecuentes</h2>
                
                <div class="space-y-4">
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium text-gray-900">¿Cómo hago un seguimiento de mi pedido?</h3>
                        <p class="mt-1 text-gray-600">Puedes hacer seguimiento de tu pedido a través del enlace de rastreo que se te envió por correo electrónico o mensaje de texto.</p>
                    </div>
                    
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium text-gray-900">¿Cuáles son los horarios de entrega?</h3>
                        <p class="mt-1 text-gray-600">Realizamos entregas de lunes a sábado de 8:00 AM a 8:00 PM. Los domingos y festivos no hay servicio de entrega.</p>
                    </div>
                    
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium text-gray-900">¿Qué métodos de pago aceptan?</h3>
                        <p class="mt-1 text-gray-600">Aceptamos pagos en efectivo contra entrega, tarjetas de crédito/débito y transferencias bancarias.</p>
                    </div>
                    
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium text-gray-900">¿Qué hago si mi pedido llegó en mal estado?</h3>
                        <p class="mt-1 text-gray-600">Por favor contáctanos de inmediato al +57 300 123 4567 o envía un correo a soporte@panexpress.com con fotos del producto y número de pedido.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pie de página -->
    <footer class="bg-yellow-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">PanExpress</h3>
                    <p class="text-yellow-200">Los mejores buñuelos de la ciudad, hechos con ingredientes frescos y tradición familiar.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Enlaces Rápidos</h4>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-yellow-200 hover:text-white">Inicio</a></li>
                        <li><a href="historia_bunuelo.php" class="text-yellow-200 hover:text-white">Nuestra Historia</a></li>
                        <li><a href="soporte_usuario.php" class="text-yellow-200 hover:text-white">Soporte</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contáctanos</h4>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-2 text-yellow-300"></i>
                            <span class="text-yellow-200">Calle 123 #45-67, Ciudad</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt mr-2 text-yellow-300"></i>
                            <a href="tel:+573001234567" class="text-yellow-200 hover:text-white">+57 300 123 4567</a>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-2 text-yellow-300"></i>
                            <a href="mailto:info@panexpress.com" class="text-yellow-200 hover:text-white">info@panexpress.com</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-yellow-700 mt-8 pt-6 text-center text-yellow-300 text-sm">
                <p>&copy; <?php echo date('Y'); ?> PanExpress. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
    
    <script>
        // Script para el menú desplegable del perfil
        document.addEventListener('DOMContentLoaded', function() {
            const profileButton = document.querySelector('.group button');
            const dropdownMenu = document.querySelector('.group .absolute');
            
            // Cerrar menú al hacer clic fuera
            document.addEventListener('click', function(e) {
                if (!profileButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>
