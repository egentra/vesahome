<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Frontend\Wishlist\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class WishlistController extends Controller
{
    public function wishlistDeviceId(): string
    {
        if (!session()->has('device_id')) {
            session()->put('device_id', (string) Str::uuid());
        }

        return (string) session()->get('device_id');
    }

    protected function resolveWishlistKey(Request $request): string
    {
        $wishlistKey = (string) ($request->cookie('wishlist_key') ?? '');

        if ($wishlistKey === '') {
            $wishlistKey = (string) Str::uuid();
            cookie()->queue(cookie('wishlist_key', $wishlistKey, 60 * 24 * 30));
        }

        return $wishlistKey;
    }

    protected function baseQuery(Request $request)
    {
        $userId = Auth::id();
        $wishlistKey = $this->resolveWishlistKey($request);

        return Wishlist::query()
            ->with(['product', 'productDetail', 'productSize'])
            ->where('status', 'active')
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn($q) => $q->where('wishlist_key', $wishlistKey));
    }

    public function index(Request $request)
    {
        $items = $this->baseQuery($request)->latest('id')->get();

        return response()->json([
            'count' => $items->count(),
            'items' => $items,
        ]);
    }

    public function page(Request $request)
    {
        $items = $this->baseQuery($request)->latest('id')->get();

        return view('wishlist', [
            'wishlistItems' => $items,
        ]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'product_detail_id' => 'nullable|integer|exists:product_details,id',
            'product_size_id' => 'nullable|integer|exists:product_sizes,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $userId = Auth::id();
        $deviceId = $this->wishlistDeviceId();
        $wishlistKey = $this->resolveWishlistKey($request);

        if (!$request->cookie('device_id')) {
            cookie()->queue(cookie('device_id', $deviceId, 60 * 24 * 30));
        }

        $existing = Wishlist::query()
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn($q) => $q->where('wishlist_key', $wishlistKey))
            ->where('product_id', $validated['product_id'])
            ->where('product_detail_id', $validated['product_detail_id'] ?? null)
            ->where('product_size_id', $validated['product_size_id'] ?? null)
            ->first();

        if ($existing) {
            if ($existing->status === 'active') {
                return back()->with('success', 'Urun zaten favorilerde.');
            }

            $existing->update([
                'status' => 'active',
                'removed_at' => null,
            ]);

            return back()->with('success', 'Urun tekrar favorilere eklendi.');
        }

        Wishlist::create([
            'user_id' => $userId,
            'device_id' => $deviceId,
            'wishlist_key' => $wishlistKey,
            'status' => 'active',
            'notify_on_price_drop' => true,
            'product_id' => $validated['product_id'],
            'product_detail_id' => $validated['product_detail_id'] ?? null,
            'product_size_id' => $validated['product_size_id'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'removed_at' => null,
        ]);

        return back()->with('success', 'Urun favorilere eklendi.');
    }

    public function remove(Request $request, $locale, $id)
    {
        try {
            Log::info('Wishlist remove requested', [
                'locale' => $locale,
                'id_raw' => $id,
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'user_id' => Auth::id(),
                'wishlist_key_cookie' => $request->cookie('wishlist_key'),
            ]);

            if (!is_numeric($id)) {
                Log::warning('Wishlist remove rejected: non-numeric id', [
                    'id_raw' => $id,
                ]);

                return back()->with('error', 'Gecersiz favori kaydi.');
            }

            $userId = Auth::id();
            $wishlistKey = $this->resolveWishlistKey($request);

            $item = Wishlist::query()
                ->where('id', (int) $id)
                ->when($userId, fn($q) => $q->where('user_id', $userId))
                ->when(!$userId, fn($q) => $q->where('wishlist_key', $wishlistKey))
                ->first();

            if (!$item) {
                Log::warning('Wishlist remove target not found for owner scope', [
                    'id' => (int) $id,
                    'user_id' => $userId,
                    'wishlist_key' => $wishlistKey,
                    'exists_by_id' => Wishlist::query()->where('id', (int) $id)->exists(),
                ]);

                return back()->with('error', 'Favori kaydi bulunamadi.');
            }

            if ($item->status !== 'removed' || is_null($item->removed_at)) {
                $updated = $item->update([
                    'status' => 'removed',
                    'removed_at' => Carbon::now(),
                ]);

                $item->refresh();

                Log::info('Wishlist remove updated', [
                    'id' => $item->id,
                    'updated' => $updated,
                    'status' => $item->status,
                    'removed_at' => optional($item->removed_at)->toDateTimeString(),
                ]);
            } else {
                Log::info('Wishlist remove skipped: already removed', [
                    'id' => $item->id,
                    'status' => $item->status,
                    'removed_at' => optional($item->removed_at)->toDateTimeString(),
                ]);
            }

            return back()->with('success', 'Urun favorilerden kaldirildi.');
        } catch (\Throwable $e) {
            Log::error('Wishlist remove failed', [
                'id_raw' => $id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Favori kaldirma isleminde bir sorun olustu.');
        }
    }
}

