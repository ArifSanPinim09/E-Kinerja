<?php

namespace App\Http\Middleware;

use App\Models\PeriodePenilaian;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckActivePeriodeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user || !$user->sekolah_id) {
            return redirect()->back()
                ->with('error', 'Anda tidak terdaftar di sekolah manapun.');
        }

        $activePeriode = PeriodePenilaian::where('sekolah_id', $user->sekolah_id)
            ->where('status', 'aktif')
            ->first();

        if (!$activePeriode) {
            return redirect()->back()
                ->with('error', 'Tidak ada periode penilaian aktif. Silakan hubungi Admin Sekolah.');
        }

        // Inject active periode into request
        $request->merge(['active_periode' => $activePeriode]);

        return $next($request);
    }
}
