<?php

namespace App\Services;

use App\Traits\ConsumesExternalServices;
use Illuminate\Support\Facades\Http;

class PayPalService
{
    use ConsumesExternalServices;

    protected $baseUri;
    protected $clientId;
    protected $clientSecret;

 public function __construct($clientId = null, $clientSecret = null)
{
    $this->baseUri      = rtrim(config('services.paypal.base_uri'), '/');
    $this->clientId     = $clientId ?? config('services.paypal.client_id');
    $this->clientSecret = $clientSecret ?? config('services.paypal.client_secret');

    if (empty($this->clientId) || empty($this->clientSecret)) {
        throw new \InvalidArgumentException('PayPalService requiere clientId y clientSecret válidos.');
    }
}

    /**
     * Se llama desde tu trait antes de cada request.
     * Debe poner Bearer <access_token>, NO Basic.
     */
    public function resolveAuthorization(&$queryParams, &$formParams, &$headers)
    {
        $headers['Authorization'] = 'Bearer '.$this->getAccessToken();
        if (!isset($headers['Content-Type'])) {
            $headers['Content-Type'] = 'application/json';
        }
    }

    public function decodeResponse($response)
    {
        return json_decode($response);
    }

    /**
     * Pide token a /v1/oauth2/token usando Basic y lo cachea 8 minutos.
     */
    protected function getAccessToken()
    {
        return cache()->remember('paypal_access_token_'.$this->clientId, now()->addMinutes(8), function () {
            $resp = Http::asForm()
                ->withBasicAuth($this->clientId, $this->clientSecret)
                ->post($this->baseUri.'/v1/oauth2/token', [
                    'grant_type' => 'client_credentials',
                ])
                ->throw()
                ->json();

            return $resp['access_token'] ?? null;
        });
    }

    public function createOrder($value, $currency)
    {
        // Asegura string con 2 decimales y moneda en mayúsculas
        $amount   = number_format((float) $value, 2, '.', '');
        $currency = strtoupper($currency);

        return $this->makeRequest(
            'POST',
            '/v2/checkout/orders',
            [],
            [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => (string) $amount,
                        ],
                    ],
                ],
                'application_context' => [
                    'brand_name' => mb_strimwidth(config('app.name'), 0, 127, ''), // PayPal limita a 127 chars
                    'shipping_preference' => 'NO_SHIPPING',
                    'user_action' => 'PAY_NOW',
                    // routes ABSOLUTAS; asegúrate que APP_URL es https en .env
                    'return_url' => route('approval', [], true),
                    'cancel_url' => route('cancelled', [], true),
                ],
            ],
            [],
            $isJsonRequest = true
        );
    }

    public function capturePayment($approvalId)
    {
        return $this->makeRequest(
            'POST',
            "/v2/checkout/orders/{$approvalId}/capture",
            [],
            [], // cuerpo vacío
            [
                'Content-Type' => 'application/json',
            ]
        );
    }
}
