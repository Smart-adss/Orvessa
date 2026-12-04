<x-mail::message>
# Thank you for your ORVESSA order

Order **{{ $order->number }}** has been received.

**Payment:** Cash on Delivery  
**Total:** {{ number_format($order->total, 0) }} EGP  
**Status:** {{ ucfirst($order->status) }}

@foreach ($order->items as $item)
- {{ $item->product_name }} ({{ $item->variant_label }}) × {{ $item->quantity }} — {{ number_format($item->line_total, 0) }} EGP
@endforeach

Ship to:  
{{ $order->customer_name }}  
{{ $order->address_line }}, {{ $order->city }}, {{ $order->governorate }}  
{{ $order->customer_phone }}

We will confirm your order shortly.

With care,  
ORVESSA
</x-mail::message>
