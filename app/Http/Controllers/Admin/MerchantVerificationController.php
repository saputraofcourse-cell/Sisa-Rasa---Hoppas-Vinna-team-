<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;

class MerchantVerificationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all'); // pending, approved, needs_revision, rejected, all

        $query = Merchant::with('user')->withCount('surplusOffers')->latest();

        if ($status !== 'all' && in_array($status, ['pending', 'approved', 'needs_revision', 'rejected'])) {
            $query->where('verification_status', $status);
        }

        $merchants = $query->paginate(12);

        $counts = [
            'all' => Merchant::count(),
            'pending' => Merchant::where('verification_status', 'pending')->count(),
            'approved' => Merchant::where('verification_status', 'approved')->count(),
            'needs_revision' => Merchant::where('verification_status', 'needs_revision')->count(),
            'rejected' => Merchant::where('verification_status', 'rejected')->count(),
        ];

        return view('admin.merchants.index', compact('merchants', 'status', 'counts'));
    }

    public function show(Merchant $merchant)
    {
        $merchant->load(['user', 'surplusOffers', 'reviews.user']);
        return view('admin.merchants.show', compact('merchant'));
    }

    public function updateStatus(Request $request, Merchant $merchant)
    {
        $validated = $request->validate([
            'verification_status' => ['required', 'in:approved,needs_revision,rejected'],
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        if (in_array($validated['verification_status'], ['needs_revision', 'rejected']) && empty($validated['rejection_reason'])) {
            return back()->withInput()->withErrors([
                'rejection_reason' => 'Wajib memberikan catatan alasan untuk status revisi atau penolakan.',
            ]);
        }

        $merchant->update([
            'verification_status' => $validated['verification_status'],
            'rejection_reason' => $validated['verification_status'] === 'approved' ? null : $validated['rejection_reason'],
        ]);

        $statusText = match ($validated['verification_status']) {
            'approved' => 'disetujui (Approved)',
            'needs_revision' => 'diminta revisi (Needs Revision)',
            'rejected' => 'ditolak (Rejected)',
        };

        return redirect()->route('admin.merchants.index')->with(
            'success',
            'Status usaha ' . $merchant->store_name . ' berhasil diubah menjadi ' . $statusText . '.'
        );
    }
}
