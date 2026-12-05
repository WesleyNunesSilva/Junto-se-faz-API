<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'PayFlow API',
    version: '1.0.0',
    description: 'API para criação e consulta de pagamentos integrada ao gateway Juntos Se Faz.'
)]
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}