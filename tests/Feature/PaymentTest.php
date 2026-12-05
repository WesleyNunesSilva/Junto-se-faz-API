<?php

use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'services.juntos_se_faz.base_url' =>
            'https://www.juntosefaz.com.br/gateway/api/v1',

        'services.juntos_se_faz.token' => 'test-token',
        'services.juntos_se_faz.simulation_status' => null,
    ]);
});

it('creates a customer successfully', function () {
    $response = $this->postJson('/api/customers', [
        'name' => 'Cliente Teste',
        'email' => 'cliente@teste.com',
        'document' => '12345678900',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Cliente Teste');

    $this->assertDatabaseHas('customers', [
        'email' => 'cliente@teste.com',
    ]);
});

it('creates a payment successfully', function () {
    Http::fake([
        'www.juntosefaz.com.br/*' => Http::response([
            'id' => 'payments_test123',
            'status' => 'pending',
            'pix_code' => 'SIMULATED_PIX_TEST',
        ], 201),
    ]);

    $customer = Customer::create([
        'name' => 'Cliente Teste',
        'email' => 'cliente@teste.com',
        'document' => '12345678900',
    ]);

    $response = $this->postJson('/api/payments', [
        'customer_id' => $customer->id,
        'amount' => 39.90,
        'payment_method' => 'pix',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.status', 'pending')
        ->assertJsonPath('data.external_id', 'payments_test123');

    $this->assertDatabaseHas('payments', [
        'customer_id' => $customer->id,
        'external_id' => 'payments_test123',
        'status' => 'pending',
    ]);
});

it('converts an approved gateway payment to paid', function () {
    Http::fake([
        'www.juntosefaz.com.br/*' => Http::response([
            'id' => 'payments_approved123',
            'status' => 'approved',
            'pix_code' => 'SIMULATED_PIX_TEST',
        ], 201),
    ]);

    $customer = Customer::create([
        'name' => 'Cliente Teste',
        'email' => 'cliente@teste.com',
    ]);

    $response = $this->postJson('/api/payments', [
        'customer_id' => $customer->id,
        'amount' => 50,
        'payment_method' => 'pix',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.status', 'paid');

    $this->assertDatabaseHas('payments', [
        'external_id' => 'payments_approved123',
        'status' => 'paid',
    ]);
});

it('rejects payment creation with invalid data', function () {
    $response = $this->postJson('/api/payments', [
        'customer_id' => 9999,
        'amount' => -10,
        'payment_method' => 'credit_card',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors([
            'customer_id',
            'amount',
            'payment_method',
        ]);
});