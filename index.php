<?php
session_start();

if (!isset($_SESSION['errores_login'])) {
    unset($_SESSION['errores_login']);
    unset($_SESSION['cedula_ingresada']);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        // Asegurarse de que AlpineJS esté disponible globalmente
        document.addEventListener('alpine:init', () => {
            // Configuración global de Alpine puede ir aquí
        });
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #f59e0b;  /* orange-500 */
            --primary-dark: #d97706;  /* orange-600 */
            --secondary: #ea580c;  /* orange-700 */
            --light: #fffbeb;  /* orange-50 */
            --accent: #9a3412;  /* orange-800 */
            --text: #431407;  /* orange-950 */
        }
        
        body {
            background: linear-gradient(135deg, #fffbeb 0%, #ffedd5 100%);
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
        }
        
        .error-message, .success-message {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .product-card {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            background: white;
        }
        
        .product-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .product-card img {
            transition: transform 0.5s ease;
        }
        
        .product-card:hover img {
            transform: scale(1.1);
        }
        
        .product-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .product-card:hover .product-overlay {
            opacity: 1;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .btn-secondary {
            background-color: var(--secondary);
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background-color: #7c2d12;
            transform: translateY(-2px);
        }
        
        .nav-gradient {
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
        }
        
        .footer-gradient {
            background: linear-gradient(90deg, var(--secondary) 0%, #4338ca 100%);
        }
        
        .social-btn {
            transition: all 0.3s ease;
        }
        
        .social-btn:hover {
            transform: translateY(-3px) scale(1.1);
        }
        
        .dropdown-menu {
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            pointer-events: none;
        }
        
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">
    <!-- Barra de navegación mejorada -->
    <nav class="nav-gradient shadow-lg p-4 flex justify-between items-center relative z-10">
        <div class="flex items-center space-x-3">
            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-white flex items-center justify-center shadow-md border-2 border-orange-400">
                <span class="text-orange-600 font-bold text-xl">PE</span>
            </div>
            <h1 class="text-2xl font-bold gradient-text">
                PanExpress
            </h1>
        </div>
        
        <div class="flex items-center gap-4">
            <a href="historia_bunuelo.php" class="bg-white/90 hover:bg-white text-gray-900 px-6 py-2.5 rounded-full font-medium shadow-sm hover:shadow-md transition-all duration-300 flex items-center border border-orange-100 hover:border-orange-200">
                <i class="fas fa-history mr-2 text-orange-600"></i>
                Historia del Buñuelo
            </a>
            
            <?php if (isset($_SESSION['cliente_id'])): ?>
                <!-- User Menu -->
                <div class="flex items-center space-x-3">
                    <!-- Order Button -->
                    <button onclick="abrirModalPedido()" class="hidden md:flex items-center bg-gradient-to-r from-orange-300 to-yellow-300 hover:from-orange-400 hover:to-yellow-400 text-gray-900 px-5 py-2.5 rounded-full font-semibold transition-all duration-300 shadow-md hover:shadow-lg hover:scale-105">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Hacer Pedido
                    </button>

                    <!-- User Dropdown -->
                    <div x-data="{ open: false }" @click.away="open = false" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 bg-white/90 hover:bg-white text-gray-900 px-4 py-2.5 rounded-full font-medium transition-all duration-200 border border-orange-100 hover:border-orange-200 focus:outline-none focus:ring-2 focus:ring-orange-200 shadow-sm hover:shadow">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-orange-400 to-yellow-500 text-white flex items-center justify-center text-lg font-semibold shadow-sm">
                                <?php echo strtoupper(substr(htmlspecialchars($_SESSION['nombre']), 0, 1)); ?>
                            </div>
                            <span class="hidden md:inline text-gray-700"><?php echo ucfirst(htmlspecialchars(explode(' ', $_SESSION['nombre'])[0])); ?></span>
                            <i class="fas fa-chevron-down text-xs text-gray-500 transition-transform duration-200" :class="{'transform rotate-180': open}"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-56 origin-top-right bg-white rounded-lg shadow-xl z-50 border border-gray-100 overflow-hidden">
                            
                            <!-- User Info -->
                            <div class="px-4 py-3 bg-gradient-to-r from-orange-50 to-yellow-50 border-b border-gray-100">
                                <p class="text-sm font-medium text-gray-900 truncate"><?php echo ucfirst(htmlspecialchars($_SESSION['nombre'])); ?></p>
                                <p class="text-xs text-orange-600 font-medium">Mi Cuenta</p>
                            </div>
                            
                            <!-- Menu Items -->
                            <div class="py-1">
                                <a href="ver_estado.php" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-orange-50 group transition-colors">
                                    <i class="fas fa-clipboard-list w-5 text-center text-orange-500 group-hover:text-orange-600 mr-3"></i>
                                    <span>Mis Pedidos</span>
                                    <i class="fas fa-chevron-right text-xs text-gray-300 group-hover:text-orange-400 ml-auto"></i>
                                </a>
                                
                                <a href="editar_perfil.php" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-orange-50 group transition-colors">
                                    <i class="fas fa-user-edit w-5 text-center text-orange-500 group-hover:text-orange-600 mr-3"></i>
                                    <span>Editar Perfil</span>
                                    <i class="fas fa-chevron-right text-xs text-gray-300 group-hover:text-orange-400 ml-auto"></i>
                                </a>
                                
                                <a href="soporte_usuario.php" class="flex items-center px-4 py-2.5 text-sm font-medium text-orange-700 bg-orange-50 group border-l-3 border-orange-500">
                                    <i class="fas fa-headset w-5 text-center text-orange-600 mr-3"></i>
                                    <span>Soporte</span>
                                    <i class="fas fa-chevron-right text-xs text-orange-400 ml-auto"></i>
                                </a>
                                
                                <div class="border-t border-gray-100 my-1"></div>
                                
                                <a href="logout.php" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 group transition-colors">
                                    <i class="fas fa-sign-out-alt w-5 text-center text-red-500 group-hover:text-red-600 mr-3"></i>
                                    <span class="font-medium">Cerrar sesión</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <a href="acerca_nosotros.php" class="bg-white/90 hover:bg-white text-gray-900 px-6 py-2.5 rounded-full font-medium shadow-sm hover:shadow-md transition-all duration-300 flex items-center border border-orange-100 hover:border-orange-200">
                    <i class="fas fa-info-circle mr-2 text-orange-600"></i>
                    Acerca de Nosotros
                </a>
                <button onclick="abrirModal()" class="bg-gradient-to-r from-orange-400 to-yellow-400 hover:from-orange-500 hover:to-yellow-500 text-gray-900 px-6 py-2.5 rounded-full font-semibold transition-all duration-300 shadow-md hover:shadow-lg flex items-center">
                    Iniciar sesión
                </button>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Mensajes de éxito/error -->
    <div class="container mx-auto px-4 mt-4">
        <?php if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="success-message bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-sm mb-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span><?php echo htmlspecialchars($_SESSION['mensaje_exito']); ?></span>
                </div>
            </div>
            <?php unset($_SESSION['mensaje_exito']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['mensaje_pedido'])): ?>
            <div class="fixed top-4 right-4 z-50 w-full max-w-md animate-fade-in-up">
                <div class="bg-white rounded-xl shadow-2xl overflow-hidden border border-orange-100 transform transition-all duration-300 hover:shadow-lg">
                    <!-- Header de la notificación -->
                    <div class="bg-gradient-to-r from-green-500 to-green-600 p-4 flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 flex items-center justify-center bg-white/20 rounded-full">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-lg font-bold text-white">¡Pedido Confirmado!</h3>
                            <p class="text-sm text-white/90">Tu pedido ha sido registrado con éxito</p>
                        </div>
                        <button onclick="this.parentElement.parentElement.parentElement.remove()" class="ml-auto text-white/70 hover:text-white transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Contenido del mensaje -->
                    <div class="p-4 text-gray-700">
                        <div class="space-y-2">
                            <?php 
                            // Extraer los datos del mensaje si es un array
                            if (is_array($_SESSION['mensaje_pedido'])) {
                                $mensaje = $_SESSION['mensaje_pedido'];
                            } else {
                                // Si es un string, intentamos convertirlo a array
                                parse_str(str_replace('<br>', '&', $_SESSION['mensaje_pedido']), $mensaje);
                            }
                            
                            // Mostrar cada elemento del mensaje
                            foreach ($mensaje as $key => $value): 
                                if (!empty($value) && $value !== 'Array'): 
                                    $icon = '';
                                    $label = ucfirst(str_replace('_', ' ', $key));
                                    
                                    // Asignar íconos según el tipo de información
                                    if (strpos(strtolower($key), 'núm') !== false || strpos(strtolower($key), 'pedido') !== false) {
                                        $icon = '<svg class="h-5 w-5 text-orange-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>';
                                    } elseif (strpos(strtolower($key), 'producto') !== false) {
                                        $icon = '<svg class="h-5 w-5 text-orange-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>';
                                    } elseif (strpos(strtolower($key), 'cantidad') !== false) {
                                        $icon = '<svg class="h-5 w-5 text-orange-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                        </svg>';
                                    } elseif (strpos(strtolower($key), 'total') !== false) {
                                        $icon = '<svg class="h-5 w-5 text-orange-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>';
                                    } elseif (strpos(strtolower($key), 'estado') !== false) {
                                        $icon = '<svg class="h-5 w-5 text-orange-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>';
                                    } else {
                                        $icon = '<svg class="h-5 w-5 text-orange-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>';
                                    }
                                    
                                    echo '<div class="flex items-start">';
                                    echo $icon;
                                    echo '<div><span class="font-medium text-gray-800">' . $label . ':</span> ' . $value . '</div>';
                                    echo '</div>';
                                endif;
                            endforeach; 
                            ?>
                        </div>
                        
                        <!-- Botón de acción -->
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <a href="ver_estado.php" class="inline-flex items-center px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
                                <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Ver estado de mi pedido
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Script para cerrar automáticamente después de 10 segundos -->
            <script>
                setTimeout(function() {
                    var notification = document.querySelector('.animate-fade-in-up');
                    if (notification) {
                        notification.style.opacity = '0';
                        notification.style.transform = 'translateY(-20px)';
                        setTimeout(function() {
                            notification.remove();
                        }, 300);
                    }
                }, 10000);
            </script>
            
            <?php 
            // Limpiar el mensaje después de mostrarlo
            unset($_SESSION['mensaje_pedido']); 
            ?>
        <?php endif; ?>
    </div>

    <!-- Hero Section -->
    <section class="py-16 text-center relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-orange-500 via-orange-400 to-orange-700 w-full h-full"></div>
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTTAgMGgxMDB2MTAwSDB6IiBmaWxsPSJub25lIi8+PHBhdGggZD0iTTUwIDUwYzAtMTMuOCAxMS4yLTI1IDI1LTI1czI1IDExLjIgMjUgMjUtMTEuMiAyNS0yNSAyNVM1MCA2My44IDUwIDUweiIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA1KSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNwYXR0ZXJuKSIvPjwvc3ZnPg==')] opacity-20"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <h2 class="text-4xl md:text-5xl font-bold text-black mb-4 drop-shadow-md">
                <?php if (isset($_SESSION['nombre'])): ?>
                    ¡Bienvenido a PanExpress, <?php echo htmlspecialchars(ucfirst(explode(' ', $_SESSION['nombre'])[0])); ?>!
                <?php else: ?>
                    ¡Bienvenido a PanExpress!
                <?php endif; ?>
            </h2>
            <p class="text-xl text-black/90 max-w-2xl mx-auto">
                <?php echo isset($_SESSION['nombre']) ? 'Gracias por volver a PanExpress' : 'La mejor tienda de buñuelos en línea, con los sabores auténticos de siempre' ?>
            </p>
            
            <?php if (!isset($_SESSION['cliente_id'])): ?>
                <button onclick="abrirModal()" class="mt-8 bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-full text-lg font-semibold shadow-lg transition-colors duration-200">
                    Comienza a disfrutar <i class="ml-2 fas fa-arrow-right"></i>
                </button>
            <?php endif; ?>
        </div>
    </section>

    <!-- Productos Section -->
    <section class="py-16 bg-gradient-to-b from-orange-50 to-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <span class="text-orange-500 font-semibold">Nuestra Selección</span>
                <h2 class="text-4xl font-bold text-orange-900 mb-4 relative inline-block">
                    Nuestros Buñuelos
                    <span class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-orange-500 rounded-full"></span>
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Deléitate con nuestra selección de buñuelos artesanales, preparados con los mejores ingredientes.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Producto 1 -->
                <div class="product-card group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="relative overflow-hidden">
                        <img src="img/bunuelos1.jpg.avif" alt="Buñuelo Colombiano" class="w-full h-64 object-cover transform group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                            <button onclick="abrirModalCompra('tradicional')" class="w-full bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 flex items-center justify-center space-x-2">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Comprar Ahora</span>
                            </button>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-orange-100 text-orange-800 text-xs font-semibold px-3 py-1 rounded-full">Popular</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-2">
                            <div class="flex text-orange-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <span class="text-gray-500 text-sm ml-2">(128)</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Buñuelo Colombiano</h3>
                        <p class="text-gray-600 mb-4">Tradicional y delicioso, hecho con queso costeño y una textura perfectamente esponjosa.</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-2xl font-bold text-orange-600">$1.500</span>
                                <span class="text-sm text-gray-400 line-through ml-2">$1.800</span>
                            </div>
                            <button onclick="abrirModalCompra('tradicional')" class="bg-orange-100 hover:bg-orange-200 text-orange-700 hover:text-orange-800 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-plus mr-2"></i>
                                <span>Agregar</span>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Producto 2 -->
                <div class="product-card group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="relative overflow-hidden">
                        <img src="img/bunuelos2.jpg.jpg" alt="Buñuelo Español" class="w-full h-64 object-cover transform group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                            <button onclick="abrirModalCompra('queso')" class="w-full bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 flex items-center justify-center space-x-2">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Comprar Ahora</span>
                            </button>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-orange-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Nuevo</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-2">
                            <div class="flex text-orange-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                            <span class="text-gray-500 text-sm ml-2">(96)</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Buñuelo Español</h3>
                        <p class="text-gray-600 mb-4">Elaborado con auténtico queso manchego y una selección de especias españolas que realzan su sabor único.</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-2xl font-bold text-orange-600">$3.000</span>
                                <span class="text-sm text-gray-400 line-through ml-2">$3.300</span>
                            </div>
                            <button onclick="abrirModalCompra('queso')" class="bg-orange-100 hover:bg-orange-200 text-orange-700 hover:text-orange-800 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-plus mr-2"></i>
                                <span>Agregar</span>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Producto 3 -->
                <div class="product-card group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="relative overflow-hidden">
                        <img src="img/bunuelos3.jpg.webp" alt="Buñuelo Mexicano" class="w-full h-64 object-cover transform group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                            <button onclick="abrirModalCompra('chocolate')" class="w-full bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 flex items-center justify-center space-x-2">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Comprar Ahora</span>
                            </button>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-orange-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Oferta</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-2">
                            <div class="flex text-orange-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="text-gray-500 text-sm ml-2">(215)</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Buñuelo Mexicano</h3>
                        <p class="text-gray-600 mb-4">Una deliciosa fusión de chocolate abuelita y canela de Ceylán que te transportará directamente a México.</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-2xl font-bold text-orange-600">$3.500</span>
                                <span class="text-sm text-gray-400 line-through ml-2">$3.800</span>
                            </div>
                            <button onclick="abrirModalCompra('chocolate')" class="bg-orange-100 hover:bg-orange-200 text-orange-700 hover:text-orange-800 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-plus mr-2"></i>
                                <span>Agregar</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Login -->
    <div id="modal-login" class="<?php echo (isset($_SESSION['errores_login']) && !empty($_SESSION['errores_login'])) ? '' : 'hidden'; ?> fixed inset-0 flex items-center justify-center bg-black/50 backdrop-blur-sm z-50 p-4 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden transform transition-all duration-300 scale-95 hover:scale-100">
            <!-- Header -->
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 text-center relative">
                <button onclick="cerrarModalLogin()" class="absolute top-4 right-4 text-white/80 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
                <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4 border-2 border-white/30">
                    <i class="fas fa-user-circle text-white text-4xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-white">Bienvenido de nuevo</h2>
                <p class="text-white/90 text-sm mt-1">Ingresa a tu cuenta para continuar</p>
            </div>

            <!-- Error Messages -->
            <?php if (isset($_SESSION['errores_login']) && !empty($_SESSION['errores_login'])): ?>
                <div class="mx-6 mt-6 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg flex items-start">
                    <i class="fas fa-exclamation-circle mt-0.5 mr-2"></i>
                    <div>
                        <?php 
                            echo is_array($_SESSION['errores_login']) ? 
                                 implode('<br>', $_SESSION['errores_login']) : 
                                 $_SESSION['errores_login']; 
                            unset($_SESSION['errores_login']);
                        ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <div class="p-6">
                <form action="procesar_login.php" method="POST" class="space-y-5">
                    <!-- Username Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre de Usuario</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-orange-400"></i>
                            </div>
                            <input type="text" name="usuario" required 
                                   class="pl-10 w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-orange-300 transition duration-200"
                                   placeholder="Ingresa tu nombre de usuario"
                                   autocomplete="username"
                                   value="<?php echo isset($_SESSION['usuario_ingresado']) ? htmlspecialchars($_SESSION['usuario_ingresado']) : ''; ?>">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="block text-sm font-medium text-gray-700">Contraseña</label>
                            <a href="#" class="text-xs text-orange-600 hover:text-orange-500 hover:underline transition-colors">
                                ¿Olvidaste tu contraseña?
                            </a>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-orange-400"></i>
                            </div>
                            <input type="password" name="contrasena" required 
                                   class="pl-10 w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-orange-300 transition duration-200"
                                   placeholder="••••••••">
                            <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600" onclick="togglePasswordVisibility(this)">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" name="recordar" class="h-4 w-4 text-orange-500 focus:ring-orange-400 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-600">Recordar mi sesión</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-medium rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center justify-center space-x-2">
                        <span>Iniciar Sesión</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">¿No tienes una cuenta?</span>
                    </div>
                </div>

                <!-- Register Link -->
                <a href="nuevo_registro.php" 
                   class="block w-full py-2.5 px-4 border-2 border-orange-500 text-orange-500 hover:bg-orange-50 font-medium rounded-xl text-center transition duration-200 flex items-center justify-center space-x-2">
                    <span>Crear Cuenta</span>
                    <i class="fas fa-user-plus"></i>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePasswordVisibility(button) {
            const input = button.previousElementSibling;
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // Close modal when clicking outside
        document.getElementById('modal-login').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModalLogin();
            }
        });
    </script>

    <!-- Modal Pedido Mejorado -->
    <div id="modal-pedido" class="hidden fixed inset-0 flex items-center justify-center bg-black/50 backdrop-blur-sm z-50 p-4 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 hover:scale-100">
            <!-- Header del Modal -->
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-4 text-center relative rounded-t-2xl">
                <button onclick="cerrarModalPedido()" class="absolute top-3 right-3 text-white/80 hover:text-white transition-colors">
                    <i class="fas fa-times"></i>
                </button>
                <h2 class="text-xl font-bold text-white"> Realizar Pedido</h2>
            </div>

            <!-- Mensajes de error -->
            <?php if (isset($_SESSION['errores_pedido']) && !empty($_SESSION['errores_pedido'])): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 m-4 rounded-lg shadow-sm">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">
                                Por favor corrige los siguientes errores:
                            </h3>
                            <div class="mt-1 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-0.5">
                                    <?php foreach ($_SESSION['errores_pedido'] as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <?php unset($_SESSION['errores_pedido']); ?>
            <?php endif; ?>

            <div class="p-4">
                <form action="procesar_pedido.php" method="POST" class="space-y-3" id="pedidoForm">
                    <!-- Mostrar Precio Total -->
                    <div class="bg-orange-50 rounded-lg p-4 border border-orange-100 mb-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">Total a pagar:</span>
                            <div class="flex items-center">
                                <span id="precio-total" class="text-2xl font-bold text-orange-600">$0</span>
                                <span class="text-xs text-gray-500 ml-1">COP</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">El precio incluye IVA</p>
                    </div>

                    <!-- Tipo de Buñuelo -->
                    <div class="mb-2">
                        <label for="tipo_bunuelo" class="block text-xs font-medium text-gray-700 mb-1">Tipo de Buñuelo</label>
                        <div class="relative">
                            <select id="tipo_bunuelo" name="tipo_bunuelo" required 
                                class="text-sm w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500 bg-white text-gray-800">
                                <option value="" disabled selected>Selecciona un tipo</option>
                                <option value="tradicional" data-precio="1500">Buñuelo colombiano - $1,500</option>
                                <option value="queso" data-precio="1800">Buñuelo de Español - $3,00</option>
                                <option value="chocolate" data-precio="2000">Buñuelo de Mexicano - $3,500</option>
                            </select>
                            <div class="absolute left-2.5 top-2.5 text-orange-500">
                                <i class="fas fa-utensils"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Selector de Cantidad -->
                    <div class="mb-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Cantidad</label>
                        <div class="flex items-center space-x-2">
                            <button type="button" onclick="cambiarCantidad(-1)" class="w-8 h-8 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-lg text-gray-600 hover:text-gray-900 transition-colors">
                                <i class="fas fa-minus text-xs"></i>
                            </button>
                            <input type="number" id="cantidad" name="cantidad" min="1" value="1" required 
                                class="w-full text-center p-1.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500 text-sm"
                                onchange="actualizarResumen()">
                            <button type="button" onclick="cambiarCantidad(1)" class="w-8 h-8 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-lg text-gray-600 hover:text-gray-900 transition-colors">
                                <i class="fas fa-plus text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Dirección de Entrega -->
                    <div class="mb-2">
                        <label for="direccion" class="block text-xs font-medium text-gray-700 mb-1">Dirección de entrega</label>
                        <div class="relative">
                            <input type="text" id="direccion" name="direccion_entrega" required 
                                class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500 text-sm" 
                                placeholder="Ej: Calle 123 #45-67">
                            <div class="absolute left-2.5 top-2.5 text-orange-500">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Teléfono de Contacto -->
                    <div class="mb-2">
                        <label for="telefono" class="block text-xs font-medium text-gray-700 mb-1">Teléfono de contacto</label>
                        <div class="relative">
                            <input type="tel" id="telefono" name="telefono" required 
                                class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500 text-sm" 
                                placeholder="Ej: 3001234567"
                                pattern="[0-9]{10,15}"
                                title="Por favor ingresa un número de teléfono válido (10-15 dígitos)">
                            <div class="absolute left-2.5 top-2.5 text-orange-500">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Notas Adicionales -->
                    <div class="mb-3">
                        <label for="notas" class="block text-xs font-medium text-gray-700 mb-1">Notas adicionales <span class="text-gray-400">(opcional)</span></label>
                        <div class="relative">
                            <textarea id="notas" name="notas" rows="2" 
                                class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500 text-sm" 
                                placeholder="Especificaciones adicionales"></textarea>
                            <div class="absolute top-2 left-2.5 text-orange-500">
                                <i class="fas fa-edit"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Botón de Confirmación -->
                    <div>
                        <button type="submit" 
                            class="w-full bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-medium py-2.5 px-4 rounded-lg shadow hover:shadow-md transition-all duration-200 focus:outline-none focus:ring-1 focus:ring-offset-1 focus:ring-orange-500 flex items-center justify-center space-x-2 text-sm">
                            <i class="fas fa-check-circle"></i>
                            <span>Confirmar Pedido</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script para el formulario de pedido -->
    <script>
        // Asegurar que el modal se cierre al presionar Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cerrarModalPedido();
            }
        });

        // Función para formatear moneda
        function formatearMoneda(monto) {
            return new Intl.NumberFormat('es-CO', {
                style: 'currency',
                currency: 'COP',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(monto).replace(/\s/g, ',');
        }

        // Actualizar el resumen del pedido
        function actualizarResumen() {
            const tipoSelect = document.getElementById('tipo_bunuelo');
            const cantidadInput = document.getElementById('cantidad');
            const resumenProducto = document.getElementById('resumen-producto');
            const resumenCantidad = document.getElementById('resumen-cantidad');
            const resumenTotal = document.getElementById('resumen-total');
            
            if (tipoSelect.value) {
                const opcionSeleccionada = tipoSelect.options[tipoSelect.selectedIndex];
                const precio = parseInt(opcionSeleccionada.getAttribute('data-precio'));
                const cantidad = parseInt(cantidadInput.value) || 1;
                const total = precio * cantidad;
                
                // Actualizar los elementos del resumen
                resumenProducto.textContent = opcionSeleccionada.text.split(' - ')[0];
                resumenCantidad.textContent = cantidad + (cantidad === 1 ? ' unidad' : ' unidades');
                resumenTotal.textContent = formatearMoneda(total);
            } else {
                resumenProducto.textContent = '-';
                resumenCantidad.textContent = '1 unidad';
                resumenTotal.textContent = formatearMoneda(0);
            }
        }

        // Cambiar la cantidad con los botones +/-
        function cambiarCantidad(delta) {
            const cantidadInput = document.getElementById('cantidad');
            let cantidad = parseInt(cantidadInput.value) || 1;
            cantidad += delta;
            
            // Asegurar que la cantidad no sea menor a 1
            if (cantidad < 1) cantidad = 1;
            
            cantidadInput.value = cantidad;
            actualizarResumen();
        }

        // Inicializar cuando se carga la página
        document.addEventListener('DOMContentLoaded', function() {
            // Actualizar el precio cuando cambia el tipo de buñuelo
            document.getElementById('tipo_bunuelo').addEventListener('change', actualizarResumen);
            
            // Actualizar el precio cuando cambia la cantidad
            document.getElementById('cantidad').addEventListener('input', actualizarResumen);
            
            // Actualizar el precio inicial
            actualizarResumen();
            
            // Cerrar el modal al hacer clic fuera de él
            document.getElementById('modal-pedido').addEventListener('click', function(e) {
                if (e.target === this) {
                    cerrarModalPedido();
                }
            });
        });

        // Función para abrir el modal de pedido
        function abrirModalPedido() {
            document.getElementById('modal-pedido').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Hacer scroll al principio del formulario
            setTimeout(() => {
                const modal = document.getElementById('modal-pedido').querySelector('div');
                modal.scrollTo(0, 0);
            }, 10);
        }

        // Función para cerrar el modal de pedido
        function cerrarModalPedido() {
            document.getElementById('modal-pedido').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    </script>

    <!-- Footer Mejorado -->
    <footer class="bg-gradient-to-b from-orange-800 to-orange-900 text-white mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Logo y descripción -->
                <div class="lg:col-span-2">
                    <div class="flex items-center mb-4">
                        <div class="bg-white rounded-full p-2 mr-3">
                            <span class="text-orange-600 font-bold text-xl">PE</span>
                        </div>
                        <h3 class="text-2xl font-bold bg-gradient-to-r from-yellow-300 to-yellow-100 bg-clip-text text-transparent">PanExpress</h3>
                    </div>
                    <p class="text-orange-100 mb-4">
                        Especialistas en la preparación artesanal de buñuelos colombianos con más de 20 años de tradición. Nuestros productos están hechos con ingredientes naturales y recetas tradicionales.
                    </p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-orange-200 hover:text-white transition-colors hover:scale-110 transform" aria-label="Facebook">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="text-orange-200 hover:text-white transition-colors hover:scale-110 transform" aria-label="Instagram">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="text-orange-200 hover:text-white transition-colors hover:scale-110 transform" aria-label="Twitter">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                    </div>
                </div>

                <!-- Enlaces rápidos -->
                <div>
                    <h4 class="text-lg font-bold mb-4 text-yellow-300 border-b border-yellow-500 pb-2">Explorar</h4>
                    <ul class="space-y-3">
                        <li><a href="index.php" class="flex items-center text-orange-100 hover:text-white transition-colors group">
                            <i class="fas fa-chevron-right text-xs mr-2 text-yellow-300 group-hover:translate-x-1 transition-transform"></i> Inicio
                        </a></li>
                        <li><a href="historia_bunuelo.php" class="flex items-center text-orange-100 hover:text-white transition-colors group">
                            <i class="fas fa-chevron-right text-xs mr-2 text-yellow-300 group-hover:translate-x-1 transition-transform"></i> Nuestra Historia
                        </a></li>
                        <li><a href="#productos" class="flex items-center text-orange-100 hover:text-white transition-colors group">
                            <i class="fas fa-chevron-right text-xs mr-2 text-yellow-300 group-hover:translate-x-1 transition-transform"></i> Nuestros Productos
                        </a></li>
                        <li><a href="acerca_nosotros.php" class="flex items-center text-orange-100 hover:text-white transition-colors group">
                            <i class="fas fa-chevron-right text-xs mr-2 text-yellow-300 group-hover:translate-x-1 transition-transform"></i> Sobre Nosotros
                        </a></li>
                    </ul>
                </div>

                <!-- Información de contacto -->
                <div>
                    <h4 class="text-lg font-bold mb-4 text-yellow-300 border-b border-yellow-500 pb-2">Contáctanos</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-phone-alt mt-1 mr-3 text-yellow-300"></i>
                            <div>
                                <p class="font-medium">Teléfono</p>
                                <a href="tel:+573001234567" class="text-orange-100 hover:text-white transition-colors">+57 300 123 4567</a>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-envelope mt-1 mr-3 text-yellow-300"></i>
                            <div>
                                <p class="font-medium">Correo</p>
                                <a href="mailto:info@panexpress.com" class="text-orange-100 hover:text-white transition-colors">info@panexpress.com</a>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-yellow-300"></i>
                            <div>
                                <p class="font-medium">Dirección</p>
                                <p class="text-orange-100">Carrera 10 #25-30, Local 5<br>Bogotá, Colombia</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-clock mt-1 mr-3 text-yellow-300"></i>
                            <div>
                                <p class="font-medium">Horario</p>
                                <p class="text-orange-100">Lun-Sáb: 7:00 AM - 8:00 PM<br>Dom: 8:00 AM - 4:00 PM</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Pie de página inferior -->
            <div class="border-t border-orange-700 mt-10 pt-6 flex flex-col md:flex-row justify-between items-center">
                <p class="text-orange-200 text-sm mb-4 md:mb-0">
                    © 2025 PanExpress. Todos los derechos reservados.
                </p>
                <div class="flex space-x-6">
                    <a href="terminos_condiciones.php" class="text-orange-200 hover:text-white text-sm transition-colors">Términos y condiciones</a>
                    <a href="politica_privacidad.php" class="text-orange-200 hover:text-white text-sm transition-colors">Política de privacidad</a>
                    <a href="politica_privacidad.php#cookies" class="text-orange-200 hover:text-white text-sm transition-colors">Política de cookies</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const precios = {
            'tradicional': 1500,
            'queso': 3000,
            'chocolate': 3500
        };

        function abrirModal() {
            document.getElementById('modal-login').classList.remove('hidden');
        }

        function cerrarModal() {
            document.getElementById('modal-login').classList.add('hidden');
            <?php if (isset($_SESSION['errores_login'])): ?>
                window.location.href = 'limpiar_errores.php';
            <?php endif; ?>
        }

        function abrirModalPedido() {
            document.getElementById('modal-pedido').classList.remove('hidden');
            actualizarResumen(); // Asegurarse de que el resumen se actualice al abrir el modal
        }

        function cerrarModalPedido() {
            document.getElementById('modal-pedido').classList.add('hidden');
        }

        function abrirModalCompra(tipo) {
            <?php if (isset($_SESSION['cliente_id'])): ?>
                document.getElementById('tipo_bunuelo').value = tipo;
                document.getElementById('modal-pedido').classList.remove('hidden');
                actualizarResumen();
            <?php else: ?>
                document.getElementById('modal-login').classList.remove('hidden');
            <?php endif; ?>
        }

        document.getElementById('modal-login').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });

        document.getElementById('modal-pedido').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModalPedido();
            }
        });

        function actualizarResumen() {
            const tipo = document.getElementById('tipo_bunuelo').value;
            const cantidad = parseInt(document.getElementById('cantidad').value) || 0;
            const precioTotalElement = document.getElementById('precio-total');
            
            if (tipo && cantidad > 0) {
                const precio = precios[tipo];
                const total = precio * cantidad;
                precioTotalElement.textContent = `$${total.toLocaleString()}`;
            } else {
                precioTotalElement.textContent = '$0';
            }
        }

        document.getElementById('tipo_bunuelo').addEventListener('change', actualizarResumen);
        document.getElementById('cantidad').addEventListener('input', actualizarResumen);

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const usuario = document.querySelector('input[name="usuario"]').value;
            const contrasena = document.querySelector('input[name="contrasena"]').value;

            let errores = [];

            if (!usuario.trim()) {
                errores.push('El usuario es obligatorio.');
            } else if (!/^[A-Za-z0-9_]{4,20}$/.test(usuario)) {
                errores.push('El usuario debe tener entre 4 y 20 caracteres alfanuméricos o guion bajo.');
            }

            if (!contrasena.trim()) {
                errores.push('La contraseña es obligatoria.');
            }

            if (errores.length > 0) {
                e.preventDefault();

                let mensaje = 'Errores de validación:\n\n';
                errores.forEach((error, index) => {
                    mensaje += `${index + 1}. ${error}\n`;
                });

                alert(mensaje);

                const form = document.getElementById('loginForm');
                form.classList.add('shake');
                setTimeout(() => {
                    form.classList.remove('shake');
                }, 500);
            }
        });

        document.getElementById('pedidoForm').addEventListener('submit', function(e) {
            const tipo = document.getElementById('tipo_bunuelo').value;
            const cantidad = document.getElementById('cantidad').value;
            const direccion = document.getElementById('direccion_entrega').value;
            const telefono = document.getElementById('telefono').value;

            let errores = [];

            if (!tipo) {
                errores.push('Debes seleccionar un tipo de buñuelo.');
            }

            if (!cantidad || cantidad < 1) {
                errores.push('La cantidad debe ser al menos 1.');
            } else if (cantidad > 50) {
                errores.push('La cantidad máxima es 50 unidades.');
            }

            if (!direccion.trim()) {
                errores.push('La dirección de entrega es obligatoria.');
            }

            if (!telefono.trim()) {
                errores.push('El teléfono es obligatorio.');
            } else if (!/^[0-9]{10}$/.test(telefono)) {
                errores.push('El teléfono debe tener exactamente 10 dígitos.');
            }

            if (errores.length > 0) {
                e.preventDefault();

                let mensaje = 'Errores de validación:\n\n';
                errores.forEach((error, index) => {
                    mensaje += `${index + 1}. ${error}\n`;
                });

                alert(mensaje);

                const form = document.getElementById('pedidoForm');
                form.classList.add('shake');
                setTimeout(() => {
                    form.classList.remove('shake');
                }, 500);
            }
        });

        document.getElementById('usuario').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^A-Za-z0-9_]/g, '');
            if (this.value.length > 20) {
                this.value = this.value.slice(0, 20);
            }
        });

        document.getElementById('telefono').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
        });

        function manejarRedSocial(red) {
            <?php if (isset($_SESSION['cliente_id'])): ?>
                const enlaces = {
                    'facebook': 'https://facebook.com/panexpress',
                    'instagram': 'https://instagram.com/panexpress',
                    'whatsapp': 'https://wa.me/573001234567?text=Hola%20PanExpress,%20quiero%20m%C3%A1s%20informaci%C3%B3n',
                    'twitter': 'https://twitter.com/panexpress'
                };

                event.target.closest('button').style.transform = 'scale(0.95)';
                setTimeout(() => {
                    event.target.closest('button').style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        event.target.closest('button').style.transform = 'scale(1)';
                    }, 150);
                }, 100);

                setTimeout(() => {
                    window.open(enlaces[red], '_blank');
                }, 300);
            <?php else: ?>
                event.target.closest('button').style.transform = 'scale(0.95)';
                setTimeout(() => {
                    event.target.closest('button').style.transform = 'scale(1)';
                }, 150);

                setTimeout(() => {
                    alert('¡Inicia sesión para seguirnos en nuestras redes sociales! 😊');
                    abrirModal();
                }, 300);
            <?php endif; ?>
        }
    </script>
</body>

</html>