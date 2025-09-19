<?php
session_start();
$errores = $_SESSION['errores_contacto'] ?? [];
$datos = $_SESSION['datos_formulario'] ?? [
    'nombre' => '',
    'email' => '',
    'telefono' => '',
    'asunto' => '',
    'mensaje' => ''
];

// Limpiar los mensajes de error después de mostrarlos
unset($_SESSION['errores_contacto']);
unset($_SESSION['datos_formulario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gradient-to-b from-orange-50 to-white min-h-screen">
    <!-- Barra de navegación -->
    <nav class="bg-gradient-to-r from-orange-600 to-orange-700 shadow-lg p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="flex items-center space-x-2">
                <div class="bg-white rounded-full p-1.5">
                    <span class="text-orange-600 font-bold text-lg">PE</span>
                </div>
                <span class="text-white font-bold text-xl">PanExpress</span>
            </a>
            <div class="hidden md:flex space-x-6">
                <a href="index.php" class="text-orange-100 hover:text-white transition-colors">Inicio</a>
                <a href="historia_bunuelo.php" class="text-orange-100 hover:text-white transition-colors">Historia</a>
                <a href="index.php#productos" class="text-orange-100 hover:text-white transition-colors">Productos</a>
                <a href="acerca_nosotros.php" class="text-orange-100 hover:text-white transition-colors">Nosotros</a>
                <a href="contacto.php" class="text-white font-semibold border-b-2 border-yellow-300">Contacto</a>
            </div>
            <button class="md:hidden text-white" id="menuBtn">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
        <!-- Menú móvil -->
        <div class="md:hidden hidden bg-orange-700 mt-2 p-4 rounded-lg" id="mobileMenu">
            <a href="index.php" class="block py-2 text-orange-100 hover:text-white">Inicio</a>
            <a href="historia_bunuelo.php" class="block py-2 text-orange-100 hover:text-white">Historia</a>
            <a href="index.php#productos" class="block py-2 text-orange-100 hover:text-white">Productos</a>
            <a href="acerca_nosotros.php" class="block py-2 text-orange-100 hover:text-white">Nosotros</a>
            <a href="contacto.php" class="block py-2 text-white font-semibold">Contacto</a>
        </div>
    </nav>

    <!-- Encabezado de la página -->
    <header class="bg-gradient-to-r from-orange-600 to-orange-700 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Contáctanos</h1>
            <p class="text-xl text-orange-100 max-w-2xl mx-auto">¿Tienes alguna pregunta? Estamos aquí para ayudarte. Envíanos un mensaje y te responderemos lo antes posible.</p>
        </div>
    </header>

    <!-- Contenido principal -->
    <main class="container mx-auto px-4 py-12">
        <div class="max-w-6xl mx-auto">
            <?php if (isset($_SESSION['mensaje_exito'])): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded-r-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <p><?php echo htmlspecialchars($_SESSION['mensaje_exito']); ?></p>
                    </div>
                </div>
                <?php unset($_SESSION['mensaje_exito']); ?>
            <?php endif; ?>

            <?php if (!empty($errores)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded-r-lg">
                    <p class="font-bold">Por favor, corrige los siguientes errores:</p>
                    <ul class="list-disc list-inside mt-2">
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Formulario de contacto -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Envíanos un mensaje</h2>
                    <form action="procesar_contacto.php" method="POST" class="space-y-6">
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre completo *</label>
                            <input type="text" id="nombre" name="nombre" required 
                                   value="<?php echo htmlspecialchars($datos['nombre']); ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico *</label>
                                <input type="email" id="email" name="email" required
                                       value="<?php echo htmlspecialchars($datos['email']); ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                            </div>
                            <div>
                                <label for="telefono" class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                                <input type="tel" id="telefono" name="telefono"
                                       value="<?php echo htmlspecialchars($datos['telefono']); ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                            </div>
                        </div>

                        <div>
                            <label for="asunto" class="block text-sm font-medium text-gray-700 mb-1">Asunto *</label>
                            <input type="text" id="asunto" name="asunto" required
                                   value="<?php echo htmlspecialchars($datos['asunto']); ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                        </div>

                        <div>
                            <label for="mensaje" class="block text-sm font-medium text-gray-700 mb-1">Mensaje *</label>
                            <textarea id="mensaje" name="mensaje" rows="5" required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"><?php echo htmlspecialchars($datos['mensaje']); ?></textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                                <i class="fas fa-paper-plane mr-2"></i> Enviar mensaje
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Información de contacto -->
                <div class="space-y-8">
                    <div class="bg-white rounded-xl shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Información de contacto</h2>
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="bg-orange-100 p-3 rounded-full text-orange-600">
                                    <i class="fas fa-map-marker-alt text-lg"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-semibold text-gray-800">Dirección</h3>
                                    <p class="text-gray-600">Carrera 10 #25-30, Local 5<br>Bogotá, Colombia</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-orange-100 p-3 rounded-full text-orange-600">
                                    <i class="fas fa-phone-alt text-lg"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-semibold text-gray-800">Teléfono</h3>
                                    <a href="tel:+573001234567" class="text-orange-600 hover:text-orange-700 transition-colors">+57 300 123 4567</a>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-orange-100 p-3 rounded-full text-orange-600">
                                    <i class="fas fa-envelope text-lg"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-semibold text-gray-800">Correo electrónico</h3>
                                    <a href="mailto:info@panexpress.com" class="text-orange-600 hover:text-orange-700 transition-colors">info@panexpress.com</a>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-orange-100 p-3 rounded-full text-orange-600">
                                    <i class="fas fa-clock text-lg"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-semibold text-gray-800">Horario de atención</h3>
                                    <p class="text-gray-600">Lunes a Sábado: 7:00 AM - 8:00 PM<br>Domingo: 8:00 AM - 4:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Redes sociales -->
                    <div class="bg-white rounded-xl shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Síguenos</h2>
                        <div class="flex space-x-4">
                            <a href="#" class="bg-orange-100 hover:bg-orange-200 text-orange-600 p-4 rounded-full transition-colors duration-300 transform hover:-translate-y-1" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="bg-orange-100 hover:bg-orange-200 text-orange-600 p-4 rounded-full transition-colors duration-300 transform hover:-translate-y-1" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="bg-orange-100 hover:bg-orange-200 text-orange-600 p-4 rounded-full transition-colors duration-300 transform hover:-translate-y-1" aria-label="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="bg-orange-100 hover:bg-orange-200 text-orange-600 p-4 rounded-full transition-colors duration-300 transform hover:-translate-y-1" aria-label="WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Mapa -->
    <div class="container mx-auto px-4 pb-16">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.785093230176!2d-74.08174308473445!3d4.628746996636991!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3f9a3e1b1b1b1b%3A0x1b1b1b1b1b1b1b1b!2sCarrera%2010%20%2325-30%2C%20Bogot%C3%A1!5e0!3m2!1ses!2sco!4v1620000000000!5m2!1ses!2sco" 
                width="100%" 
                height="400" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy"
                class="rounded-lg">
            </iframe>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-b from-orange-800 to-orange-900 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-orange-200 text-sm mb-4 md:mb-0">
                    © 2025 PanExpress. Todos los derechos reservados.
                </p>
                <div class="flex space-x-6">
                    <a href="terminos_condiciones.php" class="text-orange-200 hover:text-white text-sm transition-colors">Términos y condiciones</a>
                    <a href="#" class="text-orange-200 hover:text-white text-sm transition-colors">Política de privacidad</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Script para el menú móvil -->
    <script>
        document.getElementById('menuBtn').addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
            menu.classList.toggle('block');
        });
    </script>
</body>
</html>
