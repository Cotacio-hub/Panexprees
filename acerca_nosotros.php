<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca de Nosotros - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="min-h-screen bg-gradient-to-b from-orange-50 to-orange-100">

    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-orange-500 to-orange-600 shadow-lg p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-white">
            <span class="inline-flex items-center justify-center w-10 h-10 bg-white text-orange-600 rounded-full mr-2 font-bold text-xl">PE</span>
            PanExpress
        </h1>
        <div class="flex items-center gap-4">
            <a href="index.php" class="bg-white text-orange-600 hover:bg-orange-50 font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md flex items-center gap-2">
                <span class="text-lg">🏠</span> Inicio
            </a>
            <a href="historia_bunuelo.php" class="bg-white text-orange-600 hover:bg-orange-50 font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md flex items-center gap-2">
                <span class="text-lg">📖</span> Historia
            </a>
            <a href="acerca_nosotros.php" class="bg-white/20 hover:bg-white/30 text-white font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105 flex items-center gap-2">
                <span class="text-lg">ℹ️</span> Sobre Nosotros
            </a>
            <button onclick="window.location.href='index.php'" class="bg-white/10 hover:bg-white/20 text-white border border-white/30 font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 transform hover:scale-105">
                Iniciar sesión
            </button>
        </div>
    </nav>

  
    <header class="bg-gradient-to-r from-orange-500 to-orange-600 py-16">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h1 class="text-5xl font-bold mb-4 text-black">ℹ️ Acerca de Nosotros</h1>
            <p class="text-xl text-black/90">Conoce la historia, misión y valores que hacen de PanExpress tu mejor opción para buñuelos artesanales</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-8">
        
        <section class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold text-black mb-6">📖 Nuestra Historia</h2>
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <p class="text-lg text-gray-700 leading-relaxed mb-4">
                        PanExpress nació en 2020 con una misión clara: llevar los mejores buñuelos artesanales a tu mesa. 
                        Todo comenzó en una pequeña cocina familiar donde la tradición y la pasión por la repostería se unieron 
                        para crear algo extraordinario.
                    </p>
                    <p class="text-lg text-gray-700 leading-relaxed">
                        Lo que empezó como un hobby familiar se convirtió en un negocio próspero, gracias al amor de nuestros 
                        clientes y a la calidad inigualable de nuestros productos. Hoy, PanExpress es sinónimo de tradición, 
                        calidad y sabor auténtico.
                    </p>
                </div>
                <div class="bg-orange-50 p-6 rounded-lg border border-orange-100">
                    <h3 class="text-xl font-semibold text-black mb-4">🏆 Nuestros Logros</h3>
                    <ul class="space-y-3 text-gray-700">
                        <li>• <strong>+1000</strong> clientes satisfechos</li>
                        <li>• <strong>+5000</strong> buñuelos vendidos</li>
                        <li>• <strong>4.9/5</strong> calificación promedio</li>
                        <li>• <strong>3 años</strong> de experiencia</li>
                    </ul>
                </div>
            </div>
        </section>

        
        <section class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold text-black mb-6">🎯 Misión y Visión</h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-orange-50 p-6 rounded-lg border border-orange-100">
                    <h3 class="text-xl font-semibold text-black mb-4">🎯 Nuestra Misión</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Preservar y compartir la tradición del buñuelo artesanal, ofreciendo productos de la más alta calidad 
                        que conecten a las familias con sus raíces culturales, mientras creamos experiencias gastronómicas 
                        únicas y memorables.
                    </p>
                </div>
                
                <div class="bg-orange-50 p-6 rounded-lg border border-orange-100">
                    <h3 class="text-xl font-semibold text-black mb-4">👁️ Nuestra Visión</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Ser reconocidos como la empresa líder en la elaboración de buñuelos artesanales, expandiendo nuestra 
                        presencia a nivel nacional y manteniendo siempre la calidad, tradición y calidez que nos caracteriza.
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold text-black mb-6">💎 Nuestros Valores</h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-orange-50 p-6 rounded-lg text-center border border-orange-100 hover:shadow-md transition-shadow">
                    <div class="text-4xl mb-4">🏺</div>
                    <h3 class="text-lg font-semibold text-black mb-2">Tradición</h3>
                    <p class="text-gray-700 text-sm">Respetamos y preservamos las recetas tradicionales que han pasado de generación en generación.</p>
                </div>
                
                <div class="bg-orange-50 p-6 rounded-lg text-center border border-orange-100 hover:shadow-md transition-shadow">
                    <div class="text-4xl mb-4">⭐</div>
                    <h3 class="text-lg font-semibold text-black mb-2">Calidad</h3>
                    <p class="text-gray-700 text-sm">Utilizamos solo los mejores ingredientes frescos y naturales en cada preparación.</p>
                </div>
                
                <div class="bg-orange-50 p-6 rounded-lg text-center border border-orange-100 hover:shadow-md transition-shadow">
                    <div class="text-4xl mb-4">❤️</div>
                    <h3 class="text-lg font-semibold text-black mb-2">Pasión</h3>
                    <p class="text-gray-700 text-sm">Cada buñuelo se elabora con amor y dedicación, como si fuera para nuestra propia familia.</p>
                </div>
                
                <div class="bg-orange-50 p-6 rounded-lg text-center border border-orange-100 hover:shadow-md transition-shadow">
                    <div class="text-4xl mb-4">🤝</div>
                    <h3 class="text-lg font-semibold text-black mb-2">Confianza</h3>
                    <p class="text-gray-700 text-sm">Construimos relaciones duraderas basadas en la transparencia y la honestidad.</p>
                </div>
                
                <div class="bg-orange-50 p-6 rounded-lg text-center border border-orange-100 hover:shadow-md transition-shadow">
                    <div class="text-4xl mb-4">🌱</div>
                    <h3 class="text-lg font-semibold text-black mb-2">Innovación</h3>
                    <p class="text-gray-700 text-sm">Combinamos tradición con técnicas modernas para ofrecer la mejor experiencia.</p>
                </div>
                
                <div class="bg-orange-50 p-6 rounded-lg text-center border border-orange-100 hover:shadow-md transition-shadow">
                    <div class="text-4xl mb-4">👥</div>
                    <h3 class="text-lg font-semibold text-black mb-2">Comunidad</h3>
                    <p class="text-gray-700 text-sm">Somos parte activa de nuestra comunidad, apoyando y creciendo juntos.</p>
                </div>
            </div>
        </section>

        
        <section class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold text-black mb-6">👨‍🍳 Nuestro Equipo</h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-orange-50 p-6 rounded-lg border border-orange-100">
                    <h3 class="text-xl font-semibold text-black mb-4">👨‍🍳 Chef Principal</h3>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        Con más de 15 años de experiencia en repostería tradicional, nuestro chef principal ha dedicado su vida 
                        a perfeccionar el arte del buñuelo. Su pasión por la tradición y su innovación constante nos permiten 
                        ofrecer productos únicos.
                    </p>
                    <p class="text-sm text-gray-600">
                        "Cada buñuelo cuenta una historia, y cada historia merece ser contada con el mejor sabor."
                    </p>
                </div>
                
                <div class="bg-orange-50 p-6 rounded-lg border border-orange-100">
                    <h3 class="text-xl font-semibold text-black mb-4">👩‍💼 Atención al Cliente</h3>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        Nuestro equipo de atención al cliente está comprometido con brindar la mejor experiencia posible. 
                        Desde el primer contacto hasta la entrega, nos aseguramos de que cada cliente se sienta valorado y especial.
                    </p>
                    <p class="text-sm text-gray-600">
                        "Tu satisfacción es nuestra mayor recompensa."
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold mb-6 text-black">🌟 ¿Por Qué Elegir PanExpress?</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white/10 hover:bg-white/20 p-6 rounded-lg transition-all duration-200">
                    <h3 class="text-xl font-semibold mb-2 text-white">🍩 Calidad Artesanal</h3>
                    <p>Cada buñuelo se elabora a mano, siguiendo recetas tradicionales y utilizando ingredientes frescos de la más alta calidad.</p>
                </div>
                
                <div class="bg-white/10 hover:bg-white/20 p-6 rounded-lg transition-all duration-200">
                    <h3 class="text-xl font-semibold mb-2 text-white">🚚 Entrega Rápida</h3>
                    <p>Nos comprometemos a entregar tus buñuelos frescos y calientes en el menor tiempo posible, respetando tu tiempo.</p>
                </div>
                
                <div class="bg-white/10 hover:bg-white/20 p-6 rounded-lg transition-all duration-200">
                    <h3 class="text-xl font-semibold mb-2 text-white">💰 Precios Justos</h3>
                    <p>Ofrecemos la mejor relación calidad-precio, sin comprometer la excelencia de nuestros productos.</p>
                </div>
                
                <div class="bg-white/10 hover:bg-white/20 p-6 rounded-lg transition-all duration-200">
                    <h3 class="text-xl font-semibold mb-2 text-white">🌍 Variedad Cultural</h3>
                    <p>Explora diferentes tipos de buñuelos de Colombia, España y México, cada uno con su sabor único y auténtico.</p>
                </div>
            </div>
        </section>

        <!-- Información de Contacto -->
        <section class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-3xl font-bold text-black mb-6">📞 Contáctanos</h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-semibold text-black mb-4">📍 Ubicación</h3>
                    <p class="text-gray-700 mb-4">
                        <strong>Dirección:</strong><br>
                        Calle Principal #123<br>
                        Barrio Centro<br>
                        Ciudad, Colombia
                    </p>
                    
                    <h3 class="text-xl font-semibold text-black mb-4">📱 Contacto</h3>
                    <p class="text-gray-700 mb-2">
                        <strong>Teléfono:</strong> +57 300 123 4567
                    </p>
                    <p class="text-gray-700 mb-2">
                        <strong>WhatsApp:</strong> +57 300 123 4567
                    </p>
                    <p class="text-gray-700 mb-4">
                        <strong>Email:</strong> info@panexpress.com
                    </p>
                </div>
                
                <div>
                    <h3 class="text-xl font-semibold text-black mb-4">🕒 Horarios de Atención</h3>
                    <div class="space-y-2 text-gray-700">
                        <p><strong>Lunes a Viernes:</strong> 8:00 AM - 8:00 PM</p>
                        <p><strong>Sábados:</strong> 9:00 AM - 6:00 PM</p>
                        <p><strong>Domingos:</strong> 10:00 AM - 4:00 PM</p>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-yellow-800 mb-4 mt-6">📱 Síguenos</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-full transition transform hover:scale-110">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white p-3 rounded-full transition transform hover:scale-110">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="bg-green-500 hover:bg-green-600 text-white p-3 rounded-full transition transform hover:scale-110">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-orange-500 to-orange-600 text-center py-8 mt-12 w-full">
        <div class="max-w-4xl mx-auto px-4">
            <p class="text-white font-medium mb-2">PanExpress - Preservando la Tradición del Buñuelo</p>
            <p class="text-white/90 text-sm"> 2025 Todos los derechos reservados</p>
        </div>
    </footer>

</body>
</html>