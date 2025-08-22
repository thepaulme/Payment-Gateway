<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\PaymentGatewayLimitService;
use App\Services\PaymentGateway2CallbackService;

class PaymentGateway2CallbackController extends Controller
{
    protected $limitService;

    protected $callbackService;

    public function __construct(PaymentGateway2CallbackService $callbackService, PaymentGatewayLimitService $limitService)
    {
        $this->callbackService = $callbackService;
        $this->limitService = $limitService;
    }
    public function gateway2Callback(Request $request)
    {
        return $this->callbackService->handleGateway2Callback($request, $this->limitService);
    }
}
