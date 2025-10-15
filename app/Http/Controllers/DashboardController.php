<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\User;
use App\Models\Coworkings\Coworking;
use App\Models\Orders\Booking;
use App\Models\Orders\BookingItem;
use App\Models\Workspaces\Workspace;
use App\Models\Partner;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function show(Request $request)
    {
        $user = Auth::user();
        $allPartnerIds = $user->getAllPartnerIds();
        $manager = !empty($allPartnerIds);
        
        // Получаем коворкинги в зависимости от роли
        $coworkings = $manager
            ? Coworking::whereIn('partner_id', $allPartnerIds)->get()
            : collect();
        
        // Получаем бронирования в зависимости от роли пользователя
        if ($manager) {
            $bookings = Booking::with(['user', 'coworking', 'partner'])
                ->whereIn('partner_id', $allPartnerIds)
                ->orderBy('date', 'desc')
                ->get()
                ->map(function ($booking) {
                    return $this->formatBookingData($booking);
                });
        } else {
            $bookings = Booking::with(['coworking', 'partner'])
                ->where('user_id', $user->id)
                ->orderBy('date', 'desc')
                ->get()
                ->map(function ($booking) {
                    return $this->formatBookingData($booking);
                });
        }

        // Получаем первый коворкинг для отображения (или null)
        $currentCoworking = $coworkings->first();
        $workspaces = $currentCoworking ? $currentCoworking->workspaces : collect();

        return Inertia::render('Site/Desktop/Dashboard', [
            'manager' => $manager,
            'coworkings' => $coworkings,
            'currentCoworking' => $currentCoworking,
            'workspaces' => Workspace::all(),
            'bookings' => $bookings,
            'statuses' => [
                'Pending' => 'Ожидает подтверждения',
                'Confirmed' => 'Подтверждено',
                'Cancelled' => 'Отменено',
                'Completed' => 'Завершено',
                'No-show' => 'Неявка',
            ],
            'timeSlots' => $this->generateTimeSlots(),
        ]);
    }

    protected function formatBookingData($booking)
    {
        return [
            'id' => $booking->id,
            'date' => $booking->date instanceof \Carbon\Carbon 
                ? $booking->date->format('Y-m-d') 
                : Carbon::parse($booking->date)->format('Y-m-d'),
            'status' => $booking->status,
            'user_name' => $booking->user->name ?? null,
            'user_phone' => $booking->user->phone ?? null,
            'coworking_id' => $booking->coworking_id,
            'partner_id' => $booking->partner->id ?? null,
            'coworking_name' => $booking->coworking->name ?? null,
            'partner_name' => $booking->partner->name ?? null,
            'items' => $booking->items()->get()->map(function ($item) {
                return [
                    'start_datetime' => Carbon::parse($item->start_datetime)->format('H:i'),
                    'end_datetime' => Carbon::parse($item->end_datetime)->format('H:i'),
                    'workspace_name' => Workspace::whereId($item->workspace_id)->first()->name ?? null,
                ];
            }),
        ];
    }

    protected function generateTimeSlots()
    {
        $slots = [];
        for ($hour = 8; $hour < 22; $hour++) {
            for ($minute = 0; $minute < 60; $minute += 15) {
                $slots[] = sprintf('%02d:%02d', $hour, $minute);
            }
        }
        return $slots;
    }
}