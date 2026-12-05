<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use RuntimeException;

class PaymentController extends Controller
{

    #[OA\Get(
        path: '/api/payments',
        summary: 'Listar pagamentos',
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(
                name: 'status',
                description: 'Filtrar pagamentos pelo status',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'string',
                    enum: ['pending', 'paid', 'failed', 'cancelled', 'refunded']
                )
            ),
            new OA\Parameter(
                name: 'customer_id',
                description: 'Filtrar pagamentos pelo ID do cliente',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista paginada de pagamentos',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'reference', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'external_id', type: 'string', example: 'pay_123'),
                                    new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                                    new OA\Property(property: 'amount', type: 'string', example: '150.00'),
                                    new OA\Property(property: 'currency', type: 'string', example: 'BRL'),
                                    new OA\Property(property: 'payment_method', type: 'string', example: 'pix'),
                                    new OA\Property(property: 'status', type: 'string', example: 'pending'),
                                    new OA\Property(property: 'pix_code', type: 'string', nullable: true),
                                    new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                ]
                            )
                        ),
                        new OA\Property(property: 'links', type: 'object'),
                        new OA\Property(property: 'meta', type: 'object'),
                    ]
                )
            ),
        ],
    )]

    public function index(Request $request)
    {
        $payments = Payment::query()
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->customer_id, function ($query, $customerId) {
                $query->where('customer_id', $customerId);
            })
            ->latest()
            ->paginate(15);

        return PaymentResource::collection($payments);
    }
    
    #[OA\Post(
        path: '/api/payments',
        summary: 'Criar pagamento',
        tags: ['Payments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['customer_id', 'amount', 'payment_method'],
                properties: [
                    new OA\Property(
                        property: 'customer_id',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'amount',
                        type: 'number',
                        format: 'float',
                        example: 150.00
                    ),
                    new OA\Property(
                        property: 'payment_method',
                        type: 'string',
                        enum: ['pix'],
                        example: 'pix'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Pagamento criado com sucesso',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'reference', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'external_id', type: 'string', example: 'pay_123'),
                                new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                                new OA\Property(property: 'amount', type: 'string', example: '150.00'),
                                new OA\Property(property: 'currency', type: 'string', example: 'BRL'),
                                new OA\Property(property: 'payment_method', type: 'string', example: 'pix'),
                                new OA\Property(property: 'status', type: 'string', example: 'pending'),
                                new OA\Property(property: 'pix_code', type: 'string', nullable: true),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Dados inválidos'
            ),
            new OA\Response(
                response: 502,
                description: 'Falha na comunicação com o gateway de pagamento'
            ),
        ]
    )]

    public function store(
        StorePaymentRequest $request,
        PaymentService $paymentService
    ) {
        try {
            $payment = $paymentService->createPayment(
                $request->validated()
            );

            return (new PaymentResource($payment))
                ->response()
                ->setStatusCode(201);

        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 502);
        }
    }

    #[OA\Get(
        path: '/api/payments/{payment}',
        summary: 'Consultar pagamento por ID',
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(
                name: 'payment',
                description: 'ID do pagamento cadastrado na PayFlow API',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'integer',
                    example: 1
                )
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Pagamento encontrado',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'reference', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'external_id', type: 'string', example: 'pay_123'),
                                new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                                new OA\Property(property: 'amount', type: 'string', example: '150.00'),
                                new OA\Property(property: 'currency', type: 'string', example: 'BRL'),
                                new OA\Property(property: 'payment_method', type: 'string', example: 'pix'),
                                new OA\Property(property: 'status', type: 'string', example: 'pending'),
                                new OA\Property(property: 'pix_code', type: 'string', nullable: true),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Pagamento não encontrado'
            ),
        ]
    )]
    
    public function show(Payment $payment)
    {
        return new PaymentResource($payment);
    }
}