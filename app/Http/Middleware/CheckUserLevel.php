<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserLevel
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $l3routes = ['departments', 'add_department', 'edit_department', 'users', 'add_user', 'edit_user'];
        $route = $request->route()->getName();

        if(session('user')->level == 'L1') {
            return redirect()->route('index');
        }

        if(session('user')->level != 'L3' && in_array($route, $l3routes)) {
            return redirect()->route('index');
        }

        return $next($request);
    }
}
