<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentGatewayLimit extends Model
{
    use HasFactory;

    protected $fillable = [
        'gateway',
        'daily_limit',
        'current_daily_amount',
        'last_reset_date',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}