<?php

namespace App\Services;

use App\Models\Payment;

use Illuminate\Support\Facades\Validator;
class PaymentGateway1CallbackService
{
    public function handleGateway1Callback($request, $paymentGatewayLimitService)
    {
        $data = $request->json()->all();

        // Валидация входящих данных
        $validator = Validator::make($data, [
            'merchant_id' => 'required|integer',
            'payment_id' => 'required|integer',
            'status' => 'required|string|in:new,pending,completed,expired,rejected',
            'amount' => 'required|integer',
            'amount_paid' => 'required|integer',
            'timestamp' => 'required|integer',
            'sign' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        // Проверка merchant_id
        if ($data['merchant_id'] != config('payment_gateways.gateway1.merchant_id')) {
            return response()->json(['error' => 'Invalid merchant'], 403);
        }

        // Проверка подписи
        if (!$this->validateGateway1Signature($data)) {
            return response()->json(['error' => 'Invalid signature'], 403);
        }

        // Поиск платежа по external_id
        $payment = Payment::where('gateway', 'gateway1')
                         ->where('gateway_payment_id', $data['payment_id'])
                         ->first();

        if (!$payment) {
            return response()->json(['error' => 'Payment not found'], 404);
        }

        // Проверка лимитов только для завершенных платежей
        if (in_array($data['status'], ['completed']) && 
            !$paymentGatewayLimitService->checkGatewayLimit('gateway1', $data['amount_paid'])) {

            return response()->json(['error' => 'Daily limit exceeded'], 429);
        }

        // Обновление статуса платежа
        $payment->update(['status' => $data['status']]);

        return response()->json(['status' => 'Succcess', 'payment' => $payment]);
    }

    private function validateGateway1Signature(array $data): bool
    {
        $sign = $data['sign'];
        unset($data['sign']);

        ksort($data);
        $string = implode(':', $data) . config('payment_gateways.gateway1.merchant_key');
        $hash = hash('sha256', $string);

        return hash_equals($hash, $sign);
    }
}
