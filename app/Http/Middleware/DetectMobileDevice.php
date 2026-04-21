<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DetectMobileDevice
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if there's a forced device mode for testing/debugging
        $forceMode = session('forceDeviceMode', null);

        $userAgent = $request->header('User-Agent');
        $isRealMobile = $this->isMobileDevice($userAgent);

        if ($forceMode === 'desktop') {
            $isMobile = false;
        } elseif ($forceMode === 'mobile') {
            // Keep mobile mode only when the request actually comes from a mobile user agent,
            // otherwise prefer the desktop view on desktop browsers.
            $isMobile = $isRealMobile;
        } else {
            // Auto-detect if device is mobile based on User-Agent
            $isMobile = $isRealMobile;
        }

        $request->attributes->set('isMobile', $isMobile);

        // Keep a session copy for debug mode and toggle display
        session(['isMobile' => $isMobile]);

        return $next($request);
    }

    /**
     * Check if the user agent is a mobile device
     */
    private function isMobileDevice($userAgent)
    {
        $mobileKeywords = [
            'Mobile', 'Android', 'iPhone', 'iPad', 'iPod', 'BlackBerry',
            'Windows Phone', 'Opera Mini', 'IEMobile', 'Kindle', 'Silk',
            'webOS', 'Phone', 'Tablet', 'Symbian'
        ];

        foreach ($mobileKeywords as $keyword) {
            if (stripos($userAgent, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }
}
