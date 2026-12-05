<?php

namespace App\Services\Gateways\Contracts;

interface PaymentGatewayInterface
{
    public function createPayment(array $data): array;

    //public function getPayment(string $externalId): array;
}
