<?php

namespace App\Services\Gateways;

use App\Services\Gateways\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Facades\Http;

class JuntosSeFazGateway implements PaymentGatewayInterface
{
    private string $baseUrl;

    private string $token;

    public function __construct()
    {
        $this->baseUrl = config('services.juntos_se_faz.base_url');
        $this->token = config('services.juntos_se_faz.token');
    }

    private function client()
    {
        return Http::baseUrl($this->baseUrl)
            ->withToken($this->token)
            ->acceptJson()
            ->asJson()
            ->timeout(15)
            ->connectTimeout(5);
    }

    public function createPayment(array $data): array
    {
        $simulationStatus = config('services.juntos_se_faz.simulation_status');
    
        if (app()->environment(['local', 'testing']) && $simulationStatus) {
            $data['status'] = $simulationStatus;
        }
    
        $response = $this->client()->post('/payments', $data);
    
        $response->throw();
    
        return $response->json();
    }

    public function getPayment(string $externalId): array
    {
        $response = $this->client()
            ->get("/payments/{$externalId}");

        $response->throw();

        return $response->json();
    }
}