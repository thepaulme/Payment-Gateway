<?php

namespace App\Models;

use App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    // статусы платежа
    const STATUS_NEW = 'new';               // новый
    const STATUS_CREATED = 'created';       // создан
    const STATUS_PENDING = 'pending';       // ожидание
    const STATUS_COMPLETED = 'completed';   // завершён
    const STATUS_EXPIRED = 'expired';       // истёк
    const STATUS_REJECTED = 'rejected';     // отклонён
    const STATUS_INPROGRESS = 'inprogress'; // в процессе
    const STATUS_PAID = 'paid';             // оплачено

    protected $fillable = [
        'user_id',
        'gateway', // 'gateway1' или 'gateway2'
        'gateway_payment_id',
        'status',
        'amount',
        'amount_paid',
        'status_changed_at',
    ];

    protected $casts = [
        'status_changed_at' => 'datetime',
        'amount' => 'integer',
        'amount_paid' => 'integer',
    ];

    public static $statusesMap = [
        'gateway1' => [
            self::STATUS_NEW,
            self::STATUS_PENDING,
            self::STATUS_COMPLETED,
            self::STATUS_EXPIRED,
            self::STATUS_REJECTED
        ],
        'gateway2' => [
            self::STATUS_CREATED,
            self::STATUS_INPROGRESS,
            self::STATUS_PAID,
            self::STATUS_EXPIRED,
            self::STATUS_REJECTED
        ]
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
