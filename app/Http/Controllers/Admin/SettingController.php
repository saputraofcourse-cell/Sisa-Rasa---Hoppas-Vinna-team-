<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        $defaultRadius = Cache::get('setting_default_radius', 15);
        $appName = config('app.name', 'SisaRasa');
        $pickupGraceMinutes = Cache::get('setting_pickup_grace_minutes', 30);
        $platformFee = Cache::get('setting_platform_fee', 0);

        return view('admin.settings.index', compact(
            'defaultRadius',
            'appName',
            'pickupGraceMinutes',
            'platformFee'
        ));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'default_radius' => ['required', 'numeric', 'min:1', 'max:100'],
            'pickup_grace_minutes' => ['required', 'integer', 'min:0', 'max:180'],
            'platform_fee' => ['required', 'numeric', 'min:0'],
        ]);

        Cache::forever('setting_default_radius', $validated['default_radius']);
        Cache::forever('setting_pickup_grace_minutes', $validated['pickup_grace_minutes']);
        Cache::forever('setting_platform_fee', $validated['platform_fee']);

        return back()->with('success', 'Konfigurasi platform berhasil diperbarui.');
    }
}
