<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use OpenApi\Attributes as OA;

class CustomerController extends Controller
{

    #[OA\Post(
        path: '/api/customers',
        summary: 'Cadastrar cliente',
        tags: ['Customers'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Cliente Teste'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'cliente@teste.com'),
                    new OA\Property(property: 'document', type: 'string', example: '12345678900', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Cliente cadastrado com sucesso'
            ),
            new OA\Response(
                response: 422,
                description: 'Dados inválidos'
            ),
        ]
    )]
    
    public function store(StoreCustomerRequest $request)
    {
        $customer = Customer::create($request->validated());

        return (new CustomerResource($customer))
            ->response()
            ->setStatusCode(201);
    }
}