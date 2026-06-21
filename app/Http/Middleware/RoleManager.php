<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $authUserRole = Auth::user()->role;

        switch ($role) {
            case 'admin':
                if ($authUserRole == 'admin') {
                    return $next($request);
                }
                break;

            case 'student':
                if ($authUserRole == 'student') {
                    return $next($request);
                }
                break;

            case 'user':
                if ($authUserRole == 'user') {
                    return $next($request);
                }
                break;
        }

        switch($authUserRole){
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'student':
                return redirect()->route('student.dashboard');
            case 'user':
                return redirect()->route('user.dashboard');
        }

        return redirect()->route('login');
    }
}
