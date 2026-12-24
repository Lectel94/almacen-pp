<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sitio en Mantenimiento</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center h-screen bg-gray-100">
    <div class="p-8 text-center bg-white rounded-lg shadow-lg">

        <div class="flex items-center justify-center ">
            <img src="{{ asset('img/logo3.png') }}" style="max-width: 50%;">
        </div>

        <h1 class="mb-4 text-3xl font-bold text-red-500">🔧 Sitio en Mantenimiento</h1>
        <p class="mb-6 text-gray-700">Estamos realizando actualizaciones para mejorar tu experiencia. Vuelve pronto.</p>
        <div class="w-full bg-gray-200 rounded-full h-2.5 mb-6">
            <div class="bg-blue-500 h-2.5 rounded-full animate-pulse"></div>
        </div>
        <p class="text-sm text-gray-500">Contacto: <a href="mailto:cubangroceries@gmail.com"
                class="text-blue-500">cubangroceries@gmail.com</a></p>
    </div>
</body>

</html>