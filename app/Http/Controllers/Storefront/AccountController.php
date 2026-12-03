<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('storefront.account', [
            'user' => $request->user(),
            'orders' => $orders,
        ]);
    }

    public function order(Request $request, string $number): View
    {
        $order = Order::query()
            ->with('items')
            ->where('number', $number)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return view('storefront.order-show', compact('order'));
    }
}
