<?php

namespace App\Models\Orders;

use App\Models\Coworkings\Coworking;
use App\Models\Coworkings\Tariff;
use App\Models\Partner;
use App\Models\Payments\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'status',
        'coworking_id',
        'partner_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public const STATUSES = [
        'Pending' => 'Ожидает подтверждения',
        'Confirmed' => 'Подтверждено',
        'Cancelled' => 'Отменено',
        'Completed' => 'Завершено',
        'No-show' => 'Неявка',
    ];

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function coworking()
    {
        return $this->belongsTo(Coworking::class);
    }

    public function getTariffsAttribute()
    {
        return Tariff::where('coworking_id', $this->coworking_id)->orWhere('partner_id', $this->partner_id)->get();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Методы для работы со статусами
    public function isPending(): bool
    {
        return $this->status === 'Pending';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'Confirmed';
    }

    public function confirm(): void
    {
        $this->update(['status' => 'Confirmed']);
    }

    public function cancel(): void
    {
        $this->update(['status' => 'Cancelled']);
    }
}
