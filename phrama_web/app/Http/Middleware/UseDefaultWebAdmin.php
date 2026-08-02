<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UseDefaultWebAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            $admin = User::where('email', 'admin@admin.com')->first();

            if ($admin) {
                Auth::login($admin);
            }
        }

        return $next($request);
    }
}
