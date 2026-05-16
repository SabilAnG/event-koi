<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function midtrans(Request $request, PaymentService $service): JsonResponse
    {
        $payment = $service->handleWebhook($request->all());
        return response()->json(['ok' => (bool) $payment]);
    }
}
