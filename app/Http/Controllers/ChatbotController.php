<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ChatbotResponse;
use App\Models\LoyaltyPoint;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $message = mb_strtolower(trim($request->message));

        $responses = ChatbotResponse::active()->get();

        foreach ($responses as $response) {
            foreach ($response->keywords as $keyword) {
                if (mb_strpos($message, mb_strtolower(trim($keyword))) !== false) {
                    if ($response->action) {
                        return $this->executeAction($response->action);
                    }
                    return response()->json([
                        'answer' => $response->answer,
                        'question' => $response->question,
                    ]);
                }
            }
        }

        return response()->json([
            'answer' => 'Lo siento, no entendí tu consulta. Intenta preguntar de otra forma o <a href="' . route('contact.create') . '" class="text-indigo-600 underline">contacta con soporte</a>.',
            'question' => null,
        ]);
    }

    private function executeAction(string $action): \Illuminate\Http\JsonResponse
    {
        $userId = auth()->id();

        return match ($action) {
            'show_bookings' => $this->actionShowBookings($userId),
            'show_points' => $this->actionShowPoints($userId),
            'show_profile' => $this->actionShowProfile($userId),
            default => response()->json([
                'answer' => 'Lo siento, no puedo realizar esa acción en este momento.',
                'question' => null,
            ]),
        };
    }

    private function actionShowBookings(int $userId): \Illuminate\Http\JsonResponse
    {
        $bookings = Booking::where('user_id', $userId)
            ->with('items')
            ->latest()
            ->take(5)
            ->get();

        if ($bookings->isEmpty()) {
            return response()->json([
                'answer' => 'No tienes reservas aún. Puedes explorar vuelos, hoteles, autos y paquetes para hacer tu primera reserva.<br><br><a href="' . route('flights.index') . '" class="text-indigo-600 underline">Ver vuelos</a> | <a href="' . route('hotels.index') . '" class="text-indigo-600 underline">Ver hoteles</a> | <a href="' . route('cars.index') . '" class="text-indigo-600 underline">Ver autos</a>',
                'question' => 'Tus reservas',
            ]);
        }

        $html = '<strong>Tus reservas recientes:</strong><br><br>';
        foreach ($bookings as $b) {
            $items = $b->items->pluck('description')->implode(', ');
            $statusColor = match ($b->status) {
                'confirmed' => 'green',
                'cancelled' => 'red',
                default => 'orange',
            };
            $html .= "• <a href=\"" . route('bookings.show', $b) . "\" class=\"text-indigo-600 underline\">#{$b->booking_number}</a> — {$items} — <span style=\"color:{$statusColor};\">{$b->status}</span> — $" . number_format($b->total, 2) . "<br>";
        }

        $html .= '<br><a href="' . route('bookings.index') . '" class="text-indigo-600 underline">Ver todas mis reservas</a>';

        return response()->json([
            'answer' => $html,
            'question' => 'Tus reservas',
        ]);
    }

    private function actionShowPoints(int $userId): \Illuminate\Http\JsonResponse
    {
        $lp = LoyaltyPoint::firstOrCreate(
            ['user_id' => $userId],
            ['points' => 0, 'total_earned' => 0, 'tier' => LoyaltyPoint::TIER_BRONZE]
        );

        $tierName = match ($lp->tier) {
            LoyaltyPoint::TIER_BRONZE => 'Bronce 🥉',
            LoyaltyPoint::TIER_SILVER => 'Plata 🥈',
            LoyaltyPoint::TIER_GOLD => 'Oro 🥇',
            default => 'Bronce 🥉',
        };

        $html = "<strong>Tus puntos TravelEasy:</strong><br><br>
            • Nivel: {$tierName}<br>
            • Puntos actuales: <strong>{$lp->points}</strong><br>
            • Puntos totales ganados: {$lp->total_earned}<br><br>
            <a href=\"" . route('loyalty.index') . "\" class=\"text-indigo-600 underline\">Ver detalle completo</a>";

        return response()->json([
            'answer' => $html,
            'question' => 'Mis puntos',
        ]);
    }

    private function actionShowProfile(int $userId): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        $html = "<strong>Tus datos:</strong><br><br>
            • Nombre: {$user->name}<br>
            • Email: {$user->email}<br>
            • Teléfono: " . ($user->phone ?? 'No registrado') . "<br><br>
            <a href=\"" . route('profile.edit') . "\" class=\"text-indigo-600 underline\">Editar perfil</a>";

        return response()->json([
            'answer' => $html,
            'question' => 'Mi perfil',
        ]);
    }
}
