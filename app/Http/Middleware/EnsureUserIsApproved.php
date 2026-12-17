<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->status === 'pending') {
            $nip = $user->nip;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('registration.status', ['identifier' => $nip ?: $user->email])
                ->with('warning', 'Pendaftaran akun Anda masih berstatus Menunggu Persetujuan dari Administrator.');
        }

        if ($user->status === 'rejected') {
            $reason = $user->rejection_reason ?: 'Permohonan akun Anda tidak disetujui.';
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['login' => "Akun ditolak: {$reason}"]);
        }

        if ($user->status !== 'approved') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['login' => 'Akun Anda dinonaktifkan atau belum aktif.']);
        }

        return $next($request);
    }
}
