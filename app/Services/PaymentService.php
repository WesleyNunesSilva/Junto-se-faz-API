<?php

namespace App\Services;

use App\Enums\PaymentStatusEnum;
use App\Models\Customer;
use App\Models\Payment;
use App\Services\Gateways\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Str;
use RuntimeException;

class PaymentService
{
    public function __construct(
        private PaymentGatewayInterface $gateway
    ) {}

    public function createPayment(array $data): Payment
    {
        $payment = Payment::create([
            'customer_id' => $data['customer_id'],
            'reference' => (string) Str::uuid(),
            'amount' => $data['amount'],
            'currency' => 'BRL',
            'payment_method' => $data['payment_method'],
            'status' => PaymentStatusEnum::PENDING,
        ]);

        try {
            $response = $this->gateway->createPayment([
                'amount' => (float) $payment->amount,
                'currency' => $payment->currency,
                'reference' => $payment->reference,
                'method' => $payment->payment_method,
            ]);

            if (!isset($response['id'], $response['status'])) {
                throw new \UnexpectedValueException(
                    'Resposta inválida recebida do gateway.'
                );
            }

            $payment->update([
                'external_id' => $response['id'],
                'status' => $this->mapStatus($response['status']),
                'pix_code' => $response['pix_code'] ?? null,
                'gateway_response' => $response,
                'integration_error' => null,
            ]);

            return $payment->fresh();
        } catch (ConnectionException | RequestException | \UnexpectedValueException $exception) {
            $payment->update([
                'integration_error' => $exception->getMessage(),
            ]);

            throw new RuntimeException(
                'Não foi possível processar a solicitação no gateway.',
                previous: $exception
            );
        }
    }

    private function mapStatus(string $status): PaymentStatusEnum
    {
        return match ($status) {
            'approved' => PaymentStatusEnum::PAID,
            'declined', 'failed' => PaymentStatusEnum::FAILED,
            default => PaymentStatusEnum::PENDING,
        };
    }
}