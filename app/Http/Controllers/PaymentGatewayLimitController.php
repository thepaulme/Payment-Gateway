<?php

namespace App\Http\Controllers;

use App\Services\PaymentGatewayLimitService;

use Illuminate\Http\Request;
class PaymentGatewayLimitController extends Controller
{
    public function setLimit(Request $request, string $gateway, PaymentGatewayLimitService $paymentService)
    {
        $request->validate([
            'daily_limit' => 'required|integer|min:0'
        ]);

        $limit = $paymentService->setGatewayLimit(
            $gateway,
            $request->daily_limit
        );

        return response()->json($limit);
    }

    // Получение информации о лимитах
    public function getLimits(string $gateway, PaymentGatewayLimitService $paymentService)
    {
        $limits = $paymentService->getGatewayLimits($gateway);
        return response()->json($limits);
    }
}
