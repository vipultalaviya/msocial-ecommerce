<?php

namespace App\Http\Middleware\User;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Authentication
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
    	\Auth::shouldUse('user');
        $response = array(
            'status' => 401,
            'message' => 'Authorization token is invalid',
            'data' => []
        );
        if ($request->hasHeader('Authorization')) {
            try {
                /** @var array $token */
                $token = decrypt($request->header('Authorization'));
            } catch (\Exception $e) {
                return response()->json($response, 401);
            }

            if (
                isset($token['user_id']) &&
                isset($token['user_type']) &&
                $token['user_type'] == User::class &&
                $user = User::find($token['user_id'])
            ) {
                \Auth::login($user);
            } else {
                return response()->json($response, 401);
            }
        } else {
            return response()->json($response, 401);
        }
        return $next($request);
    }
}
