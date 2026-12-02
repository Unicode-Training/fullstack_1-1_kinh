<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $check = Auth::check();
        if ($check) {
            return $next($request);
        }

        // return redirect()->guest(route('login')); //lưu indented
        return redirect()->route('login', [
            'next' => url()->current()
        ]);
    }
}
