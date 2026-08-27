<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and is the admin user
        if (!Auth::check()) {
            return redirect()->route('home')
                ->with('error', 'غير مصرح لك بالوصول إلى لوحة التحكم.');
        }

        $user = Auth::user();

        if (method_exists($user, 'hasRole')) {
            if (!$user->hasRole('admin')) {
                return redirect()->route('home')
                    ->with('error', 'غير مصرح لك بالوصول إلى لوحة التحكم.');
            }
        } else {
            if ($user->email !== 'admin@example.com') {
                return redirect()->route('home')
                    ->with('error', 'غير مصرح لك بالوصول إلى لوحة التحكم.');
            }
        }

        return $next($request);
    }
}
