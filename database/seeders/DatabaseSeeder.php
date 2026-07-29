<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LoyaltyPoint;
use App\Models\Airline;
use App\Models\Flight;
use App\Models\Hotel;
use App\Models\HotelRoom;
use App\Models\CarCategory;
use App\Models\Car;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\ChatbotResponse;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin TravelEasy',
            'email' => 'admin@traveleasy.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'phone' => '555-0100',
        ]);

        LoyaltyPoint::create([
            'user_id' => $admin->id,
            'points' => 0,
        ]);

        $client = User::factory()->create([
            'name' => 'Cliente Demo',
            'email' => 'cliente@traveleasy.com',
            'password' => bcrypt('cliente123'),
            'role' => 'client',
            'phone' => '555-0200',
        ]);

        LoyaltyPoint::create([
            'user_id' => $client->id,
            'points' => 100,
        ]);

        // Airlines
        $aa = Airline::create(['name' => 'American Airlines', 'code' => 'AA', 'country' => 'Estados Unidos']);
        $am = Airline::create(['name' => 'Aeroméxico', 'code' => 'AM', 'country' => 'México']);
        $dl = Airline::create(['name' => 'Delta', 'code' => 'DL', 'country' => 'Estados Unidos']);

        // Flights
        Flight::create(['airline_id' => $aa->id, 'flight_number' => 'AA100', 'origin' => 'Nueva York', 'destination' => 'Cancún', 'departure_date' => now()->addDays(7), 'departure_time' => '08:00', 'arrival_time' => '12:30', 'price' => 350.00, 'available_seats' => 120]);
        Flight::create(['airline_id' => $aa->id, 'flight_number' => 'AA200', 'origin' => 'Miami', 'destination' => 'Ciudad de México', 'departure_date' => now()->addDays(10), 'departure_time' => '10:00', 'arrival_time' => '13:00', 'price' => 280.00, 'available_seats' => 100]);
        Flight::create(['airline_id' => $am->id, 'flight_number' => 'AM300', 'origin' => 'Ciudad de México', 'destination' => 'Madrid', 'departure_date' => now()->addDays(14), 'departure_time' => '21:00', 'arrival_time' => '14:00', 'price' => 650.00, 'available_seats' => 200]);
        Flight::create(['airline_id' => $am->id, 'flight_number' => 'AM400', 'origin' => 'Cancún', 'destination' => 'Los Ángeles', 'departure_date' => now()->addDays(5), 'departure_time' => '14:00', 'arrival_time' => '17:30', 'price' => 420.00, 'available_seats' => 80]);
        Flight::create(['airline_id' => $dl->id, 'flight_number' => 'DL500', 'origin' => 'Atlanta', 'destination' => 'Cancún', 'departure_date' => now()->addDays(12), 'departure_time' => '09:30', 'arrival_time' => '12:00', 'price' => 310.00, 'available_seats' => 150]);
        Flight::create(['airline_id' => $dl->id, 'flight_number' => 'DL600', 'origin' => 'Nueva York', 'destination' => 'Roma', 'departure_date' => now()->addDays(20), 'departure_time' => '18:00', 'arrival_time' => '08:00', 'price' => 890.00, 'available_seats' => 180]);

        // Hotels + Rooms
        $hilton = Hotel::create(['name' => 'Hilton Cancún', 'address' => 'Blvd. Kukulcán Km 12', 'city' => 'Cancún', 'country' => 'México', 'stars' => 5, 'description' => 'Hotel de lujo frente al mar con todas las comodidades.']);
        HotelRoom::create(['hotel_id' => $hilton->id, 'type' => 'Suite', 'price_per_night' => 250.00, 'capacity' => 2, 'available_rooms' => 10, 'description' => 'Suite con vista al mar']);
        HotelRoom::create(['hotel_id' => $hilton->id, 'type' => 'Habitación Doble', 'price_per_night' => 180.00, 'capacity' => 4, 'available_rooms' => 20, 'description' => 'Dos camas queen']);
        HotelRoom::create(['hotel_id' => $hilton->id, 'type' => 'Habitación Sencilla', 'price_per_night' => 120.00, 'capacity' => 1, 'available_rooms' => 15, 'description' => 'Cama king size']);

        $cityExpress = Hotel::create(['name' => 'City Express CDMX', 'address' => 'Av. Reforma 250', 'city' => 'Ciudad de México', 'country' => 'México', 'stars' => 3, 'description' => 'Hotel ejecutivo en el corazón de la ciudad.']);
        HotelRoom::create(['hotel_id' => $cityExpress->id, 'type' => 'Habitación Ejecutiva', 'price_per_night' => 95.00, 'capacity' => 2, 'available_rooms' => 25, 'description' => 'Cama queen + escritorio']);
        HotelRoom::create(['hotel_id' => $cityExpress->id, 'type' => 'Habitación Estándar', 'price_per_night' => 70.00, 'capacity' => 2, 'available_rooms' => 30, 'description' => 'Cama matrimonial']);

        $fiesta = Hotel::create(['name' => 'Fiesta Americana', 'address' => 'Paseo de la Marina 15', 'city' => 'Puerto Vallarta', 'country' => 'México', 'stars' => 4, 'description' => 'Resort todo incluido frente a la playa.']);
        HotelRoom::create(['hotel_id' => $fiesta->id, 'type' => 'Suite Premium', 'price_per_night' => 320.00, 'capacity' => 3, 'available_rooms' => 8, 'description' => 'Suite con jacuzzi y vista al mar']);
        HotelRoom::create(['hotel_id' => $fiesta->id, 'type' => 'Habitación Familiar', 'price_per_night' => 200.00, 'capacity' => 5, 'available_rooms' => 12, 'description' => 'Dos camas queen + sofá cama']);

        // Car Categories + Cars
        $economico = CarCategory::create(['name' => 'Económico', 'description' => 'Autos pequeños y eficientes']);
        Car::create(['car_category_id' => $economico->id, 'brand' => 'Nissan', 'model' => 'Versa', 'year' => 2024, 'price_per_day' => 35.00, 'transmission' => 'Automática', 'seats' => 5, 'available_units' => 10, 'location' => 'Cancún']);
        Car::create(['car_category_id' => $economico->id, 'brand' => 'Chevrolet', 'model' => 'Onix', 'year' => 2024, 'price_per_day' => 30.00, 'transmission' => 'Manual', 'seats' => 5, 'available_units' => 8, 'location' => 'Ciudad de México']);

        $suv = CarCategory::create(['name' => 'SUV', 'description' => 'Vehículos espaciosos para toda la familia']);
        Car::create(['car_category_id' => $suv->id, 'brand' => 'Toyota', 'model' => 'RAV4', 'year' => 2024, 'price_per_day' => 65.00, 'transmission' => 'Automática', 'seats' => 5, 'available_units' => 6, 'location' => 'Cancún']);
        Car::create(['car_category_id' => $suv->id, 'brand' => 'Honda', 'model' => 'CR-V', 'year' => 2023, 'price_per_day' => 60.00, 'transmission' => 'Automática', 'seats' => 5, 'available_units' => 5, 'location' => 'Ciudad de México']);

        $premium = CarCategory::create(['name' => 'Premium', 'description' => 'Autos de lujo para ocasiones especiales']);
        Car::create(['car_category_id' => $premium->id, 'brand' => 'BMW', 'model' => 'Serie 3', 'year' => 2024, 'price_per_day' => 120.00, 'transmission' => 'Automática', 'seats' => 5, 'available_units' => 3, 'location' => 'Cancún']);
        Car::create(['car_category_id' => $premium->id, 'brand' => 'Mercedes-Benz', 'model' => 'Clase C', 'year' => 2024, 'price_per_day' => 140.00, 'transmission' => 'Automática', 'seats' => 5, 'available_units' => 2, 'location' => 'Ciudad de México']);

        // Packages
        $vueloCancun = \App\Models\Flight::where('flight_number', 'AA100')->first();
        $vueloCDMX = \App\Models\Flight::where('flight_number', 'AM400')->first();
        $suiteHilton = \App\Models\HotelRoom::where('type', 'Suite')->first();
        $ejecutivaCity = \App\Models\HotelRoom::where('type', 'Habitación Ejecutiva')->first();
        $autoNissan = \App\Models\Car::where('model', 'Versa')->first();
        $suvToyota = \App\Models\Car::where('model', 'RAV4')->first();

        if ($vueloCancun && $suiteHilton && $autoNissan) {
            $pkg = Package::create([
                'name' => 'Escapada a Cancún',
                'description' => 'Paquete completo para disfrutar de Cancún: vuelo, hotel y auto incluidos.',
                'total_price' => 580.00,
                'regular_price' => 660.00,
                'discount_percentage' => 12,
                'is_active' => true,
            ]);
            PackageItem::create(['package_id' => $pkg->id, 'bookable_type' => Flight::class, 'bookable_id' => $vueloCancun->id, 'quantity' => 1]);
            PackageItem::create(['package_id' => $pkg->id, 'bookable_type' => HotelRoom::class, 'bookable_id' => $suiteHilton->id, 'quantity' => 1]);
            PackageItem::create(['package_id' => $pkg->id, 'bookable_type' => Car::class, 'bookable_id' => $autoNissan->id, 'quantity' => 1]);
        }

        if ($vueloCDMX && $ejecutivaCity && $suvToyota) {
            $pkg2 = Package::create([
                'name' => 'Negocios CDMX',
                'description' => 'Viaje de negocios a la Ciudad de México con hotel ejecutivo y SUV.',
                'total_price' => 420.00,
                'regular_price' => 485.00,
                'discount_percentage' => 13,
                'is_active' => true,
            ]);
            PackageItem::create(['package_id' => $pkg2->id, 'bookable_type' => Flight::class, 'bookable_id' => $vueloCDMX->id, 'quantity' => 1]);
            PackageItem::create(['package_id' => $pkg2->id, 'bookable_type' => HotelRoom::class, 'bookable_id' => $ejecutivaCity->id, 'quantity' => 1]);
            PackageItem::create(['package_id' => $pkg2->id, 'bookable_type' => Car::class, 'bookable_id' => $suvToyota->id, 'quantity' => 1]);
        }

        // Chatbot responses
        $responses = [
            [
                'question' => 'Saludos',
                'answer' => '¡Hola! 👋 Soy el asistente de TravelEasy. ¿En qué puedo ayudarte? Puedes preguntarme sobre reservas, cancelaciones, pagos, puntos o cualquier duda que tengas.',
                'keywords' => ['hola', 'buenos días', 'buenas tardes', 'buenas noches', 'saludos', 'hey', 'qué tal', 'que tal', 'buen dia', 'buen día'],
                'order' => 0,
            ],
            [
                'question' => 'Gracias',
                'answer' => '¡De nada! 😊 Me alegra poder ayudarte. Si tienes más preguntas, aquí estoy.',
                'keywords' => ['gracias', 'thanks', 'thank you', 'muchas gracias', 'graci', 'agradezco'],
                'order' => 0,
            ],
            [
                'question' => 'Despedida',
                'answer' => '¡Hasta luego! 👋 Que tengas un excelente día. Vuelve cuando necesites ayuda con tus viajes.',
                'keywords' => ['adiós', 'adios', 'bye', 'chao', 'nos vemos', 'hasta luego', 'hasta pronto'],
                'order' => 0,
            ],
            [
                'question' => '¿Qué puedes hacer?',
                'answer' => 'Puedo ayudarte con información sobre:<br><br>• <strong>Reservas</strong> — Cómo reservar vuelos, hoteles, autos y paquetes<br>• <strong>Cancelaciones</strong> — Políticas y cómo cancelar<br>• <strong>Pagos</strong> — Métodos y proceso de pago<br>• <strong>Cupones</strong> — Cómo aplicar descuentos<br>• <strong>Puntos TravelEasy</strong> — Cómo funcionan los niveles<br>• <strong>Facturas</strong> — Cómo obtener tu comprobante',
                'keywords' => ['qué puedes hacer', 'que puedes hacer', 'ayuda', 'help', 'funciones', 'capacidades', 'servicios', 'info', 'qué haces', 'que haces', 'para qué sirves', 'para que sirves', 'para qué sirve', 'para que sirve', 'qué ofreces', 'que ofreces', 'cuál es tu función', 'cual es tu funcion', 'qué puedes hacer por mí', 'que puedes hacer por mi', 'dime qué haces', 'dime que haces', 'explica', 'explicame', 'explícame'],
                'order' => 0,
            ],
            [
                'question' => 'Ver reservas',
                'answer' => '[accion]',
                'keywords' => [
                    'mis reservas', 'mis reservaciones', 'mis vuelos', 'mis hoteles',
                    'ver reservas', 'ver mis reservas', 'mostrar reservas',
                    'dime mis reservas', 'lista reservas', 'mis viajes',
                    'reservas activas', 'qué reservas tengo', 'que reservas tengo',
                    'a ver mis reservas', 'dime mis viajes', 'quiero ver mis reservas',
                    'enséñame mis reservas', 'muéstrame mis reservas',
                ],
                'order' => 0, 'action' => 'show_bookings',
            ],
            [
                'question' => 'Ver puntos',
                'answer' => '[accion]',
                'keywords' => [
                    'mis puntos', 'mis puntos traveleasy', 'cuántos puntos tengo',
                    'ver puntos', 'lealtad', 'puntos traveleasy',
                    'cuantos puntos tengo', 'saldo de puntos',
                ],
                'order' => 0, 'action' => 'show_points',
            ],
            [
                'question' => 'Ver perfil',
                'answer' => '[accion]',
                'keywords' => [
                    'mis datos', 'mi perfil', 'mi cuenta', 'mis datos personales',
                    'ver perfil', 'ver mi perfil', 'información de mi cuenta',
                    'quién soy', 'quien soy', 'datos de mi cuenta',
                ],
                'order' => 0, 'action' => 'show_profile',
            ],
            [
                'question' => '¿Cómo cancelar una reserva?',
                'answer' => 'Para cancelar una reserva, ve a <strong>Mis Reservas</strong>, selecciona la reserva que deseas cancelar y haz clic en "Cancelar Reserva". Ingresa el motivo y confirma. Recibirás un correo de confirmación.',
                'keywords' => ['cancelar', 'cancelación', 'cancelacion', 'anular', 'cancel'],
                'order' => 1,
            ],
            [
                'question' => '¿Qué métodos de pago aceptan?',
                'answer' => 'Aceptamos pagos con tarjetas de crédito y débito (Visa, MasterCard, American Express). El pago se procesa de forma segura durante el checkout.',
                'keywords' => ['pago', 'pagar', 'tarjeta', 'crédito', 'credito', 'débito', 'debito', 'método', 'metodo'],
                'order' => 2,
            ],
            [
                'question' => '¿Cómo aplico un cupón de descuento?',
                'answer' => 'Durante el checkout, en el resumen de tu reserva verás una sección "¿Tienes un cupón?" donde puedes ingresar el código y hacer clic en "Aplicar". El descuento se reflejará automáticamente.',
                'keywords' => ['cupón', 'cupon', 'descuento', 'código', 'codigo', 'promo', 'coupon'],
                'order' => 3,
            ],
            [
                'question' => '¿Cómo funcionan los puntos TravelEasy?',
                'answer' => 'Ganas puntos por cada reserva. El programa tiene 3 niveles: <strong>Bronce</strong> (0-499 pts), <strong>Plata</strong> (500-1999 pts) y <strong>Oro</strong> (2000+ pts).',
                'keywords' => ['cómo funcionan los puntos', 'como funcionan los puntos', 'niveles', 'bronce', 'plata', 'oro'],
                'order' => 4,
            ],
            [
                'question' => '¿Puedo modificar mi reserva?',
                'answer' => 'Actualmente no contamos con modificación directa de reservas. Te recomendamos cancelar la reserva existente y crear una nueva con los datos actualizados.',
                'keywords' => ['modificar', 'cambiar', 'cambio', 'modificación', 'modificacion', 'editar', 'actualizar'],
                'order' => 5,
            ],
            [
                'question' => '¿Cómo obtengo mi factura?',
                'answer' => 'Una vez confirmado el pago, la factura se genera automáticamente. Puedes verla y descargarla en PDF desde la página de detalle de tu reserva en "Mis Reservas", en la sección de pago.',
                'keywords' => ['factura', 'facturar', 'facturación', 'facturacion', 'invoice', 'pdf', 'comprobante'],
                'order' => 6,
            ],
            [
                'question' => 'Política de reembolso',
                'answer' => 'Las cancelaciones realizadas dentro de las primeras 24 horas tienen reembolso completo. Después de ese período, aplica una penalización del 15% del total.',
                'keywords' => ['reembolso', 'reembolsar', 'devolución', 'devolucion', 'política', 'politica', 'penalización', 'penalizacion'],
                'order' => 7,
            ],
            [
                'question' => '¿Cómo creo una cuenta?',
                'answer' => 'Haz clic en "Iniciar Sesión" en la esquina superior derecha y selecciona "Registrarse". Completa tus datos y crea una contraseña.',
                'keywords' => ['registro', 'registrarse', 'cuenta', 'crear cuenta', 'registrar', 'register', 'sign up'],
                'order' => 8,
            ],
        ];

        foreach ($responses as $data) {
            ChatbotResponse::updateOrCreate(['question' => $data['question']], $data);
        }
    }
}
