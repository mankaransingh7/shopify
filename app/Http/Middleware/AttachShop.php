<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AttachShop
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user=request()->user();
        if(!$user || !$user->shop){
            return response()->json(['error'=>'shop not found'],404);
        }
        $request->merge(['shop'=>$user->shop]);
        return $next($request);
    }
}
