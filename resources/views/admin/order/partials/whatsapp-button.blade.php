@php
    $billingAddress = $order->addresses->firstWhere('address_type', 'billing');
    $shippingAddress = $order->addresses->firstWhere('address_type', 'shipping');
    $customerName = $billingAddress?->name ?? $shippingAddress?->name ?? $order->user?->name ?? 'Customer';
    $customerPhone = $billingAddress?->phone ?? $shippingAddress?->phone ?? $order->user?->phone;
    $formattedPhone = preg_replace('/\D+/', '', (string) $customerPhone);

    if (strlen($formattedPhone) === 10) {
        $formattedPhone = '91' . $formattedPhone;
    }

    $itemsSummary = $order->items->map(function ($item) {
        $productName = $item->product_name ?: $item->product?->name ?: 'Product';

        return $productName
            . ($item->variant_label ? ' (' . $item->variant_label . ')' : '')
            . ' x ' . $item->quantity;
    })->implode(', ');

    $message = "Namaste {$customerName}, Ashrittoys se aapke Order #{$order->id} ({$itemsSummary}, Total: ₹"
        . number_format((float) $order->grand_total, 2)
        . ') ke confirmation ke liye message kiya hai.';
@endphp

@if($formattedPhone !== '')
    <a class="btn btn-success btn-sm" href="https://wa.me/{{ $formattedPhone }}?text={{ rawurlencode($message) }}" target="_blank" rel="noopener noreferrer">
        <i data-feather="message-circle" class="icon-sm mr-1"></i> WhatsApp
    </a>
@else
    <button class="btn btn-success btn-sm" type="button" disabled>
        <i data-feather="message-circle" class="icon-sm mr-1"></i> WhatsApp
    </button>
@endif
