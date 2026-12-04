<?php

namespace App\Services;

use App\Mail\OrderPlacedMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PromoCode;
use App\Models\ShippingZone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(private CartService $cart) {}

    public function totals(?string $governorateCode = null, ?string $promoCode = null): array
    {
        $subtotal = $this->cart->subtotal();
        $shipping = 0.0;

        if ($governorateCode) {
            $zone = ShippingZone::query()->where('code', $governorateCode)->where('is_active', true)->first();
            $shipping = $zone ? (float) $zone->fee : 0.0;
        }

        $discount = 0.0;
        $promo = null;
        $code = $promoCode ?: $this->cart->promoCode();

        if ($code) {
            $promo = PromoCode::query()->where('code', strtoupper($code))->first();
            if ($promo) {
                $discount = $promo->discountFor($subtotal);
            }
        }

        $total = max(0, $subtotal - $discount + $shipping);

        return compact('subtotal', 'discount', 'shipping', 'total', 'promo');
    }

    public function place(array $data, ?int $userId = null): Order
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            abort(422, __('Your bag is empty.'));
        }

        $totals = $this->totals($data['governorate'], $data['promo_code'] ?? $this->cart->promoCode());

        return DB::transaction(function () use ($data, $userId, $items, $totals) {
            foreach ($items as $item) {
                $variant = $item['variant']->fresh();
                if ($variant->stock < $item['quantity']) {
                    abort(422, __('Insufficient stock for :item', ['item' => $item['product']->localizedName()]));
                }
            }

            $order = Order::query()->create([
                'number' => 'ORV-'.strtoupper(Str::random(8)),
                'user_id' => $userId,
                'status' => 'pending',
                'payment_method' => 'cod',
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'governorate' => $data['governorate'],
                'city' => $data['city'],
                'address_line' => $data['address_line'],
                'building' => $data['building'] ?? null,
                'apartment' => $data['apartment'] ?? null,
                'postal_code' => $data['postal_code'] ?? null,
                'notes' => $data['notes'] ?? null,
                'promo_code' => $totals['promo']?->code,
                'subtotal' => $totals['subtotal'],
                'discount' => $totals['discount'],
                'shipping_fee' => $totals['shipping'],
                'total' => $totals['total'],
                'currency' => 'EGP',
                'locale' => app()->getLocale(),
            ]);

            foreach ($items as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_variant_id' => $item['variant']->id,
                    'product_name' => $item['product']->localizedName('en'),
                    'variant_label' => $item['variant']->label('en'),
                    'sku' => $item['variant']->sku,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);

                $item['variant']->decrement('stock', $item['quantity']);
            }

            if ($totals['promo']) {
                $totals['promo']->increment('used_count');
            }

            $this->cart->clear();
            $this->cart->setPromo(null);

            $order->load('items');

            Mail::to($order->customer_email)->send(new OrderPlacedMail($order));

            return $order;
        });
    }
}
