<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TravelEasy - Tu viaje perfecto, un solo lugar</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900">
    <header class="fixed w-full bg-white/90 backdrop-blur-sm border-b border-gray-100 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-indigo-600">TravelEasy</span>
                </div>
                <nav class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600">Iniciar Sesión</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="text-sm font-medium px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Registrarse</a>
                            @endif
                        @endauth
                    @endif
                </nav>
            </div>
        </div>
    </header>

    <main>
        <section class="pt-32 pb-20 px-4 bg-gradient-to-br from-indigo-50 via-white to-blue-50">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6">TravelEasy</h1>
                <p class="text-xl md:text-2xl text-gray-600 mb-12">Tu viaje perfecto, un solo lugar</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('flights.index') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">Buscar Vuelos</a>
                    <a href="{{ route('hotels.index') }}" class="px-8 py-4 bg-emerald-600 text-white rounded-xl font-medium hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">Buscar Hoteles</a>
                    <a href="{{ route('cars.index') }}" class="px-8 py-4 bg-amber-600 text-white rounded-xl font-medium hover:bg-amber-700 transition shadow-lg shadow-amber-200">Buscar Autos</a>
                </div>
            </div>
        </section>

        <section class="py-20 px-4 bg-white">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-12">Nuestros Servicios</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </div>
                        <h3 class="font-semibold text-lg mb-2">Vuelos</h3>
                        <p class="text-gray-500 text-sm">Encuentra los mejores vuelos a los destinos más populares.</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h3 class="font-semibold text-lg mb-2">Hoteles</h3>
                        <p class="text-gray-500 text-sm">Hoteles de calidad para una estancia inolvidable.</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h3 class="font-semibold text-lg mb-2">Autos</h3>
                        <p class="text-gray-500 text-sm">Renta de autos para moverte con libertad.</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                        </div>
                        <h3 class="font-semibold text-lg mb-2">Puntos de Fidelidad</h3>
                        <p class="text-gray-500 text-sm">Acumula puntos y canjea por descuentos exclusivos.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 px-4 bg-gray-50">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-12">Cómo Funciona</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-indigo-600 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">1</div>
                        <h3 class="font-semibold text-lg mb-2">Busca</h3>
                        <p class="text-gray-500">Elige entre vuelos, hoteles o autos para tu próximo viaje.</p>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-indigo-600 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">2</div>
                        <h3 class="font-semibold text-lg mb-2">Reserva</h3>
                        <p class="text-gray-500">Selecciona la mejor opción y completa tu reserva en segundos.</p>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-indigo-600 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">3</div>
                        <h3 class="font-semibold text-lg mb-2">Viaja</h3>
                        <p class="text-gray-500">Disfruta de tu viaje mientras acumulas puntos de fidelidad.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 px-4 bg-indigo-50">
            <div class="max-w-5xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-12">Nuestra Empresa</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white rounded-xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-indigo-600 mb-3">Misión</h3>
                        <p class="text-gray-600 leading-relaxed">Simplificar la planificación de viajes ofreciendo una plataforma integral que centralice la búsqueda, comparación y reserva de vuelos, hospedaje y renta de autos, brindando una experiencia eficiente, segura y personalizada que supere las expectativas de nuestros usuarios.</p>
                    </div>
                    <div class="bg-white rounded-xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-indigo-600 mb-3">Visión</h3>
                        <p class="text-gray-600 leading-relaxed">Ser la plataforma líder en América Latina para la planificación integral de viajes, reconocida por nuestra innovación, calidad de servicio y capacidad para transformar la manera en que las personas organizan sus experiencias turísticas.</p>
                    </div>
                    <div class="bg-white rounded-xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-indigo-600 mb-3">Propósito</h3>
                        <p class="text-gray-600 leading-relaxed">Conectar a las personas con sus destinos soñados eliminando la fricción de planificar un viaje. Creemos que viajar debe ser una experiencia placentera desde el primer clic, no una odisea de pestañas abiertas y formularios repetitivos.</p>
                    </div>
                    <div class="bg-white rounded-xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-indigo-600 mb-3">Valores</h3>
                        <ul class="text-gray-600 leading-relaxed space-y-2">
                            <li><strong>Innovación:</strong> Mejoramos constantemente nuestra plataforma.</li>
                            <li><strong>Integridad:</strong> Transparencia total en precios y políticas.</li>
                            <li><strong>Compromiso:</strong> Priorizamos la satisfacción del viajero.</li>
                            <li><strong>Seguridad:</strong> Protegemos tus datos con los más altos estándares.</li>
                            <li><strong>Accesibilidad:</strong> Viajar es para todos, sin complicaciones.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 px-4 bg-white">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-12">Lo Que Dicen Nuestros Viajeros</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="p-6 border rounded-xl">
                        <p class="text-gray-600 mb-4 italic">"La mejor plataforma para planear mis viajes. Todo en un solo lugar."</p>
                        <p class="font-semibold">María García</p>
                        <p class="text-sm text-gray-500">Viajera frecuente</p>
                    </div>
                    <div class="p-6 border rounded-xl">
                        <p class="text-gray-600 mb-4 italic">"Los precios son increíbles y el proceso de reserva es muy sencillo."</p>
                        <p class="font-semibold">Carlos López</p>
                        <p class="text-sm text-gray-500">Cliente Premium</p>
                    </div>
                    <div class="p-6 border rounded-xl">
                        <p class="text-gray-600 mb-4 italic">"El programa de fidelidad es fantastic. Viajo más y gasto menos."</p>
                        <p class="font-semibold">Ana Martínez</p>
                        <p class="text-sm text-gray-500">Miembro Platino</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-gray-900 text-gray-400 py-12 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h4 class="text-white font-semibold mb-4">TravelEasy</h4>
                    <p class="text-sm">Tu viaje perfecto, un solo lugar.</p>
                </div>
                <div>
                    <h5 class="text-white font-semibold mb-4">Servicios</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('flights.index') }}" class="hover:text-white">Vuelos</a></li>
                        <li><a href="{{ route('hotels.index') }}" class="hover:text-white">Hoteles</a></li>
                        <li><a href="{{ route('cars.index') }}" class="hover:text-white">Autos</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-semibold mb-4">Enlaces</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('login') }}" class="hover:text-white">Iniciar Sesión</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white">Registrarse</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-semibold mb-4">Contacto</h5>
                    <ul class="space-y-2 text-sm">
                        <li>hola@traveleasy.com</li>
                        <li>+52 555 123 4567</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-sm">
                &copy; {{ date('Y') }} TravelEasy. Todos los derechos reservados.
            </div>
        </div>
    </footer>
</body>
</html>
