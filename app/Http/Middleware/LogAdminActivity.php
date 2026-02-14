<?php

namespace App\Http\Middleware;

use App\Actions\Audit\LogActivityAction;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogAdminActivity
{
    public function __construct(
        protected LogActivityAction $logActivity
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->user() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $this->logActivity->execute(
                $request->user(),
                $request->method() . ' ' . $request->path(),
                $request->route()?->getName()
            );
        }

        return $response;
    }
}
