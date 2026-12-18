<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('user')->check()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            $status = Auth::guard('admin')->check() ? 403 : 401;
            $message = $status === 403
                ? 'Akses ditolak. Halaman ini khusus User.'
                : 'Silakan login terlebih dahulu.';

            return response()->json(['message' => $message], $status);
        }

        if (Auth::guard('admin')->check()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Akses ditolak. Halaman ini khusus User.');
        }

        return redirect()
            ->route('login')
            ->with('error', 'Silakan login terlebih dahulu.');
    }
}