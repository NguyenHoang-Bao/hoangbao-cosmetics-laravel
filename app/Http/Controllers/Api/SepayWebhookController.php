<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SepayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Endpoint nhận Webhook biến động số dư từ SePay (POST /api/webhooks/sepay).
 * Xác thực qua Header: Authorization: Apikey <SEPAY_API_KEY>
 */
class SepayWebhookController extends Controller
{
    public function handle(Request $request, SepayService $sepayService): JsonResponse
    {
        if (!$sepayService->verifyWebhookAuth($request)) {
            Log::warning('SePay webhook unauthorized request', [
                'ip'     => $request->ip(),
                'reason' => $sepayService->diagnoseWebhookAuthFailure($request),
            ]);

            return $this->jsonResponse([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $payload = $request->all();

        if (!isset($payload['id']) || !is_numeric($payload['id'])) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Invalid payload: missing transaction id',
            ], 422);
        }

        try {
            $transaction = $sepayService->handleWebhook($payload);
        } catch (RuntimeException $e) {
            Log::error('SePay webhook processing error', [
                'sepay_id' => $payload['id'] ?? null,
                'error'    => $e->getMessage(),
            ]);

            return $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return $this->jsonResponse([
            'success'            => true,
            'transaction_id'     => $transaction->id,
            'sepay_id'           => $transaction->sepay_id,
            'status'             => $transaction->status,
            'order_code_matched' => $transaction->order_code_matched,
        ], 200);
    }

    /** Trả JSON kèm Content-Length để mọi reverse proxy/tunnel đóng kết nối TLS sạch sẽ. */
    private function jsonResponse(array $data, int $status): JsonResponse
    {
        $response = response()->json($data, $status);
        $response->header('Content-Length', (string) strlen((string) $response->getContent()));

        return $response;
    }
}
