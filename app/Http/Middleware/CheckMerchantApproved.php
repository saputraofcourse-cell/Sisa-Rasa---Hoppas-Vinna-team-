<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMerchantApproved
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->isMerchant()) {
            return redirect()->route('login');
        }

        $merchant = $user->merchant;

        if (!$merchant || !$merchant->isApproved()) {
            return redirect()->route('merchant.dashboard')->with('warning', 'Usaha Anda belum disetujui oleh Admin atau membutuhkan revisi data sebelum dapat mengelola penawaran makanan berlebih.');
        }

        return $next($request);
    }
}
