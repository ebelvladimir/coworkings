<?php

namespace App\Http\Controllers;

use App\Models\Coworkings\Coworking;
use App\Models\Orders\Booking;
use App\Models\Orders\BookingItem;
use App\Models\Payments\Transaction;
use App\Models\User;
use App\Models\Workspaces\Workspace;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    public function getPaymentData(Booking $booking)
    {
        $total = 0;

        /** @var BookingItem $item */
        foreach ($booking->items as $item){
            $minutes = Carbon::parse($item->start_datetime)->diffInMinutes($item->end_datetime);
            if(!$booking->tariffs) throw new Exception('Тарифы для этого коворкинга не найдены');
            $tariff = collect($booking->tariffs)->filter(function ($item) use ($minutes) {
                return ($item->min_minutes <= $minutes && $item->max_minutes >= $minutes) || (is_null($item->min_minutes) && is_null($item->max_minutes));
            })->first();
            if(!$tariff) throw new Exception('Тариф не найден');
            $total += ($minutes / $tariff->minutes_count) * $tariff->price;
        }

        $transaction = new Transaction();
        $transaction->user_id = $booking->user_id;
        $transaction->type = 'payment';
        $transaction->amount = $total;
        $transaction->status = 'Pending';
        $booking->transactions()->save($transaction);

        return collect($transaction)
            ->put('tariff', $tariff)
            ->put('minutes', $minutes)
            ->put('user', [
                'id' => $booking->user->id,
                'email' => $booking->user->email
            ])
            ->put('receipt', [
                'items' => [
                    [
                        'label' => 'Аренда рабочего места',
                        'price' => $total,
                        'quantity' => 1,
                        'amount' => $total,
                        'vat' => 0,
                        'method' => 1,
                        'object' => 4,
                        'measurementUnit' => 'шт'
                    ]
                ],
                'calculationPlace' => env('APP_URL'),
                'email' => $booking->user->email,
                'amounts' => [
                    'electronic' => $total
                ]
            ]);
    }

    public function getScheduleForDate(Request $request, Workspace $workspace) {

        $workspaceId = $workspace->id;
        $date = Carbon::parse($request->input('date'));
        $openingTime = '10:00'; // TODO: Заменить на время из графика работы коворкинга
        $closingTime = '22:00'; // TODO: Заменить на время из графика работы коворкинга

        // Получаем занятые бронирования на указанную дату
        $bookings = BookingItem::where('workspace_id', $workspaceId)
            ->whereDate('start_datetime', $date)
            ->get();

        // Преобразуем время открытия и закрытия в Carbon
        $opening = Carbon::parse($date->toDateString() . ' ' . $openingTime);
        $closing = Carbon::parse($date->toDateString() . ' ' . $closingTime);

        // Инициализируем массив для таймслотов
        $timeSlots = [];
        $periods = [];

        $bookings = collect($bookings)->sortBy('start_datetime');
        $prevStart = $opening;

        foreach ($bookings as $booking){
            $periods[] = [
                'label' =>Carbon::parse($booking->start_datetime)->format('H:i'),
                'start' => $prevStart,
                'end' => Carbon::parse($booking->start_datetime),
                'is_available' => true,
                'available_until' => null,
                'disabled' => false,
            ];
            $periods[] = [
                'label' => Carbon::parse($booking->start_datetime)->format('H:i') . ' - ' . Carbon::parse($booking->end_datetime)->format('H:i'),
                'start' => Carbon::parse($booking->start_datetime),
                'end' => Carbon::parse($booking->end_datetime),
                'is_available' => false,
                'available_until' => '',
                'disabled' => true,
            ];
            $prevStart = Carbon::parse($booking->end_datetime)->addMinutes(15);
        }

        if($prevStart != $closing) {
            $periods[] = [
                'label' => $prevStart->format('H:i'),
                'start' => $prevStart,
                'end' => $closing,
                'is_available' => true,
                'available_until' => null,
                'disabled' => false,
            ];
        }


        $new_timeslots = [];
        $periods = collect($periods)->each(function ($item) use (&$new_timeslots){
            if(!$item['is_available']) return;
            $start = Carbon::parse($item['start']);
            $end = Carbon::parse($item['end']);

            // Начинаем от start и продолжаем до end
            while ($start < $end) {
                // Определяем конец текущего 15-минутного отрезка
                $current_end = $start->copy()->addMinutes(15);

                // Если конец текущего отрезка выходит за пределы общего конца
                if ($current_end > $end) {
                    $current_end = $end; // Ограничиваем его общим концом
                }

                // Записываем начальную и конечную даты текущего отрезка
                $new_timeslots[] = [
                    'label' => $start->format('H:i'),
                    'start' => $start,
                    'end' => $current_end,
                    'is_available' => true,
                    'disabled' => false,
                ];

                // Увеличиваем время на 15 минут для следующего отрезка
                $start = $current_end; // Перемещаем start на конец текущего отрезка
            }
        })->reject(fn ($item) => $item['is_available'])->merge($new_timeslots);

        $periods = $periods->map(function ($item) use ($periods, $closing){
            if(!$item['is_available']) return $item;
            $item['available_until'] = $periods->sortBy('start')->where('is_available', false)->where('start', '>', $item['start'])->first() ? $periods->sortBy('start')->where('is_available', false)->where('start', '>', $item['start'])->first()['start']->format('H:i') : $closing->format('H:i');
            return $item;
        });

        return $periods->sortBy('start')->values()->toArray();
    }

    public function getAvailableTimeslots(Workspace $workspace, Carbon $startDatetime)
    {

        $bookingItem =  BookingItem::where('workspace_id', $workspace->id)
                            ->where('start_datetime', '>', $startDatetime)
                            ->whereDate('start_datetime', $startDatetime->toDateString()) // Фильтр по текущей дате
                            ->first();

        // Преобразуем строки в объекты Carbon
        $startRental = Carbon::parse($startDatetime)->addMinutes(15);
        $nextRental = $bookingItem ? Carbon::parse($bookingItem->start_datetime) : $startDatetime->copy()->setTime(22, 0); // TODO: Заменить на время из графика работы коворкинга

        // Округляем минуты в большую сторону до ближайшего интервала (00, 15, 30, 45)
        $minutes = $startRental->minute;

        // Определяем ближайший интервал
        if ($minutes % 15 === 0) {
            // Если уже на интервале, ничего не делаем
            $startRental->second(0);
        } else {
            // Округляем вверх к следующему интервалу
            $nextInterval = ceil($minutes / 15) * 15;

            if ($nextInterval === 60) {
                $startRental->addHour()->minute(0)->second(0);
            } else {
                $startRental->minute($nextInterval)->second(0);
            }
        }

        // Создаем массив интервалов
        $intervals = [];
        while ($startRental->lessThan($nextRental)) {
            $intervals[] = [
                'label' => $startRental->format('H:i'),
                'datetime' => $startRental->copy()
                ];
            $startRental->addMinutes(15);
        }
        $intervals[] = [
            'label' => $startRental->format('H:i'),
            'datetime' => $startRental->copy()
        ];
        $startRental->addMinutes(15);

        return $intervals;
    }

    public function check(Workspace $workspace, Request $request)
    {
        $startDateTime = Carbon::parse($request->input('start_datetime'));
        $result = [
            'available' => $workspace->checkTimeIsAvailable($startDateTime),
            'timeslots' => $this->getAvailableTimeslots($workspace, $startDateTime),
            'hasEndTimeLimit' => BookingItem::hasEndTimeLimit($startDateTime, $workspace->id),
            'nextBooking' => BookingItem::getNextBooking($startDateTime, $workspace->id) ? BookingItem::getNextBooking($startDateTime, $workspace->id) : (object)[], // Возвращаем пустой объект если нет следующей брони
        ];
        return response()->json($result);
        try {

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

    }

    public function create(Request $request)
    {
        // TODO: Реализовать проверку по свободным таймслотам
        $request->validate([
            'coworking' => ['required'],
            'workspace' => ['required'],
            'startTime' => ['required'],
            'endTime' => ['required'],
            'date' => 'required|date',
            'status' => 'nullable'
        ]);

        $user = User::firstOrCreate(['email' => 'loginov.sch120@mail.ru']);
        $booking = new Booking();
        $booking->date = Carbon::parse($request->input('date'));
        $booking->status = $request->input('status') ? $request->input('status') : 'Pending';
        $booking->coworking_id = $request->input('coworking');
        $booking->partner_id = $request->input('partner');
        $booking->user_id = $user->id;
        $booking->save();

        $start_time = Carbon::parse($request->input('startTime'));
        $end_time = Carbon::parse($request->input('endTime'));

        $item = new BookingItem();
        $item->booking_date = $booking->date;
        $item->workspace_id = $request->input('workspace');
        $item->coworking_id = $request->input('coworking');
        $item->start_datetime = $start_time;
        $item->end_datetime = $end_time;
        $booking->items()->save($item);

        return $booking;
    }

    public function confirm(Booking $booking)
    {
        try {
            // Проверяем, может ли бронь быть подтверждена
            if ($booking->status !== 'Pending') {
                return response()->json([
                    'message' => 'Бронирование может быть подтверждено только из статуса Pending',
                    'current_status' => $booking->status
                ], 422);
            }

            // Подтверждаем бронирование
            $booking->confirm();

            // Если нужно выполнить дополнительные действия после подтверждения
            // Например, отправить уведомление пользователю
            // Notification::send($booking->user, new BookingConfirmed($booking));

            return response()->json([
                'message' => 'Бронирование успешно подтверждено',
                'booking' => $booking->fresh()
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Ошибка при подтверждении бронирования',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function cancel(Booking $booking)
    {
        try {
            // Проверяем, может ли бронь быть подтверждена
            if ($booking->status !== 'Pending') {
                return response()->json([
                    'message' => 'Бронирование может быть подтверждено только из статуса Pending',
                    'current_status' => $booking->status
                ], 422);
            }

            // Подтверждаем бронирование
            $booking->cancel();

            // Если нужно выполнить дополнительные действия после подтверждения
            // Например, отправить уведомление пользователю
            // Notification::send($booking->user, new BookingConfirmed($booking));

            return response()->json([
                'message' => 'Бронирование успешно отклонено',
                'booking' => $booking->fresh()
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Ошибка при подтверждении бронирования',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
