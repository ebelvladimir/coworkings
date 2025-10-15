<?php

namespace App\Models;

use App\Models\Coworkings\Coworking;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    // Отношения
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coworking(): BelongsTo
    {
        return $this->belongsTo(Coworking::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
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