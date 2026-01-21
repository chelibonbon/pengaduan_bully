<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        $user = auth()->user();

        // Check if user is active
        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Akun Anda tidak aktif.');
        }

        // Check role
        if ($user->role !== $role) {
            $message = match($role) {
                'admin' => 'Halaman ini hanya dapat diakses oleh Admin.',
                'guru' => 'Halaman ini hanya dapat diakses oleh Guru.',
                'siswa' => 'Halaman ini hanya dapat diakses oleh Siswa.',
                default => 'Anda tidak memiliki akses ke halaman ini.'
            };
            
            return redirect()->route('dashboard')->with('error', $message);
        }

        return $next($request);
    }
}
