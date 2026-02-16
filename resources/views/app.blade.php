<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Cursos</title>

    {{-- @vite le dice a Laravel que cargue los archivos compilados por Vite.
         El CSS lo saca automáticamente si lo importas en app.js --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    {{-- Este div es donde Vue se va a montar.
         El id="app" tiene que coincidir con lo que hay en resources/js/app.js --}}
    <div id="app"></div>

</body>
</html>