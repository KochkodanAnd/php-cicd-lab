<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckScannerToken
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('POST') &&
            $request->header('X-Scanner-Token') !== 'warehouse-scanner-2026') {
            return response()->json([
                'status' => 'access_denied',
                'message' => 'Invalid or missing scanner token',
            ], 403);
        }

        $response = $next($request);
        $response->headers->set('X-Security-Policy', 'Enforced');

        return $response;
    }
}
