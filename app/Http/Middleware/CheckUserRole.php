<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *     * @param  mixed  ...$roles
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if(auth()->check()){
            $userrole = auth()->user()->role->slug ??'';
            if(in_array($userrole,$roles)){
                return $next($request);
            }
        }
        abort(403,'Access not allowed');
    }
}
