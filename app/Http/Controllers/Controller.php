<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Warehouse Management API',
    description: 'Laboratory 8 - Secure REST API'
)]
#[OA\Server(url: 'http://127.0.0.1:8000/api/v1')]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer'
)]
abstract class Controller
{
    use AuthorizesRequests;
}
