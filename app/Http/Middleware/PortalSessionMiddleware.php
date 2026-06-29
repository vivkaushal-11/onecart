<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PortalSessionMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $adminDomain = parse_url(config('eshopper.admin_domain'), PHP_URL_HOST) ?: config('eshopper.admin_domain');
        $customerDomain = parse_url(config('eshopper.customer_domain'), PHP_URL_HOST) ?: config('eshopper.customer_domain');

        if ($host === $adminDomain || str_starts_with($request->path(), 'admin')) {
            config(['session.cookie' => 'eshopper_admin_session']);
        }

        if ($host === $customerDomain || ! str_starts_with($request->path(), 'admin')) {
            config(['session.cookie' => 'eshopper_customer_session']);
        }

        return $next($request);
    }
}
