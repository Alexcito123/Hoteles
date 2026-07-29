<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel Administrativo - TravelEasy') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Reservas Totales</h4>
                    <p class="text-2xl font-bold">{{ \App\Models\Booking::count() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Usuarios</h4>
                    <p class="text-2xl font-bold">{{ \App\Models\User::count() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Vuelos</h4>
                    <p class="text-2xl font-bold">{{ \App\Models\Flight::count() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Hoteles</h4>
                    <p class="text-2xl font-bold">{{ \App\Models\Hotel::count() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Autos</h4>
                    <p class="text-2xl font-bold">{{ \App\Models\Car::count() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Aerolíneas</h4>
                    <p class="text-2xl font-bold">{{ \App\Models\Airline::count() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Categorías Autos</h4>
                    <p class="text-2xl font-bold">{{ \App\Models\CarCategory::count() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Habitaciones</h4>
                    <p class="text-2xl font-bold">{{ \App\Models\HotelRoom::count() }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Gestión Rápida</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="{{ route('admin.flights.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Vuelos</h4>
                            <p class="text-sm text-gray-500">Administrar vuelos</p>
                        </a>
                        <a href="{{ route('admin.hotels.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Hoteles</h4>
                            <p class="text-sm text-gray-500">Administrar hoteles</p>
                        </a>
                        <a href="{{ route('admin.cars.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Autos</h4>
                            <p class="text-sm text-gray-500">Administrar vehículos</p>
                        </a>
                        <a href="{{ route('admin.packages.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Paquetes</h4>
                            <p class="text-sm text-gray-500">Administrar paquetes</p>
                        </a>
                        <a href="{{ route('admin.bookings') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Reservas</h4>
                            <p class="text-sm text-gray-500">Ver todas las reservas</p>
                        </a>
                        <a href="{{ route('admin.invoices.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Facturas</h4>
                            <p class="text-sm text-gray-500">Gestionar facturas</p>
                        </a>
                        <a href="{{ route('admin.airlines.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Aerolíneas</h4>
                            <p class="text-sm text-gray-500">Gestionar aerolíneas</p>
                        </a>
                        <a href="{{ route('admin.car-categories.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Categorías Autos</h4>
                            <p class="text-sm text-gray-500">Gestionar categorías</p>
                        </a>
                        <a href="{{ route('admin.hotel-rooms.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Habitaciones</h4>
                            <p class="text-sm text-gray-500">Gestionar habitaciones</p>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Usuarios</h4>
                            <p class="text-sm text-gray-500">Gestionar usuarios</p>
                        </a>
                        <a href="{{ route('admin.contact-messages.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Mensajes</h4>
                            <p class="text-sm text-gray-500">Mensajes de contacto</p>
                        </a>
                        <a href="{{ route('admin.coupons.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Cupones</h4>
                            <p class="text-sm text-gray-500">Gestionar descuentos</p>
                        </a>
                        <a href="{{ route('admin.chatbot-responses.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Chatbot</h4>
                            <p class="text-sm text-gray-500">Respuestas automáticas</p>
                        </a>
                        <a href="{{ route('admin.reviews.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Reseñas</h4>
                            <p class="text-sm text-gray-500">Gestionar reseñas</p>
                        </a>
                        <a href="{{ route('admin.reports') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-medium">Reportes</h4>
                            <p class="text-sm text-gray-500">Estadísticas y reportes</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>