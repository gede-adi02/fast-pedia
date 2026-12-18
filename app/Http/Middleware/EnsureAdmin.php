<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('admin')->check()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            $status = Auth::guard('user')->check() ? 403 : 401;
            $message = $status === 403
                ? 'Akses ditolak. Halaman ini khusus Admin.'
                : 'Silakan login sebagai admin terlebih dahulu.';

            return response()->json(['message' => $message], $status);
        }

        if (Auth::guard('user')->check()) {
            return redirect()
                ->route('user.dashboard')
                ->with('error', 'Akses ditolak. Halaman ini khusus Admin.');
        }

        return redirect()
            ->route('login')
            ->with('error', 'Silakan login sebagai admin terlebih dahulu.');
    }
}