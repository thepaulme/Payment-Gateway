<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\PaymentGatewayLimitService;
use App\Services\PaymentGateway1CallbackService;

class PaymentGateway1CallbackController extends Controller
{
    protected $limitService;

    protected $callbackService;

    public function __construct(PaymentGateway1CallbackService $callbackService, PaymentGatewayLimitService $limitService)
    {
        $this->callbackService = $callbackService;
        $this->limitService = $limitService;
    }
    public function gateway1Callback(Request $request)
    {
        return $this->callbackService->handleGateway1Callback($request, $this->limitService);
    }
}
