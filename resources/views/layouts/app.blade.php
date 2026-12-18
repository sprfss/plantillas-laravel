<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Campo reemplazable para el título pero este es el por defecto-->
    <title>@yield('titulo', 'Mi aplicación')</title>
    <!-- El comando asset importa ficheros que vayamos a necesitas -->
     <!-- Vamos a la carpeta public y hacemos assets/css/styles.css -->
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>
<body>
    <!-- La idea de la plantilla es tener un diseño común para todas las páginas -->
     <header>
        {{-- Cargamos el menú desde otro fichero --}}
        <!-- Incluye directamente la pagina aparte -->
        @include('partials.menu')
     </header>

     <main>
        <!-- Añade el contenido identificandolo por 'contenido' -->
        <!-- se usa SIEMPRE yield para inyectar el contenido en la plantilla -->
        @yield('contenido')
     </main>

     <footer>
        <p>&copy; {{ date('Y') }} - Mi web Laravel. Todos los derechos reservados.</p>
     </footer>
</body>
</html>