<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use Illuminate\Http\Request;

class DisputeController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = Dispute::with(['user', 'order.surplusOffer.merchant'])->latest();

        if ($status !== 'all' && in_array($status, ['open', 'in_review', 'resolved_refund', 'resolved_rejected'])) {
            $query->where('resolution_status', $status);
        }

        $disputes = $query->paginate(12);

        $counts = [
            'all' => Dispute::count(),
            'open' => Dispute::where('resolution_status', 'open')->count(),
            'in_review' => Dispute::where('resolution_status', 'in_review')->count(),
            'resolved_refund' => Dispute::where('resolution_status', 'resolved_refund')->count(),
            'resolved_rejected' => Dispute::where('resolution_status', 'resolved_rejected')->count(),
        ];

        return view('admin.disputes.index', compact('disputes', 'status', 'counts'));
    }

    public function show(Dispute $dispute)
    {
        $dispute->load(['user', 'order.surplusOffer.merchant', 'order.user']);
        return view('admin.disputes.show', compact('dispute'));
    }

    public function resolve(Request $request, Dispute $dispute)
    {
        $validated = $request->validate([
            'resolution_status' => ['required', 'in:in_review,resolved_refund,resolved_rejected'],
            'admin_notes' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $dispute->update([
            'resolution_status' => $validated['resolution_status'],
            'admin_notes' => $validated['admin_notes'],
        ]);

        // If refunded or rejected, update order status appropriately
        if ($validated['resolution_status'] === 'resolved_refund') {
            $dispute->order->update(['status' => 'cancelled']);
        } elseif ($validated['resolution_status'] === 'resolved_rejected') {
            $restoredStatus = $dispute->previous_order_status;
            if (!$restoredStatus || $restoredStatus === 'disputed') {
                $restoredStatus = $dispute->order->picked_up_at ? 'picked_up' : 'paid_ready_for_pickup';
            }
            $dispute->order->update(['status' => $restoredStatus]);
        }

        $statusText = match ($validated['resolution_status']) {
            'in_review' => 'dalam peninjauan (In Review)',
            'resolved_refund' => 'disetujui dengan pengembalian dana (Refund)',
            'resolved_rejected' => 'ditolak (Rejected)',
        };

        return redirect()->route('admin.disputes.index')->with(
            'success',
            "Sengketa pesanan #{$dispute->order->order_code} berhasil diperbarui menjadi {$statusText}."
        );
    }
}
