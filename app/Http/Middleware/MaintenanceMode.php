<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Shows the maintenance page to the public while leaving a secret link open.
 *
 * Visiting any page with ?preview=MAINTENANCE_KEY drops a cookie and redirects
 * to the same URL without the secret, so the rest of the site browses normally
 * in that browser. Registered twice, because the Filament panel runs its own
 * middleware stack rather than the `web` group: once in bootstrap/app.php for
 * the public site, once in AdminPanelProvider so /admin is gated too. One
 * preview link therefore unlocks both.
 */
class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('orhues.maintenance.enabled')) {
            return $next($request);
        }

        $key = (string) config('orhues.maintenance.key');

        // A misconfigured .env must never lock the site with no way back in.
        if ($key === '') {
            return $next($request);
        }

        $param  = (string) config('orhues.maintenance.param', 'preview');
        $cookie = (string) config('orhues.maintenance.cookie', 'orhues_preview');

        // Stored instead of the raw secret, so rotating MAINTENANCE_KEY
        // invalidates every bypass cookie already out there.
        $token = hash('sha256', $key);

        $given = $request->query($param);

        if (is_string($given)) {
            if ($given === 'off') {
                Cookie::queue(Cookie::forget($cookie));

                return $this->maintenance();
            }

            if (hash_equals($key, $given)) {
                // Redirect so the secret leaves the address bar, shared links,
                // referrers and analytics. Other query params are preserved.
                return redirect($request->fullUrlWithoutQuery($param))
                    ->withCookie(Cookie::make(
                        $cookie,
                        $token,
                        60 * 24 * (int) config('orhues.maintenance.cookie_days', 30),
                        httpOnly: true,
                        sameSite: 'lax',
                    ));
            }

            // A wrong secret gets the same page as everyone else.
            return $this->maintenance();
        }

        $held = $request->cookie($cookie);

        if (is_string($held) && hash_equals($token, $held)) {
            return $next($request);
        }

        return $this->maintenance();
    }

    /**
     * The standalone 503 page. It renders without the database or Vite, so it
     * is safe here even on a cold cache (see ViewServiceProvider).
     */
    protected function maintenance(): Response
    {
        return response()->view('errors.503', [], 503)
            ->header('Retry-After', '3600');
    }
}
