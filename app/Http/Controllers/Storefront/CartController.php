<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(): View
    {
        $items = $this->cart->items();
        $subtotal = $this->cart->subtotal();
        $promo = $this->cart->promoCode();
        $discount = 0.0;

        if ($promo) {
            $code = PromoCode::query()->where('code', $promo)->first();
            $discount = $code?->discountFor($subtotal) ?? 0;
        }

        return view('storefront.cart', [
            'items' => $items,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'promo' => $promo,
            'total' => max(0, $subtotal - $discount),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $this->cart->add((int) $data['variant_id'], (int) ($data['quantity'] ?? 1));

        return redirect()->route('cart.index')->with('success', __('Added to bag.'));
    }

    public function update(Request $request, int $variant): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        $this->cart->update($variant, (int) $data['quantity']);

        return back()->with('success', __('Bag updated.'));
    }

    public function destroy(int $variant): RedirectResponse
    {
        $this->cart->remove($variant);

        return back()->with('success', __('Item removed.'));
    }

    public function applyPromo(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
        ]);

        $code = PromoCode::query()->where('code', strtoupper($data['code']))->first();

        if (! $code || ! $code->isValidFor($this->cart->subtotal())) {
            return back()->withErrors(['code' => __('This promo code is not valid.')]);
        }

        $this->cart->setPromo($code->code);

        return back()->with('success', __('Promo applied.'));
    }
}
