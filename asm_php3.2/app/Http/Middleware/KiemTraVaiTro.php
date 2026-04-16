<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KiemTraVaiTro
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->guest(route('login'));
        }

        if (! in_array($request->user()->role, $roles, true)) {
            return redirect('/')->withErrors([
                'quyen' => 'Tai khoan cua ban khong co quyen truy cap chuc nang nay.',
            ]);
        }

        return $next($request);
    }
}
