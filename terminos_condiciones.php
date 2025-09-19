<?php
session_start();
$titulo = "Términos y Condiciones - PanExpress";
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
                        <span class="absolute inset-0 rounded-full bg-gradient-to-r from-orange-500 to-orange-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    </a>
                    <a href="historia_bunuelo.php" class="relative px-5 py-2.5 text-orange-50 font-medium bg-orange-700/80 hover:bg-orange-600 rounded-full transition-all duration-300 ease-in-out transform hover:scale-105 hover:shadow-lg hover:shadow-orange-500/20 group">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-book mr-2 text-sm"></i>Historia
                        </span>
                        <span class="absolute inset-0 rounded-full bg-gradient-to-r from-orange-500 to-orange-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    </a>
                    <a href="index.php#productos" class="relative px-5 py-2.5 text-orange-50 font-medium bg-orange-700/80 hover:bg-orange-600 rounded-full transition-all duration-300 ease-in-out transform hover:scale-105 hover:shadow-lg hover:shadow-orange-500/20 group">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-shopping-bag mr-2 text-sm"></i>Productos
                        </span>
                        <span class="absolute inset-0 rounded-full bg-gradient-to-r from-orange-500 to-orange-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    </a>
                    <a href="contacto.php" class="relative px-5 py-2.5 text-orange-50 font-medium bg-orange-700/80 hover:bg-orange-600 rounded-full transition-all duration-300 ease-in-out transform hover:scale-105 hover:shadow-lg hover:shadow-orange-500/20 group">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-envelope mr-2 text-sm"></i>Contacto
                        </span>
                        <span class="absolute inset-0 rounded-full bg-gradient-to-r from-orange-500 to-orange-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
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
                    <i class="fas fa-chevron-right text-orange-300 text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                </a>
                <a href="historia_bunuelo.php" class="flex items-center py-3 px-5 mb-1.5 rounded-xl bg-orange-600/30 hover:bg-orange-600/60 transition-all duration-200 group">
                    <div class="w-8 h-8 flex items-center justify-center bg-orange-500/20 group-hover:bg-orange-500/40 rounded-lg mr-3 transition-colors">
                        <i class="fas fa-book text-orange-100 text-sm"></i>
                    </div>
                    <span class="text-orange-50 font-medium">Historia</span>
                    <i class="fas fa-chevron-right text-orange-300 text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                </a>
                <a href="index.php#productos" class="flex items-center py-3 px-5 mb-1.5 rounded-xl bg-orange-600/30 hover:bg-orange-600/60 transition-all duration-200 group">
                    <div class="w-8 h-8 flex items-center justify-center bg-orange-500/20 group-hover:bg-orange-500/40 rounded-lg mr-3 transition-colors">
                        <i class="fas fa-shopping-bag text-orange-100 text-sm"></i>
                    </div>
                    <span class="text-orange-50 font-medium">Productos</span>
                    <i class="fas fa-chevron-right text-orange-300 text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                </a>
                <a href="contacto.php" class="flex items-center py-3 px-5 rounded-xl bg-orange-600/30 hover:bg-orange-600/60 transition-all duration-200 group">
                    <div class="w-8 h-8 flex items-center justify-center bg-orange-500/20 group-hover:bg-orange-500/40 rounded-lg mr-3 transition-colors">
                        <i class="fas fa-envelope text-orange-100 text-sm"></i>
                    </div>
                    <span class="text-orange-50 font-medium">Contacto</span>
                    <i class="fas fa-chevron-right text-orange-300 text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="container mx-auto px-4 py-12 max-w-4xl">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Encabezado -->
            <div class="bg-gradient-to-r from-orange-600 to-orange-700 p-8 text-center">
                <h1 class="text-3xl md:text-4xl font-bold text-black mb-2">Términos y Condiciones</h1>
                <p class="text-orange-100">Última actualización: 19 de Septiembre de 2025</p>
            </div>

            <!-- Contenido -->
            <div class="p-8">
                <div class="prose max-w-none">
                    <p class="text-gray-600 mb-6">
                        Bienvenido a PanExpress. Al acceder y utilizar nuestro sitio web y servicios, usted acepta cumplir con los siguientes términos y condiciones. Le recomendamos que los lea detenidamente antes de realizar cualquier pedido.
                    </p>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">1. Definiciones</h2>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700">
                        <li><strong>PanExpress</strong> se refiere a nuestro negocio de venta de buñuelos y productos de panadería.</li>
                        <li><strong>Cliente</strong> se refiere a cualquier persona que realice un pedido a través de nuestro sitio web o por otros medios.</li>
                        <li><strong>Productos</strong> se refiere a los bienes ofrecidos para la venta en nuestro sitio web.</li>
                        <li><strong>Sitio web</strong> se refiere a panexpress.com y todas sus páginas relacionadas.</li>
                    </ul>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">2. Pedidos y Pagos</h2>
                    <div class="space-y-4">
                        <p>2.1. Todos los pedidos están sujetos a disponibilidad de los productos.</p>
                        <p>2.2. Los precios mostrados en nuestro sitio web están en pesos colombianos (COP) e incluyen IVA cuando corresponda.</p>
                        <p>2.3. Aceptamos los siguientes métodos de pago: efectivo contra entrega, transferencia bancaria y tarjetas de crédito/débito a través de nuestra pasarela de pago segura.</p>
                        <p>2.4. Los pedidos se procesarán una vez confirmado el pago.</p>
                    </div>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">3. Entregas</h2>
                    <div class="space-y-4">
                        <p>3.1. Realizamos entregas en la zona de Bogotá y sus alrededores. Consulte nuestra política de cobertura para más detalles.</p>
                        <p>3.2. Los tiempos de entrega son estimados y pueden variar según la ubicación y las condiciones del tráfico.</p>
                        <p>3.3. Es responsabilidad del cliente proporcionar una dirección de entrega correcta y completa.</p>
                        <p>3.4. Para entregas programadas, se requiere un aviso previo de al menos 24 horas.</p>
                    </div>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">4. Política de Cancelación y Reembolsos</h2>
                    <div class="space-y-4">
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                            <h3 class="font-semibold text-red-800 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-2"></i> Política de Cancelación
                            </h3>
                            <p class="text-red-700 mt-1">Por la naturaleza de nuestros productos y para garantizar su frescura y calidad:</p>
                        </div>

                        <h3 class="text-lg font-semibold text-gray-800 mt-6">4.1 Cancelación de Pedidos</h3>
                        <ul class="list-disc pl-6 space-y-2 text-gray-700">
                            <li><strong>No se aceptan cancelaciones</strong> una vez realizado el pedido.</li>
                            <li>Al confirmar tu compra, aceptas que tu pedido entrará inmediatamente en proceso de preparación.</li>
                            <li>En caso de solicitar la cancelación, se aplicará un cargo del <strong>100% del valor total</strong> del pedido.</li>
                        </ul>

                        <h3 class="text-lg font-semibold text-gray-800 mt-6">4.2 Proceso de Reembolsos</h3>
                        <ul class="list-disc pl-6 space-y-2 text-gray-700">
                            <li>Los reembolsos se procesarán en un plazo de <strong>3 a 5 días hábiles</strong> desde la solicitud aprobada.</li>
                            <li>El tiempo de acreditación en tu cuenta dependerá de tu entidad bancaria (generalmente 1-3 días hábiles adicionales).</li>
                            <li>En caso de pagos con tarjeta, el reembolso se realizará a la misma tarjeta con la que se efectuó el pago.</li>
                        </ul>

                        <h3 class="text-lg font-semibold text-gray-800 mt-6">4.3 Política de Devoluciones</h3>
                        <p class="text-gray-700">Por la naturaleza perecedera de nuestros productos:</p>
                        <ul class="list-disc pl-6 space-y-2 text-gray-700 mt-2">
                            <li>No aceptamos devoluciones de productos que hayan salido de nuestras instalaciones, excepto en casos de productos defectuosos o errores en el pedido.</li>
                            <li>Si recibes un producto en mal estado o que no cumple con lo solicitado, notifícanos dentro de las <strong>2 horas posteriores a la entrega</strong> con fotos del producto para evaluar el caso.</li>
                            <li>En caso de error en tu pedido, nos comprometemos a reemplazarlo o reembolsar el importe correspondiente.</li>
                        </ul>

                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg mt-6">
                            <h3 class="font-semibold text-blue-800 flex items-center">
                                <i class="fas fa-headset mr-2"></i> ¿Necesitas ayuda?
                            </h3>
                            <p class="text-blue-700 mt-1">Para solicitar una cancelación o reportar algún inconveniente, contáctanos a través de nuestro <a href="contacto.php" class="text-orange-600 hover:underline font-medium">formulario de contacto</a> o al teléfono <span class="font-semibold">+57 123 456 7890</span>.</p>
                        </div>
                    </div>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">5. Responsabilidades del Cliente</h2>
                    <div class="space-y-4">
                        <p>5.1. El cliente es responsable de proporcionar información precisa y actualizada al realizar un pedido.</p>
                        <p>5.2. El cliente debe asegurarse de que haya alguien disponible para recibir el pedido en la dirección especificada.</p>
                        <p>5.3. Cualquier daño o pérdida después de la entrega es responsabilidad del cliente.</p>
                    </div>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">6. Privacidad y Protección de Datos</h2>
                    <p>Respetamos su privacidad y protegemos sus datos personales de acuerdo con nuestra <a href="politica_privacidad.php" class="text-orange-600 hover:underline">Política de Privacidad</a>.</p>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">7. Propiedad Intelectual</h2>
                    <p>Todos los contenidos del sitio web, incluyendo textos, gráficos, logotipos, imágenes y software, son propiedad de PanExpress y están protegidos por las leyes de propiedad intelectual.</p>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">8. Modificaciones a los Términos</h2>
                    <p>Nos reservamos el derecho de modificar estos términos y condiciones en cualquier momento. Los cambios entrarán en vigor inmediatamente después de su publicación en el sitio web.</p>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">9. Ley Aplicable</h2>
                    <p>Estos términos y condiciones se rigen por las leyes de la República de Colombia. Cualquier disputa estará sujeta a la jurisdicción exclusiva de los tribunales de Bogotá.</p>

                    <h2 class="text-2xl font-bold mt-8 mb-4 section-title">10. Contacto</h2>
                    <p>Si tiene alguna pregunta sobre estos términos y condiciones, por favor contáctenos a través de nuestro <a href="contacto.php" class="text-orange-600 hover:underline">formulario de contacto</a> o al correo electrónico info@panexpress.com.</p>

                    <div class="bg-orange-50 border-l-4 border-orange-500 text-orange-700 p-4 mt-8 rounded">
                        <p class="font-medium">Al realizar un pedido en PanExpress, usted confirma que ha leído, entendido y aceptado estos términos y condiciones en su totalidad.</p>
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
                        <span class="absolute inset-0 rounded-full bg-gradient-to-r from-orange-500/30 to-orange-600/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    </a>
                    <a href="#" class="relative px-5 py-2.5 bg-white/10 hover:bg-white/20 text-orange-200 hover:text-white font-medium rounded-full text-sm transition-all duration-300 group">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-shield-alt mr-2"></i>Privacidad
                        </span>
                        <span class="absolute inset-0 rounded-full bg-gradient-to-r from-orange-500/30 to-orange-600/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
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
