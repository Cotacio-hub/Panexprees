<?php
session_start();
$titulo = "Política de Privacidad - PanExpress";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .gradient-text {
            background: linear-gradient(90deg, #ea580c, #f59e0b);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .section-title {
            color: #1f2937; /* gray-800 */
        }
        .section-divider {
            border: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #f97316, transparent);
            margin: 2rem 0;
        }
        .back-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: linear-gradient(135deg, #ea580c, #f59e0b);
            color: white;
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2), 0 2px 4px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 50;
            border: none;
            cursor: pointer;
            outline: none;
        }
        .back-to-top:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
        }
        .back-to-top:active {
            transform: translateY(-2px) scale(0.98);
        }
        .privacy-badge {
            background: linear-gradient(135deg, #fef3c7, #ffedd5);
            border-left: 4px solid #f59e0b;
        }
    </style>
</head>
<body class="bg-gradient-to-b from-orange-50 to-white min-h-screen">
    <!-- Barra de navegación -->
    <nav class="bg-gradient-to-r from-orange-600 to-orange-700 shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="index.php" class="flex items-center space-x-2">
                    <div class="bg-white rounded-full p-1.5">
                        <span class="text-orange-600 font-bold text-lg">PE</span>
                    </div>
                    <span class="text-black font-bold text-xl">PanExpress</span>
                </a>
                <div class="hidden md:flex space-x-3">
                    <a href="index.php" class="relative px-5 py-2.5 text-orange-50 font-medium bg-orange-700/80 hover:bg-orange-600 rounded-full transition-all duration-300 ease-in-out transform hover:scale-105 hover:shadow-lg hover:shadow-orange-500/20 group">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-home mr-2 text-sm"></i>Inicio
                        </span>
                    </a>
                    <a href="historia_bunuelo.php" class="relative px-5 py-2.5 text-orange-50 font-medium bg-orange-700/80 hover:bg-orange-600 rounded-full transition-all duration-300 ease-in-out transform hover:scale-105 hover:shadow-lg hover:shadow-orange-500/20 group">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-book mr-2 text-sm"></i>Historia
                        </span>
                    </a>
                    <a href="index.php#productos" class="relative px-5 py-2.5 text-orange-50 font-medium bg-orange-700/80 hover:bg-orange-600 rounded-full transition-all duration-300 ease-in-out transform hover:scale-105 hover:shadow-lg hover:shadow-orange-500/20 group">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-shopping-bag mr-2 text-sm"></i>Productos
                        </span>
                    </a>
                    <a href="contacto.php" class="relative px-5 py-2.5 text-orange-50 font-medium bg-orange-700/80 hover:bg-orange-600 rounded-full transition-all duration-300 ease-in-out transform hover:scale-105 hover:shadow-lg hover:shadow-orange-500/20 group">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-envelope mr-2 text-sm"></i>Contacto
                        </span>
                    </a>
                </div>
                <button class="md:hidden text-white bg-orange-700/90 hover:bg-orange-600 rounded-full p-3 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-400 shadow-md hover:shadow-lg hover:shadow-orange-500/30 transform hover:scale-105 active:scale-95" id="menuBtn" aria-label="Menú">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
            <!-- Menú móvil -->
            <div class="md:hidden hidden bg-orange-700/95 backdrop-blur-sm mb-3 p-2 rounded-2xl shadow-xl border border-orange-600/30" id="mobileMenu">
                <a href="index.php" class="flex items-center py-3 px-5 mb-1.5 rounded-xl bg-orange-600/30 hover:bg-orange-600/60 transition-all duration-200 group">
                    <div class="w-8 h-8 flex items-center justify-center bg-orange-500/20 group-hover:bg-orange-500/40 rounded-lg mr-3 transition-colors">
                        <i class="fas fa-home text-orange-100 text-sm"></i>
                    </div>
                    <span class="text-orange-50 font-medium">Inicio</span>
                </a>
                <a href="historia_bunuelo.php" class="flex items-center py-3 px-5 mb-1.5 rounded-xl bg-orange-600/30 hover:bg-orange-600/60 transition-all duration-200 group">
                    <div class="w-8 h-8 flex items-center justify-center bg-orange-500/20 group-hover:bg-orange-500/40 rounded-lg mr-3 transition-colors">
                        <i class="fas fa-book text-orange-100 text-sm"></i>
                    </div>
                    <span class="text-orange-50 font-medium">Historia</span>
                </a>
                <a href="index.php#productos" class="flex items-center py-3 px-5 mb-1.5 rounded-xl bg-orange-600/30 hover:bg-orange-600/60 transition-all duration-200 group">
                    <div class="w-8 h-8 flex items-center justify-center bg-orange-500/20 group-hover:bg-orange-500/40 rounded-lg mr-3 transition-colors">
                        <i class="fas fa-shopping-bag text-orange-100 text-sm"></i>
                    </div>
                    <span class="text-orange-50 font-medium">Productos</span>
                </a>
                <a href="contacto.php" class="flex items-center py-3 px-5 rounded-xl bg-orange-600/30 hover:bg-orange-600/60 transition-all duration-200 group">
                    <div class="w-8 h-8 flex items-center justify-center bg-orange-500/20 group-hover:bg-orange-500/40 rounded-lg mr-3 transition-colors">
                        <i class="fas fa-envelope text-orange-100 text-sm"></i>
                    </div>
                    <span class="text-orange-50 font-medium">Contacto</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="container mx-auto px-4 py-12 max-w-4xl">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Encabezado -->
            <div class="bg-gradient-to-r from-orange-600 to-orange-700 p-8 text-center">
                <h1 class="text-3xl md:text-4xl font-bold text-black mb-2">Política de Privacidad</h1>
                <p class="text-orange-100">Última actualización: 19 de Septiembre de 2025</p>
            </div>

            <!-- Contenido -->
            <div class="p-8">
                <div class="prose max-w-none">
                    <div class="privacy-badge p-4 rounded-lg mb-6">
                        <p class="text-amber-900 font-medium">
                            <i class="fas fa-shield-alt text-amber-600 mr-2"></i>
                            En PanExpress protegemos y respetamos tu privacidad. Esta política explica cómo recopilamos, usamos y protegemos tu información personal.
                        </p>
                    </div>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">1. Información que Recopilamos</h2>
                    <p class="text-gray-700 mb-4">Podemos recopilar y procesar los siguientes datos sobre usted:</p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700">
                        <li><strong>Información de contacto:</strong> Nombre, dirección de correo electrónico, número de teléfono, dirección de entrega.</li>
                        <li><strong>Información del pedido:</strong> Historial de pedidos, preferencias de productos, métodos de pago.</li>
                        <li><strong>Datos de navegación:</strong> Dirección IP, tipo de navegador, páginas visitadas, tiempo de visita.</li>
                        <li><strong>Información de pago:</strong> Datos de tarjetas de crédito/débito procesados de forma segura a través de pasarelas de pago certificadas.</li>
                    </ul>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">2. Uso de la Información</h2>
                    <p class="text-gray-700 mb-4">Utilizamos su información para:</p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700">
                        <li>Procesar y gestionar sus pedidos.</li>
                        <li>Mejorar nuestros productos y servicios.</li>
                        <li>Enviar actualizaciones sobre su pedido y ofertas promocionales (solo si nos da su consentimiento).</li>
                        <li>Responder a sus consultas y brindar soporte al cliente.</li>
                        <li>Cumplir con nuestras obligaciones legales y regulatorias.</li>
                    </ul>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">3. Protección de Datos</h2>
                    <div class="space-y-4">
                        <p class="text-gray-700">Implementamos medidas de seguridad técnicas y organizativas para proteger sus datos personales contra:</p>
                        <ul class="list-disc pl-6 space-y-2 text-gray-700">
                            <li>Acceso no autorizado o divulgación.</li>
                            <li>Alteración, destrucción o pérdida accidental.</li>
                            <li>Procesamiento no autorizado.</li>
                        </ul>
                        <p class="text-gray-700">Utilizamos cifrado SSL para proteger la transmisión de datos sensibles.</p>
                    </div>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">4. Divulgación a Terceros</h2>
                    <p class="text-gray-700">No vendemos ni alquilamos su información personal. Podemos compartir información con:</p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 mt-2">
                        <li>Proveedores de servicios que nos ayudan en nuestras operaciones (ej: procesadores de pago, servicios de entrega).</li>
                        <li>Autoridades competentes cuando lo exija la ley.</li>
                        <li>En caso de fusión, adquisición o venta de activos, notificaremos sobre cualquier cambio en la propiedad.</li>
                    </ul>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">5. Sus Derechos</h2>
                    <p class="text-gray-700">Usted tiene derecho a:</p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 mt-2">
                        <li>Acceder a sus datos personales.</li>
                        <li>Solicitar la corrección de datos inexactos.</li>
                        <li>Solicitar la eliminación de sus datos (sujeto a nuestras obligaciones legales).</li>
                        <li>Oponerse al procesamiento de sus datos.</li>
                        <li>Solicitar la portabilidad de sus datos.</li>
                        <li>Retirar su consentimiento en cualquier momento.</li>
                    </ul>

                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg mt-8">
                        <h3 class="font-semibold text-blue-800 flex items-center">
                            <i class="fas fa-question-circle mr-2"></i> ¿Tiene preguntas sobre su privacidad?
                        </h3>
                        <p class="text-blue-700 mt-1">Póngase en contacto con nuestro Oficial de Protección de Datos en <a href="mailto:privacidad@panexpress.com" class="text-orange-600 hover:underline font-medium">privacidad@panexpress.com</a> o a través de nuestro <a href="contacto.php" class="text-orange-600 hover:underline font-medium">formulario de contacto</a>.</p>
                    </div>

                    <h2 id="cookies" class="text-2xl font-bold mt-8 mb-4 section-title">6. Uso de Cookies</h2>
                    <p class="text-gray-700 mb-4">Utilizamos cookies y tecnologías similares para mejorar su experiencia en nuestro sitio web:</p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700">
                        <li><strong>Cookies esenciales:</strong> Necesarias para el funcionamiento básico del sitio.</li>
                        <li><strong>Cookies de rendimiento:</strong> Nos ayudan a entender cómo interactúan los visitantes con nuestro sitio.</li>
                        <li><strong>Cookies de funcionalidad:</strong> Permiten recordar sus preferencias.</li>
                        <li><strong>Cookies de publicidad:</strong> Utilizadas para mostrar anuncios relevantes.</li>
                    </ul>
                    <p class="text-gray-700 mt-4">Puede gestionar sus preferencias de cookies a través de la configuración de su navegador.</p>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">7. Cambios en esta Política</h2>
                    <p class="text-gray-700">Podemos actualizar esta política ocasionalmente. Le notificaremos sobre cambios significativos publicando la nueva política en nuestro sitio web.</p>

                    <div class="border-t border-gray-200 mt-8 pt-6">
                        <p class="text-sm text-gray-500">Al utilizar nuestro sitio web y servicios, usted acepta los términos de esta política de privacidad.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Botón para volver arriba -->
    <a href="#" id="backToTop" class="back-to-top hidden">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Footer -->
    <footer class="bg-gradient-to-b from-orange-800 to-orange-900 text-white py-8 mt-12">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-orange-200 text-sm mb-4 md:mb-0">
                    © 2025 PanExpress. Todos los derechos reservados.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="terminos_condiciones.php" class="relative px-5 py-2.5 bg-white/10 hover:bg-white/20 text-white font-medium rounded-full text-sm transition-all duration-300 group">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-file-contract mr-2 text-orange-200"></i>Términos
                        </span>
                    </a>
                    <a href="politica_privacidad.php" class="relative px-5 py-2.5 bg-white/20 text-white font-medium rounded-full text-sm transition-all duration-300 group">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-shield-alt mr-2"></i>Privacidad
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Menú móvil
        document.getElementById('menuBtn').addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
            menu.classList.toggle('block');
        });

        // Botón para volver arriba
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.remove('hidden');
            } else {
                backToTopButton.classList.add('hidden');
            }
        });

        backToTopButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>
</html>
