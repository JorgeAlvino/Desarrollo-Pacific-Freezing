<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validación de usuario</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="text-center">
    <div class="bg-[#2f8bc7] py-2 text-2xl text-white font-bold">
        Sistema Integrado de Gestión Web-ERP
    </div>
    <h1 class="py-2 text-xl font-bold">Validación de Usuario</h1>
    <h1 class="text-lg">{{fechaHora}}</h1>
    {% if response == 1 %}
    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-red-600 mx-auto mt-4 mb-2" fill="none"
        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <p class="text-2xl font-semibold">Activación <span class="text-red-600">fallida</span></p>
    {% elseif response == 2%}
    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-600 mx-auto mt-4 mb-2" fill="none"
        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <p class="text-2xl font-semibold">Activación <span class="text-green-600">realizada</span></p>
    {% endif %}
    <p class="text-lg">{{message}}</p>
</body>

</html>