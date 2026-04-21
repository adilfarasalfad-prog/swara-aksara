<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DeviceModeController extends Controller
{
    /**
     * Toggle between mobile and desktop view manually
     * Useful for testing/demonstration
     */
    public function toggle(Request $request)
    {
        $currentMode = session('forceDeviceMode');

        // Toggle: desktop -> mobile -> auto
        if ($currentMode === 'mobile') {
            session(['forceDeviceMode' => 'auto']);
        } elseif ($currentMode === 'desktop') {
            session(['forceDeviceMode' => 'mobile']);
        } else {
            session(['forceDeviceMode' => 'desktop']);
        }

        return back();
    }

    /**
     * Set specific device mode
     */
    public function setMode(Request $request, $mode)
    {
        if (in_array($mode, ['desktop', 'mobile', 'auto'])) {
            session(['forceDeviceMode' => $mode]);
        }

        return back();
    }

    /**
     * Get current device mode
     */
    public function getMode()
    {
        $mode = session('forceDeviceMode', 'auto');
        return response()->json(['mode' => $mode]);
    }
}
