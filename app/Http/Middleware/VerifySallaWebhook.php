<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class VerifySallaWebhook
{
    public function handle(Request $request, Closure $next): Response
    {
        // جلب التوكين بأكثر من طريقة لضمان التقاطه من السيرفر
        $token = $request->header('Authorization') 
                 ?? $request->input('authorization') 
                 ?? $request->server('HTTP_AUTHORIZATION');

        $secret = env('SALLA_WEBHOOK_SECRET');

        // 🌟 خزن حالة الميدل وير في الكاش لنرى أين الخلل
        Cache::put('salla_middleware_debug', [
            'token_from_request' => $token,
            'secret_from_env'    => $secret,
            'is_matched'         => ($token && $secret && hash_equals($secret, $token)) ? true : false,
        ], now()->addMinutes(10));

        if (!$token) {
            return response()->json(['message' => 'Unauthorized: Missing Authorization Token'], 401);
        }

        if (!hash_equals($secret, $token)) {
            return response()->json(['message' => 'Unauthorized: Invalid Token'], 401);
        }

        return $next($request);
    }
}