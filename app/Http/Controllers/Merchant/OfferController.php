<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SurplusOffer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OfferController extends Controller
{
    public function index()
    {
        $merchant = Auth::user()->merchant;
        if (!$merchant) {
            return redirect()->route('merchant.profile.edit');
        }

        $offers = SurplusOffer::where('merchant_id', $merchant->id)
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('merchant.offers.index', compact('offers', 'merchant'));
    }

    public function create()
    {
        $merchant = Auth::user()->merchant;
        if (!$merchant || !$merchant->isApproved()) {
            return redirect()->route('merchant.dashboard')
                ->with('warning', 'Usaha Anda belum disetujui Admin untuk dapat mempublikasikan penawaran makanan berlebih.');
        }

        $categories = Category::where('is_active', true)->get();
        return view('merchant.offers.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $merchant = Auth::user()->merchant;
        if (!$merchant || !$merchant->isApproved()) {
            abort(403, 'Usaha Anda belum disetujui.');
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'offer_type' => ['required', 'in:surprise_bag,specific_item'],
            'original_price' => ['required', 'numeric', 'min:1000'],
            'discounted_price' => ['required', 'numeric', 'min:500', 'lt:original_price'],
            'total_qty' => ['required', 'integer', 'min:1'],
            'pickup_date' => ['required', 'date'],
            'pickup_start_time' => ['required'],
            'pickup_end_time' => ['required'],
            'allergen_notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,draft,paused'],
        ]);

        [$pickupStart, $pickupEnd] = $this->parsePickupWindow($validated);

        if ($pickupEnd->lte($pickupStart)) {
            return back()->withInput()->withErrors([
                'pickup_end_time' => 'Jam selesai ambil harus lebih besar dari jam mulai ambil.',
            ]);
        }

        $imagePath = $this->handleImageUpload($request);

        SurplusOffer::create([
            'merchant_id' => $merchant->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'image_path' => $imagePath,
            'offer_type' => $validated['offer_type'],
            'original_price' => $validated['original_price'],
            'discounted_price' => $validated['discounted_price'],
            'total_qty' => $validated['total_qty'],
            'remaining_qty' => $validated['total_qty'],
            'pickup_start_at' => $pickupStart,
            'pickup_end_at' => $pickupEnd,
            'allergen_notes' => $validated['allergen_notes'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('merchant.offers.index')->with('success', 'Penawaran makanan berlebih berhasil diterbitkan!');
    }

    public function edit(SurplusOffer $offer)
    {
        $merchant = Auth::user()->merchant;
        if (!$merchant || $offer->merchant_id !== $merchant->id) {
            abort(403);
        }

        $categories = Category::where('is_active', true)->get();
        return view('merchant.offers.edit', compact('offer', 'categories'));
    }

    public function update(Request $request, SurplusOffer $offer)
    {
        $merchant = Auth::user()->merchant;
        if (!$merchant || $offer->merchant_id !== $merchant->id) {
            abort(403);
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'offer_type' => ['required', 'in:surprise_bag,specific_item'],
            'original_price' => ['required', 'numeric', 'min:1000'],
            'discounted_price' => ['required', 'numeric', 'min:500', 'lt:original_price'],
            'total_qty' => ['required', 'integer', 'min:' . max(1, $offer->total_qty - $offer->remaining_qty)],
            'remaining_qty' => ['required', 'integer', 'min:0', 'lte:total_qty'],
            'pickup_date' => ['required', 'date'],
            'pickup_start_time' => ['required'],
            'pickup_end_time' => ['required'],
            'allergen_notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,draft,paused,sold_out,expired'],
        ]);

        [$pickupStart, $pickupEnd] = $this->parsePickupWindow($validated);

        if ($pickupEnd->lte($pickupStart)) {
            return back()->withInput()->withErrors([
                'pickup_end_time' => 'Jam selesai ambil harus lebih besar dari jam mulai ambil.',
            ]);
        }

        $status = $validated['status'];
        if ($validated['remaining_qty'] <= 0 && $status === 'active') {
            $status = 'sold_out';
        }

        $imagePath = $this->handleImageUpload($request, $offer);

        $offer->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'image_path' => $imagePath,
            'offer_type' => $validated['offer_type'],
            'original_price' => $validated['original_price'],
            'discounted_price' => $validated['discounted_price'],
            'total_qty' => $validated['total_qty'],
            'remaining_qty' => $validated['remaining_qty'],
            'pickup_start_at' => $pickupStart,
            'pickup_end_at' => $pickupEnd,
            'allergen_notes' => $validated['allergen_notes'] ?? null,
            'status' => $status,
        ]);

        return redirect()->route('merchant.offers.index')->with('success', 'Penawaran berhasil diperbarui.');
    }

    public function toggleStatus(SurplusOffer $offer)
    {
        $merchant = Auth::user()->merchant;
        if (!$merchant || $offer->merchant_id !== $merchant->id) {
            abort(403);
        }

        if ($offer->status === 'active') {
            $offer->update(['status' => 'paused']);
            $msg = 'Penawaran berhasil dijeda (paused).';
        } elseif ($offer->status === 'paused') {
            $offer->update(['status' => $offer->remaining_qty > 0 ? 'active' : 'sold_out']);
            $msg = 'Penawaran diaktifkan kembali.';
        } else {
            $msg = 'Status tidak dapat diubah otomatis.';
        }

        return back()->with('info', $msg);
    }

    public function destroy(SurplusOffer $offer)
    {
        $merchant = Auth::user()->merchant;
        if (!$merchant || $offer->merchant_id !== $merchant->id) {
            abort(403);
        }

        // Soft delete preserves order, review, and dispute history
        $offer->delete();
        return redirect()->route('merchant.offers.index')->with('success', 'Penawaran berhasil dihapus dari katalog aktif.');
    }

    /**
     * Parse pickup window start and end timestamps from validated form input.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function parsePickupWindow(array $validated): array
    {
        return [
            Carbon::parse($validated['pickup_date'] . ' ' . $validated['pickup_start_time']),
            Carbon::parse($validated['pickup_date'] . ' ' . $validated['pickup_end_time']),
        ];
    }

    /**
     * Store or replace the food photo on the public disk and clean up superseded local files.
     */
    private function handleImageUpload(Request $request, ?SurplusOffer $offer = null): ?string
    {
        $currentPath = $offer?->image_path;

        if ($request->hasFile('image')) {
            $this->deleteLocalImage($currentPath);
            return $request->file('image')->store('offers', 'public');
        }

        if ($request->boolean('remove_image') && $currentPath) {
            $this->deleteLocalImage($currentPath);
            return null;
        }

        return $currentPath;
    }

    private function deleteLocalImage(?string $path): void
    {
        if ($path && !Str::startsWith($path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
