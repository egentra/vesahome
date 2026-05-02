<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Support\Facades\DB;

class CouponService
{
    /**
     * Kuponu uygula
     */
    public function apply(string $code, $user, float $cartTotal): array
    {
        // Kuponu bul
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return $this->error(__('auth.coupon_not_found'));
        }

        // Genel geçerlilik
        if (!$coupon->isValid()) {
            return $this->error(__('auth.coupon_not_valid'));
        }

        // Kullanıcı kontrolü
        if (!$coupon->isValidForUser($user?->id)) {
            return $this->error(__('auth.coupon_not_allowed'));
        }

        // Minimum sepet kontrolü
        if ($coupon->min_cart_amount && $cartTotal < $coupon->min_cart_amount) {
            return $this->error(__('auth.coupon_min_cart_amount'));
        }

        // İndirim hesapla
        $discount = $coupon->calculateDiscount($cartTotal);

        if ($discount <= 0) {
            return $this->error(__('auth.coupon_not_applicable'));
        }

        return [
            'success' => true,
            'message' => __('auth.coupon_applied'),
            'data' => [
                'coupon_id' => $coupon->id,
                'code' => $coupon->code,
                'discount' => $discount,
                'new_total' => max(0, $cartTotal - $discount),
            ]
        ];
    }

    /**
     * Sipariş tamamlanınca kuponu kaydet
     */
    public function commit(int $couponId, int $userId, float $discount, ?string $orderId = null): void
    {
        DB::transaction(function () use ($couponId, $userId, $discount, $orderId) {

            $coupon = Coupon::lockForUpdate()->find($couponId);

            if (!$coupon) {
                throw new \Exception(__('auth.coupon_not_found'));
            }

            // Tekrar kontrol (çok kritik)
            if (!$coupon->isValid() || !$coupon->isValidForUser($userId)) {
                throw new \Exception(__('auth.coupon_not_valid'));
            }

            // Kullanım kaydı
            CouponUsage::create([
                'coupon_id' => $coupon->id,
                'user_id' => $userId,
                'order_id' => $orderId,
                'discount_amount' => $discount,
                'used_at' => now(),
            ]);

            // Sayaçları güncelle
            $coupon->increment('used_count');
            $coupon->increment('total_discount_amount', $discount);
        });
    }

    /**
     * Hata response helper
     */
    private function error(string $message): array
    {
        return [
            'success' => false,
            'message' => $message,
        ];
    }
}
