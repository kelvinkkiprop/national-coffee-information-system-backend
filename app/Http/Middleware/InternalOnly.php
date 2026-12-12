<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InternalOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // return $next($request);
        if(!auth()->check()){
            return response()->json([
                'status' => 'failed',
                'message' => 'Unauthenticated'
            ], 401);
        }
        if(auth()->user()->role?->type_id!=1){
            return response()->json([
                'status' => 'failed',
                'message' => 'Access denied due to limited privileges'
            ], 403);
        }
        return $next($request);
    }
}
