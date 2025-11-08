<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Cors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Origin (prefer explicit Origin header when present)
        $origin = $request->headers->get('Origin') ?? '*';

        // Handle preflight requests
        if ($request->isMethod('OPTIONS')) {
            $response = response('', 200);
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept, Origin');
            $response->headers->set('Access-Control-Allow-Credentials', 'true');
            return $response;
        }
        try {
            $response = $next($request);
        } catch (\Throwable $e) {
            // If an exception was thrown, render it to a response so we can
            // attach CORS headers before returning to the client. This
            // prevents browsers from blocking error responses due to missing
            // CORS headers (common with 4xx/5xx validation errors).
            $exceptionHandler = app(\Illuminate\Contracts\Debug\ExceptionHandler::class);
            $response = $exceptionHandler->render($request, $e);
        }

        // Add CORS headers to all responses
        $origin = $request->headers->get('Origin') ?? '*';
        $response->headers->set('Access-Control-Allow-Origin', $origin);
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept, Origin');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');

        return $response;
    }
}
