<?php

namespace App\Models\Coworkings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $min_minutes
 * @property mixed $max_minutes
 * @property mixed $name
 * @property mixed $price
 * @property mixed $description
 * @property mixed $metro_station_id
 * @property mixed $coworking_id
 * @property mixed $id
 * @property mixed $partner_id
 * @property mixed $minutes_count
 *
 */
class Tariff extends Model
{
    use HasFactory;
    protected $appends=['minutes_formated'];
    public function getMinutesFormatedAttribute()
    {
        $minutes = $this->minutes_count;

        if ($minutes < 60) {
            return "{$minutes} " . $this->pluralizeMinutes($minutes);
        } elseif ($minutes == 60) {
            return "1 час";
        } else {
            $hours = floor($minutes / 60);
            $remainingMinutes = $minutes % 60;

            return "{$hours} " . $this->pluralizeHours($hours) . ($remainingMinutes > 0 ? " {$remainingMinutes} " . $this->pluralizeMinutes($remainingMinutes) : '');
        }
    }

    private function pluralizeHours($count)
    {
        if ($count % 10 == 1 && $count % 100 != 11) {
            return 'час';
        } elseif ($count % 10 >= 2 && $count % 10 <= 4 && ($count % 100 < 10 || $count % 100 >= 20)) {
            return 'часа';
        } else {
            return 'часов';
        }
    }

    private function pluralizeMinutes($count)
    {
        if ($count % 10 == 1 && $count % 100 != 11) {
            return 'минута';
        } elseif ($count % 10 >= 2 && $count % 10 <= 4 && ($count % 100 < 10 || $count % 100 >= 20)) {
            return 'минуты';
        } else {
            return 'минут';
        }
    }
}
