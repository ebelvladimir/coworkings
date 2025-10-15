<?php

namespace App\Models\Orders;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingItem extends Model
{
    use HasFactory;

    public static function hasEndTimeLimit(Carbon|string $startDateTime, int $workspaceId): bool
    {
        // Преобразуем $startDateTime в Carbon, если передана строка
        if (!$startDateTime instanceof Carbon) {
            $startDateTime = is_string($startDateTime) ? Carbon::parse($startDateTime) : null;
            if (!$startDateTime) {
                throw new \Exception('Некорректная дата для проверки лимита по времени.');
            }
        }

        return self::where('workspace_id', $workspaceId)
            ->where('start_datetime', '>', $startDateTime)
            ->whereDate('start_datetime', $startDateTime->toDateString()) // Фильтр по текущей дате
            ->exists();
    }

    public static function getNextBooking(Carbon|string $startDateTime, int $workspaceId): ?array
    {
        // Преобразуем $startDateTime в Carbon, если передана строка
        if (!$startDateTime instanceof Carbon) {
            $startDateTime = is_string($startDateTime) ? Carbon::parse($startDateTime) : null;
            if (!$startDateTime) {
                throw new \Exception('Некорректная дата для получения данных о следующем бронировании.');
            }
        }

        $nextBooking = self::where('start_datetime', '>', $startDateTime)
            ->where('workspace_id', $workspaceId)
            ->orderBy('start_datetime', 'asc')
            ->first();

        if ($nextBooking) {
            return [
                'startDatetime' => Carbon::parse($nextBooking->start_datetime)->toDateTimeLocalString(),
                'displayStartTime' => Carbon::parse($nextBooking->start_datetime)->format('H:i'),
                'endDatetime' => Carbon::parse($nextBooking->end_datetime)->toDateTimeLocalString(),
                'displayEndTime' => Carbon::parse($nextBooking->end_datetime)->format('H:i'),
            ];
        } else {
            return null;
        }
    }
}
