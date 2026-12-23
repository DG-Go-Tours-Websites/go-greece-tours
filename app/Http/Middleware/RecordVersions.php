<?php

namespace App\Http\Middleware;

use App\Services\History\VersionContext;
use App\Services\History\Versions;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Wraps every admin request that changes data in ONE database transaction and records a before/after history entry for each
 * versioned item it changed, inside that same transaction (so the change and its history are saved together or not at all).
 */
class RecordVersions
{
    public function handle(Request $request, Closure $next)
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true) || ! $request->user('admin')) {
            return $next($request);
        }

        $context = app(VersionContext::class);

        try {
            return DB::transaction(function () use ($request, $next, $context) {
                $context->begin();

                // Items the URL points at ({package}, {faq}...): remember how they are right now, before the controller touches them.
                $route = $request->route();
                if ($route) {
                    app('router')->substituteBindings($route);
                    foreach ($route->parameters() as $param) {
                        if ($param instanceof Model && Versions::rootOf($param)) {
                            $context->watch(Versions::rootOf($param));
                        }
                    }
                }

                $response = $next($request);

                // A failed validation or an error is an exception or a redirect back with errors: nothing to record then.
                $context->flush();

                return $response;
            });
        } finally {
            $context->end();
        }
    }
}
