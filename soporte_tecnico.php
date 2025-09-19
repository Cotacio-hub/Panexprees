<?php
session_start();
include 'db.php';

// Verificar si está logueado como administrador
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soporte Técnico - PanExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-headset text-2xl text-orange-500 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Soporte Técnico</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="admin_panel.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-arrow-left mr-2"></i>Volver al Panel
                    </a>
                    <a href="admin_logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg min-h-screen">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Menú de Soporte</h2>
                <nav class="space-y-2">
                    <a href="#contacto" class="flex items-center px-4 py-3 text-orange-600 bg-orange-50 rounded-lg">
                        <i class="fas fa-envelope mr-3"></i>
                        Contactar Soporte
                    </a>
                    <a href="#preguntas" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-question-circle mr-3"></i>
                        Preguntas Frecuentes
                    </a>
                    <a href="#documentacion" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-book mr-3"></i>
                        Documentación
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Soporte Técnico</h1>
                <p class="text-gray-600">¿Necesitas ayuda? Estamos aquí para asistirte.</p>
            </div>

            <!-- Sección de Contacto -->
            <div id="contacto" class="bg-white p-6 rounded-lg shadow-md mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">
                    <i class="fas fa-envelope text-orange-500 mr-2"></i>
                    Contactar al Soporte Técnico
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-800 mb-3">Información de Contacto</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-orange-100 flex items-center justify-center">
                                    <i class="fas fa-phone-alt text-orange-600"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-sm font-medium text-gray-900">Teléfono de Soporte</h4>
                                    <p class="text-sm text-gray-600">+1 234 567 8900</p>
                                    <p class="text-xs text-gray-500">Lunes a Viernes, 9:00 AM - 6:00 PM</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-orange-100 flex items-center justify-center">
                                    <i class="fas fa-envelope text-orange-600"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-sm font-medium text-gray-900">Correo Electrónico</h4>
                                    <p class="text-sm text-gray-600">soporte@panexpress.com</p>
                                    <p class="text-xs text-gray-500">Respuesta en 24 horas hábiles</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-800 mb-3">Enviar Mensaje</h3>
                        <form class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Asunto</label>
                                <select class="w-full p-2 border border-gray-300 rounded-md">
                                    <option>Seleccione un asunto</option>
                                    <option>Problema con el sistema</option>
                                    <option>Solicitud de función</option>
                                    <option>Reporte de error</option>
                                    <option>Otra consulta</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Mensaje</label>
                                <textarea rows="4" class="w-full p-2 border border-gray-300 rounded-md" placeholder="Describe tu consulta en detalle..."></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Adjuntar archivo</label>
                                <input type="file" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                                <p class="mt-1 text-xs text-gray-500">Adjunta capturas de pantalla si es necesario (máx. 5MB)</p>
                            </div>
                            <div class="pt-2">
                                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md transition">
                                    <i class="fas fa-paper-plane mr-2"></i>Enviar Mensaje
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sección de Preguntas Frecuentes -->
            <div id="preguntas" class="bg-white p-6 rounded-lg shadow-md mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">
                    <i class="fas fa-question-circle text-orange-500 mr-2"></i>
                    Preguntas Frecuentes
                </h2>
                <div class="space-y-4">
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">¿Cómo restablezco mi contraseña?</h3>
                        <p class="text-gray-600">Puedes restablecer tu contraseña desde la página de inicio de sesión haciendo clic en "¿Olvidaste tu contraseña?" Sigue las instrucciones que recibirás por correo electrónico.</p>
                    </div>
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">¿Cómo actualizo la información de un cliente?</h3>
                        <p class="text-gray-600">Dirígete a la sección "Gestionar Clientes", busca el cliente y haz clic en el botón de editar. Recuerda guardar los cambios realizados.</p>
                    </div>
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">¿Dónde veo los reportes de ventas?</h3>
                        <p class="text-gray-600">Los reportes de ventas están disponibles en la sección "Reportes". Puedes filtrar por fechas y exportar los datos en diferentes formatos.</p>
                    </div>
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">¿Qué hago si encuentro un error en el sistema?</h3>
                        <p class="text-gray-600">Por favor, repórtalo de inmediato a través de este formulario de soporte. Incluye capturas de pantalla y una descripción detallada del problema.</p>
                    </div>
                </div>
            </div>

            <!-- Sección de Documentación -->
            <div id="documentacion" class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">
                    <i class="fas fa-book text-orange-500 mr-2"></i>
                    Documentación y Recursos
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border rounded-lg p-4 hover:shadow-md transition">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Manual de Usuario</h3>
                        <p class="text-gray-600 text-sm mb-3">Guía completa sobre cómo utilizar todas las funciones del panel de administración.</p>
                        <a href="#" class="text-orange-600 hover:text-orange-700 text-sm font-medium">
                            Descargar PDF <i class="fas fa-download ml-1"></i>
                        </a>
                    </div>
                    <div class="border rounded-lg p-4 hover:shadow-md transition">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Videotutoriales</h3>
                        <p class="text-gray-600 text-sm mb-3">Aprende a usar el sistema con nuestros tutoriales en video.</p>
                        <a href="#" class="text-orange-600 hover:text-orange-700 text-sm font-medium">
                            Ver videos <i class="fas fa-play-circle ml-1"></i>
                        </a>
                    </div>
                    <div class="border rounded-lg p-4 hover:shadow-md transition">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Preguntas Técnicas</h3>
                        <p class="text-gray-600 text-sm mb-3">Soluciones a problemas técnicos comunes del sistema.</p>
                        <a href="#" class="text-orange-600 hover:text-orange-700 text-sm font-medium">
                            Ver soluciones <i class="fas fa-wrench ml-1"></i>
                        </a>
                    </div>
                    <div class="border rounded-lg p-4 hover:shadow-md transition">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Actualizaciones</h3>
                        <p class="text-gray-600 text-sm mb-3">Mantente informado sobre las últimas actualizaciones del sistema.</p>
                        <a href="#" class="text-orange-600 hover:text-orange-700 text-sm font-medium">
                            Ver novedades <i class="fas fa-sync-alt ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
