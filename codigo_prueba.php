<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba Registro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-yellow-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        <form action="#" method="POST" class="space-y-4">
            <input type="text" name="nombre" placeholder="Nombre" class="w-full px-4 py-2 border rounded-md">
            <input type="text" name="usuario" placeholder="Usuario" class="w-full px-4 py-2 border rounded-md">
            <input type="password" name="contrasena" placeholder="Contraseña" class="w-full px-4 py-2 border rounded-md">
            <button type="submit" class="w-full bg-yellow-500 text-white py-2 rounded">Registrarse</button>
        </form>
    </div>
</body>
</html>