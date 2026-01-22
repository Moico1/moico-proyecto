<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Lo Traigo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .brand-gradient{background:linear-gradient(135deg,#00aaff,#0077ff)}
    </style>
</head>
<body class="bg-gray-50 text-gray-900">
<header class="bg-black text-white">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
        <a href="/" class="flex items-center gap-3">
            <img src="/images/logo.png" alt="Lo Traigo" class="h-10 w-auto"/>
            <span class="text-xl font-bold">Lo Traigo</span>
        </a>
        <nav class="flex items-center gap-6 text-sm">
            <a href="/" class="hover:text-cyan-300">Inicio</a>
            <a href="/?category=pc" class="hover:text-cyan-300">PCs</a>
            <a href="/?category=celular" class="hover:text-cyan-300">Celulares</a>
            <a href="/?category=iphone" class="hover:text-cyan-300">iPhone</a>
            <a href="/login" class="ml-4 px-4 py-2 rounded bg-cyan-500 hover:bg-cyan-600 text-white">Admin</a>
        </nav>
    </div>
</header>
<main>
    {{ $slot ?? '' }}
    @yield('content')
</main>
<footer class="mt-16 bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 py-10 grid md:grid-cols-3 gap-8">
        <div>
            <img src="/images/logo.png" alt="Lo Traigo" class="h-10 w-auto mb-4"/>
            <p class="text-sm">Confianza y tecnología a tu alcance. Entregas en hasta 5 días hábiles. Atención por WhatsApp: +591 69249186</p>
        </div>
        <div>
            <h4 class="font-semibold mb-2">Garantías y Envíos</h4>
            <p class="text-sm">Productos originales con garantía del fabricante. Envío asegurado y seguimiento en todo momento.</p>
        </div>
        <div>
            <h4 class="font-semibold mb-2">Soporte</h4>
            <p class="text-sm">¿Dudas? Escríbenos a WhatsApp y te asesoramos en tu compra.</p>
        </div>
    </div>
    <div class="text-center text-xs py-4 border-t border-gray-800">© {{ date('Y') }} Lo Traigo. Todos los derechos reservados.</div>
</footer>
</body>
</html>