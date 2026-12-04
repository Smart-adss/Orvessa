<?php

namespace App\Services;

use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    public const SESSION_KEY = 'orvessa.cart';

    public function items(): Collection
    {
        $raw = collect(Session::get(self::SESSION_KEY, []));

        if ($raw->isEmpty()) {
            return collect();
        }

        $variants = ProductVariant::query()
            ->with(['product.images'])
            ->whereIn('id', $raw->pluck('variant_id'))
            ->get()
            ->keyBy('id');

        return $raw->map(function (array $row) use ($variants) {
            $variant = $variants->get($row['variant_id']);

            if (! $variant || ! $variant->product) {
                return null;
            }

            $qty = (int) $row['quantity'];
            $unit = $variant->price();

            return [
                'variant_id' => $variant->id,
                'product' => $variant->product,
                'variant' => $variant,
                'quantity' => $qty,
                'unit_price' => $unit,
                'line_total' => $unit * $qty,
            ];
        })->filter()->values();
    }

    public function count(): int
    {
        return (int) collect(Session::get(self::SESSION_KEY, []))->sum('quantity');
    }

    public function subtotal(): float
    {
        return (float) $this->items()->sum('line_total');
    }

    public function add(int $variantId, int $quantity = 1): void
    {
        $variant = ProductVariant::query()->findOrFail($variantId);

        if (! $variant->inStock()) {
            abort(422, __('This size is currently unavailable.'));
        }

        $cart = collect(Session::get(self::SESSION_KEY, []));
        $existing = $cart->firstWhere('variant_id', $variantId);
        $newQty = ($existing['quantity'] ?? 0) + $quantity;

        if ($newQty > $variant->stock) {
            $newQty = $variant->stock;
        }

        $cart = $cart->reject(fn ($row) => $row['variant_id'] === $variantId)->values();
        $cart->push(['variant_id' => $variantId, 'quantity' => $newQty]);

        Session::put(self::SESSION_KEY, $cart->all());
    }

    public function update(int $variantId, int $quantity): void
    {
        $cart = collect(Session::get(self::SESSION_KEY, []));

        if ($quantity <= 0) {
            $this->remove($variantId);

            return;
        }

        $variant = ProductVariant::query()->findOrFail($variantId);
        $quantity = min($quantity, $variant->stock);

        $cart = $cart->map(function ($row) use ($variantId, $quantity) {
            if ($row['variant_id'] === $variantId) {
                $row['quantity'] = $quantity;
            }

            return $row;
        })->values();

        Session::put(self::SESSION_KEY, $cart->all());
    }

    public function remove(int $variantId): void
    {
        $cart = collect(Session::get(self::SESSION_KEY, []))
            ->reject(fn ($row) => $row['variant_id'] === $variantId)
            ->values();

        Session::put(self::SESSION_KEY, $cart->all());
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function setPromo(?string $code): void
    {
        if ($code) {
            Session::put('orvessa.promo', strtoupper(trim($code)));
        } else {
            Session::forget('orvessa.promo');
        }
    }

    public function promoCode(): ?string
    {
        return Session::get('orvessa.promo');
    }
}
