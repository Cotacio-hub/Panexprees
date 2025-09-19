<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historia del Buñuelo - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .timeline-item {
            position: relative;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -20px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #ea580c;
            border: 3px solid #f97316;
        }
        .timeline-item::after {
            content: '';
            position: absolute;
            left: -14px;
            top: 12px;
            width: 2px;
            height: calc(100% + 20px);
            background-color: #f97316;
        }
        .timeline-item:last-child::after {
            display: none;
        }
    </style>
</head>
<body class="min-h-screen bg-orange-50">

    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-orange-400 to-orange-500 shadow-md p-4 flex justify-between items-center">
        <?php if (isset($_SESSION['cliente_id'])): ?>
            <h1 class="text-2xl font-bold text-black">Hola, <?php echo ucfirst(htmlspecialchars($_SESSION['nombre'])); ?> 👋</h1>
        <?php else: ?>
            <h1 class="text-2xl font-bold text-black">PanExpress</h1>
        <?php endif; ?>
        <div class="flex items-center gap-3">
            <a href="index.php" class="bg-white text-orange-700 hover:bg-orange-50 border-2 border-orange-500 font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md flex items-center gap-2">
                <span class="text-lg">🏠</span> Inicio
            </a>
            <?php if (isset($_SESSION['cliente_id'])): ?>
                <button onclick="window.location.href='index.php#pedido'" class="bg-white text-orange-700 hover:bg-orange-50 border-2 border-orange-500 font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md flex items-center gap-2">
                    <span class="text-lg">🛒</span> Hacer Pedido
                </button>
                <a href="ver_estado.php" class="bg-white text-orange-700 hover:bg-orange-50 border-2 border-orange-500 font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md flex items-center gap-2">
                    <span class="text-lg">📋</span> Mis Pedidos
                </a>
                <a href="logout.php" class="bg-orange-600 hover:bg-orange-700 text-white font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg flex items-center gap-2">
                    <span class="text-lg">🚪</span> Cerrar sesión
                </a>
            <?php else: ?>
                <button onclick="window.location.href='index.php'" class="bg-orange-600 hover:bg-orange-700 text-white font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                    Iniciar sesión
                </button>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Header -->
    <header class="bg-gradient-to-r from-orange-500 to-orange-600 text-black py-16">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h1 class="text-5xl font-bold mb-4 text-black">📖 Historia del Buñuelo</h1>
            <p class="text-xl">Descubre los orígenes y la evolución de este delicioso manjar que ha conquistado paladares alrededor del mundo</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-8">
        
        <!-- Introducción -->
        <section class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold text-black mb-4">¿Qué es el Buñuelo?</h2>
            <p class="text-lg text-gray-700 leading-relaxed mb-4">
                El buñuelo es una masa frita dulce o salada, típica de la gastronomía española y latinoamericana. 
                Se elabora con harina de trigo, agua, sal y levadura, formando pequeñas bolas que se fríen en aceite 
                hasta que adquieren un color dorado característico.
            </p>
            <p class="text-lg text-gray-700 leading-relaxed">
                Su textura esponjosa por dentro y crujiente por fuera, junto con su versatilidad para ser dulce o salado, 
                lo han convertido en un alimento muy popular en festividades y celebraciones.
            </p>
        </section>

        <!-- Línea de tiempo -->
        <section class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold text-black mb-6">⏰ Línea de Tiempo</h2>
            
            <div class="space-y-8 ml-8">
                <div class="timeline-item">
                    <h3 class="text-xl font-semibold text-black mb-2">Siglo XVI - Orígenes Árabes</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Los buñuelos tienen sus raíces en la cocina árabe, donde se preparaban con harina, agua y miel. 
                        Los árabes los introdujeron en la Península Ibérica durante la ocupación musulmana.
                    </p>
                </div>

                <div class="timeline-item">
                    <h3 class="text-xl font-semibold text-black mb-2">Siglo XVII - Expansión en España</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Se popularizaron en toda España, especialmente en Andalucía. Se convirtieron en un alimento 
                        típico de las celebraciones navideñas y festividades religiosas.
                    </p>
                </div>

                <div class="timeline-item">
                    <h3 class="text-xl font-semibold text-black mb-2">Siglo XVIII - Llegada a América</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Los conquistadores españoles llevaron los buñuelos al Nuevo Mundo, donde se adaptaron a los 
                        ingredientes locales y se crearon nuevas variaciones.
                    </p>
                </div>

                <div class="timeline-item">
                    <h3 class="text-xl font-semibold text-black mb-2">Siglo XIX - Diversificación</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Aparecieron múltiples variaciones: con queso, rellenos de dulce, con diferentes tipos de harina 
                        y técnicas de preparación únicas en cada región.
                    </p>
                </div>

                <div class="timeline-item">
                    <h3 class="text-xl font-semibold text-black mb-2">Siglo XX - Globalización</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Los buñuelos se extendieron por todo el mundo, adaptándose a las culturas locales y convirtiéndose 
                        en un símbolo de tradición y festividad en muchos países.
                    </p>
                </div>
            </div>
        </section>

        <!-- Tipos de Buñuelos -->
        <section class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold text-black mb-6">🌍 Tipos de Buñuelos en el Mundo</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-orange-50 p-6 rounded-lg">
                    <h3 class="text-xl font-semibold text-black mb-3">🇪🇸 España</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• <strong>Buñuelos de Viento:</strong> Dulces y esponjosos</li>
                        <li>• <strong>Buñuelos de Bacalao:</strong> Salados con pescado</li>
                        <li>• <strong>Buñuelos de Calabaza:</strong> Típicos de Valencia</li>
                    </ul>
                </div>

                <div class="bg-orange-50 p-6 rounded-lg">
                    <h3 class="text-xl font-semibold text-black mb-3">🇨🇴 Colombia</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• <strong>Buñuelos Colombianos:</strong> Con queso costeño</li>
                        <li>• <strong>Buñuelos de Yuca:</strong> Con harina de yuca</li>
                        <li>• <strong>Buñuelos de Plátano:</strong> Dulces y aromáticos</li>
                    </ul>
                </div>

                <div class="bg-orange-50 p-6 rounded-lg">
                    <h3 class="text-xl font-semibold text-black mb-3">🇲🇽 México</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• <strong>Buñuelos Mexicanos:</strong> Grandes y planos</li>
                        <li>• <strong>Buñuelos de Viento:</strong> Con canela y azúcar</li>
                        <li>• <strong>Buñuelos de Camote:</strong> Con batata</li>
                    </ul>
                </div>

                <div class="bg-orange-50 p-6 rounded-lg">
                    <h3 class="text-xl font-semibold text-black mb-3">🇻🇪 Venezuela</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• <strong>Buñuelos de Yuca:</strong> Con queso blanco</li>
                        <li>• <strong>Buñuelos de Plátano:</strong> Dulces y esponjosos</li>
                        <li>• <strong>Buñuelos de Cazabe:</strong> Con harina de yuca</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Curiosidades -->
        <section class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold text-black mb-6">🤔 Curiosidades</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-black mb-2">🎭 Festividades</h4>
                        <p class="text-gray-700">Los buñuelos son tradicionales en las fiestas de San José, Navidad y Semana Santa en muchos países.</p>
                    </div>
                    
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-black mb-2">🌱 Versatilidad</h4>
                        <p class="text-gray-700">Se pueden hacer dulces o salados, y se adaptan a cualquier ingrediente disponible.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-black mb-2">👨‍🍳 Técnica</h4>
                        <p class="text-gray-700">La clave está en la temperatura del aceite y en no sobrecargar la sartén para que se frían uniformemente.</p>
                    </div>
                    
                    <div class="bg-orange-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-black mb-2">🌍 Popularidad</h4>
                        <p class="text-gray-700">Existen variaciones en más de 20 países, cada una con su toque único y tradicional.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Nuestros Buñuelos -->
        <section class="bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold text-black mb-4">🍩 Nuestros Buñuelos en PanExpress</h2>
            <p class="text-lg mb-6">
                En PanExpress honramos la tradición del buñuelo ofreciendo las mejores variedades:
            </p>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <h3 class="text-xl font-semibold text-black mb-2">🇨🇴 Colombiano</h3>
                    <p>El clásico buñuelo colombiano con queso costeño, esponjoso y delicioso.</p>
                </div>
                
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <h3 class="text-xl font-semibold text-black mb-2">🇪🇸 Español</h3>
                    <p>Buñuelos de viento tradicionales, dulces y perfectos para cualquier ocasión.</p>
                </div>
                
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <h3 class="text-xl font-semibold text-black mb-2">🇲🇽 Mexicano</h3>
                    <p>Buñuelos mexicanos con canela y azúcar, crujientes y aromáticos.</p>
                </div>
            </div>
            
            <div class="text-center mt-6">
                <a href="index.php" class="bg-white text-yellow-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    🛒 ¡Ordena Ahora!
                </a>
            </div>
        </section>

        <!-- Receta Tradicional -->
        <section class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-3xl font-bold text-black mb-6">👨‍🍳 Receta Tradicional</h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-semibold text-yellow-700 mb-4">Ingredientes</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• 2 tazas de harina de trigo</li>
                        <li>• 1 taza de agua tibia</li>
                        <li>• 1 huevo</li>
                        <li>• 2 cucharadas de azúcar</li>
                        <li>• 1 cucharadita de sal</li>
                        <li>• 1 cucharadita de levadura</li>
                        <li>• Aceite para freír</li>
                        <li>• Azúcar glass para espolvorear</li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-semibold text-yellow-700 mb-4">Preparación</h3>
                    <ol class="space-y-3 text-gray-700">
                        <li>1. Mezclar la harina, azúcar, sal y levadura en un bowl.</li>
                        <li>2. Agregar el huevo y el agua tibia, amasar hasta obtener una masa suave.</li>
                        <li>3. Dejar reposar la masa por 30 minutos en un lugar cálido.</li>
                        <li>4. Formar pequeñas bolas del tamaño de una nuez.</li>
                        <li>5. Freír en aceite caliente hasta que estén dorados.</li>
                        <li>6. Escurrir en papel absorbente y espolvorear con azúcar glass.</li>
                    </ol>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-orange-500 text-center py-8 mt-12">
        <div class="max-w-4xl mx-auto px-4">
            <p class="text-black font-semibold mb-2">PanExpress - Preservando la Tradición del Buñuelo</p>
            <p class="text-yellow-800 text-sm">© 2025 Todos los derechos reservados</p>
        </div>
    </footer>

</body>
</html> 