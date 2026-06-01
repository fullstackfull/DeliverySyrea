<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompanyActivationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next): Response
    // {
    //     if(tenant() && !settings() ):
    //          return response()->view('domain_not_activate');
    //    endif;
    //     return $next($request);
    // }
    public function handle(Request $request, Closure $next): Response
{
    // 👇 السماح لـ localhost و *.test
    $host = request()->getHost();
    $isLocal = in_array($host, ['localhost', '127.0.0.1', '::1']) 
               || str_ends_with($host, '.test')
               || str_ends_with($host, '.local');

    if(tenant() && !settings() && !$isLocal):
         return response()->view('domain_not_activate');
    endif;
    
    return $next($request);
}
}
