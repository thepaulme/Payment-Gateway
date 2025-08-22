<?php

namespace App\Services;

use App\Models\Payment;
use App\Services\PaymentGatewayLimitService;

use Illuminate\Support\Facades\Validator;

class PaymentGateway2CallbackService
{
    public function handleGateway2Callback($request, PaymentGatewayLimitService $paymentGatewayLimitService)
    {
        $data = $request->all();

        // Валидация входящих данных
        $validator = Validator::make($data, [
            'project' => 'required|integer',
            'invoice' => 'required|integer',
            'status' => 'required|string|in:created,inprogress,paid,expired,rejected',
            'amount' => 'required|integer',
            'amount_paid' => 'required|integer',
            'rand' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $authHeader = $request->header('Authorization', '');

        // Проверка идентификатора продавца
        if ($data['project'] != config('payment_gateways.gateway2.app_id')) {
            return response()->json(['error' => 'Invalid project'], 400);
        }

        // Проверка подписи в заголовке Authorization
        if (!$authHeader || !$this->validateGateway2Signature($data, $authHeader)) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Поиск платежа по external_id
        $payment = Payment::where('gateway', 'gateway2')
                         ->where('gateway_payment_id', $data['invoice'])
                         ->first();

        if (!$payment) {
            return response()->json(['error' => 'Payment not found'], 404);
        }

        // Проверка лимитов только для завершенных платежей
        if (in_array($data['status'], ['paid']) && 
            !$paymentGatewayLimitService->checkGatewayLimit('gateway2', $data['amount_paid'])) {

            return response()->json(['error' => 'Daily limit exceeded'], 429);
        }

        // Обновление статуса платежа
        $payment->update(['status' => $data['status']]);

        return response()->json(['status' => 'Success', 'payment' => $payment]);
    }

    private function validateGateway2Signature(array $data, string $authHeader): bool
    {
        $sign = str_replace('Authorization: ', '', $authHeader);

        ksort($data);

        $string = implode('.', $data) . config('payment_gateways.gateway2.app_key');
        $hash = md5($string);

        return hash_equals($hash, $sign);
    }
}
