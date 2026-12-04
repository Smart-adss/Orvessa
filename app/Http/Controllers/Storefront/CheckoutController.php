<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ShippingZone;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private CheckoutService $checkout,
    ) {}

    public function show(): View|RedirectResponse
    {
        if ($this->cart->items()->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $zones = ShippingZone::query()->where('is_active', true)->orderBy('sort_order')->get();
        $totals = $this->checkout->totals();
        $user = auth()->user();
        $defaultAddress = $user?->addresses()->where('is_default', true)->first()
            ?? $user?->addresses()->latest()->first();

        return view('storefront.checkout', [
            'items' => $this->cart->items(),
            'zones' => $zones,
            'totals' => $totals,
            'user' => $user,
            'defaultAddress' => $defaultAddress,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'governorate' => ['required', 'string', 'exists:shipping_zones,code'],
            'city' => ['required', 'string', 'max:120'],
            'address_line' => ['required', 'string', 'max:255'],
            'building' => ['nullable', 'string', 'max:80'],
            'apartment' => ['nullable', 'string', 'max:80'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
            'promo_code' => ['nullable', 'string', 'max:40'],
        ]);

        $order = $this->checkout->place($data, auth()->id());

        return redirect()->route('checkout.confirmation', $order->number);
    }

    public function confirmation(string $number): View
    {
        $order = Order::query()->with('items')->where('number', $number)->firstOrFail();

        if (auth()->check() && $order->user_id && $order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('storefront.confirmation', compact('order'));
    }
}
