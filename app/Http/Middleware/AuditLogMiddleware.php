<?php

namespace App\Http\Middleware;

use App\Models\SystemAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuditLogMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Logs sensitive operations to the audit log.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log authenticated requests
        if (!Auth::check()) {
            return $response;
        }

        // Only log state-changing operations
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $response;
        }

        // Only log successful operations
        if ($response->getStatusCode() >= 400) {
            return $response;
        }

        // Determine action from HTTP method
        $action = match ($request->method()) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => 'unknown',
        };

        // Extract entity information from route
        $route = $request->route();
        $entityType = null;
        $entityId = null;

        if ($route) {
            $routeName = $route->getName();
            if ($routeName) {
                // Extract entity type from route name (e.g., 'elections.store' -> 'Election')
                $parts = explode('.', $routeName);
                if (count($parts) > 0) {
                    $entityType = ucfirst(rtrim($parts[0], 's'));
                }
            }

            // Get ID from route parameters
            $parameters = $route->parameters();
            foreach (['id', 'election', 'voter', 'candidate'] as $param) {
                if (isset($parameters[$param])) {
                    $entityId = is_object($parameters[$param]) 
                        ? $parameters[$param]->id 
                        : $parameters[$param];
                    break;
                }
            }
        }

        // Log the action
        SystemAuditLog::log(
            action: $action,
            entityType: $entityType,
            entityId: $entityId,
            description: "{$action} {$entityType} via {$request->method()} {$request->path()}"
        );

        return $response;
    }
}
