<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class SslCommerzService
{
    public function createSession(array $payload): array
    {
        $response = Http::asForm()
            ->acceptJson()
            ->timeout(30)
            ->post((string) config('sslcommerz.session_url'), [
                'store_id' => config('sslcommerz.store_id'),
                'store_passwd' => config('sslcommerz.store_password'),
                ...$payload,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('SSLCommerz session creation failed.');
        }

        $body = $response->json();

        if (! is_array($body) || ($body['status'] ?? null) !== 'SUCCESS' || empty($body['GatewayPageURL'])) {
            throw new RuntimeException('SSLCommerz returned an invalid session response.');
        }

        return $body;
    }

    public function validatePayment(string $valId): array
    {
        $response = Http::asForm()
            ->acceptJson()
            ->timeout(30)
            ->post((string) config('sslcommerz.validation_url'), [
                'val_id' => $valId,
                'store_id' => config('sslcommerz.store_id'),
                'store_passwd' => config('sslcommerz.store_password'),
                'format' => 'json',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('SSLCommerz payment validation failed.');
        }

        $body = $response->json();

        if (! is_array($body)) {
            throw new RuntimeException('SSLCommerz returned an invalid validation response.');
        }

        return $body;
    }
}
