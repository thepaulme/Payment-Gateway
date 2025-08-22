<?php

namespace App\Services;

use Carbon\Carbon;

use Illuminate\Support\Facades\DB;

use App\Models\PaymentGatewayLimit;

class PaymentGatewayLimitService
{
    public function checkGatewayLimit(string $gateway, int $amount): bool
    {
        return DB::transaction(function () use ($gateway, $amount) {
            $limit = PaymentGatewayLimit::where('gateway', $gateway)->lockForUpdate()->first();

            if (!$limit) {
                $limit = PaymentGatewayLimit::create([
                    'gateway' => $gateway,
                    'daily_limit' => config("payment_gateways.{$gateway}.daily_limit"),
                    'current_daily_amount' => 0,
                    'last_reset_date' => Carbon::today(),
                    'is_active' => true
                ]);
            }

            // Сброс счетчика если новый день
            if ($limit->last_reset_date != Carbon::today()) {
                $limit->current_daily_amount = 0;
                $limit->last_reset_date = Carbon::today();
            }

            // Проверка не превысит ли платеж лимит
            if ($limit->current_daily_amount + $amount > $limit->daily_limit) {
                return false;
            }

            // Обновление текущей суммы
            $limit->current_daily_amount += $amount;
            $limit->save();

            return true;
        });
    }

    // Установка лимита для шлюза
    public function setGatewayLimit(string $gateway, int $dailyLimit)
    {
        $limit = PaymentGatewayLimit::updateOrCreate(
            ['gateway' => $gateway],
            [
                'daily_limit' => $dailyLimit,
                'last_reset_date' => Carbon::today(),
                'current_daily_amount' => 0
            ]
        );

        return $limit;
    }

    // Получение информации о лимитах
    public function getGatewayLimits(string $gateway)
    {
        if ($gateway) {
            return PaymentGatewayLimit::where('gateway', $gateway)->first();
        }

        return PaymentGatewayLimit::all();
    }
}
