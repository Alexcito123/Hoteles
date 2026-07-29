<?php

namespace App\Http\Controllers;

use App\Models\LoyaltyPoint;
use Illuminate\Http\Request;

class LoyaltyController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $loyalty = $user->loyaltyPoint;
        $points = $loyalty?->points ?? 0;
        $totalEarned = $loyalty?->total_earned ?? 0;
        $tier = $loyalty?->tier ?? LoyaltyPoint::TIER_BRONZE;
        $progress = LoyaltyPoint::tierProgress($totalEarned);
        $transactions = $user->pointTransactions()->latest()->paginate(20);
        $benefits = self::benefits($tier);

        return view('loyalty.index', compact(
            'points', 'totalEarned', 'tier', 'progress', 'transactions', 'benefits'
        ));
    }

    public static function benefits(string $tier): array
    {
        $all = [
            'bronze' => [
                'name' => 'Bronce',
                'color' => '#CD7F32',
                'icon' => '🥉',
                'benefits' => [
                    '1 punto por cada $10 gastados',
                    'Bono de bienvenida de 100 puntos',
                    'Ofertas y promociones básicas',
                ],
            ],
            'silver' => [
                'name' => 'Plata',
                'color' => '#A0A0A0',
                'icon' => '🥈',
                'benefits' => [
                    '1.5 puntos por cada $10 gastados',
                    'Upgrade de habitación gratuito (1 vez/año)',
                    'Check-out tardío hasta 2:00 PM (1 vez/año)',
                    '1 pase anual a Sala VIP en aeropuerto',
                    '10% de descuento en renta de autos',
                    'Soporte al cliente prioritario',
                ],
            ],
            'gold' => [
                'name' => 'Oro',
                'color' => '#FFD700',
                'icon' => '🥇',
                'benefits' => [
                    '2 puntos por cada $10 gastados',
                    'Upgrade de habitación garantizado (4 veces/año)',
                    'Check-out tardío hasta 4:00 PM (ilimitado)',
                    'Acceso ilimitado a Salas VIP en aeropuerto',
                    '15% de descuento en renta de autos y paquetes',
                    'Bono de cumpleaños de 500 puntos',
                    'Bono de aniversario de 1,000 puntos',
                    'Sin cargo por cancelación de reservas',
                    'Atención al cliente dedicada 24/7',
                    'Acceso anticipado a ofertas exclusivas',
                ],
            ],
        ];

        $allTiers = array_keys($all);
        $tierIndex = array_search($tier, $allTiers);
        $available = [];

        foreach ($allTiers as $i => $key) {
            if ($i <= $tierIndex) {
                $available[$key] = $all[$key];
                $available[$key]['unlocked'] = true;
            } else {
                $available[$key] = $all[$key];
                $available[$key]['unlocked'] = false;
            }
        }

        return $available;
    }
}
