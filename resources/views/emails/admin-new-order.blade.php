<div style="font-family: Arial, sans-serif; padding: 20px; background: #f8fafc; text-align: left;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
        <h2 style="margin: 0 0 4px 0; color: #800000; font-size: 20px; font-weight: 800; text-transform: uppercase;">New Catering Booking!</h2>
        <p style="margin: 0 0 20px 0; font-size: 13px; color: #64748b;">An order has just been submitted on your online platform and is awaiting administrative verification.</p>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px;">
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-weight: 600; width: 140px;">Tracking ID:</td>
                <td style="padding: 8px 0; color: #1e293b; font-weight: 800;">#{{ $order->tracking_number }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-weight: 600;">Customer Name:</td>
                <td style="padding: 8px 0; color: #1e293b; font-weight: 700;">{{ $order->customerDisplayName() }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-weight: 600;">Contact Number:</td>
                <td style="padding: 8px 0; color: #1e293b; font-weight: 700;">{{ $order->customerDisplayPhone() }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-weight: 600;">Fulfillment Type:</td>
                <td style="padding: 8px 0; color: #1e293b; font-weight: 700; text-transform: uppercase;">{{ $order->delivery_type }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-weight: 600;">Target Event Date:</td>
                <td style="padding: 8px 0; color: #800000; font-weight: 800;">{{ $order->pickup_date }} at {{ $order->pickup_time }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-weight: 600;">Shipping Address:</td>
                <td style="padding: 8px 0; color: #1e293b; font-weight: 600;">{{ $order->address }}@if($order->landmark) (Landmark: {{ $order->landmark }})@endif</td>
            </tr>
            @if($order->items->isNotEmpty())
                <tr style="border-top: 1px solid #f1f5f9;">
                    <td style="padding: 12px 0 8px 0; color: #64748b; font-weight: 600; vertical-align: top;">Ordered Items:</td>
                    <td style="padding: 12px 0 8px 0; color: #1e293b;">
                        @foreach($order->items as $item)
                            <div style="margin-bottom: 4px;">
                                {{ $item->item_name }} &times; {{ $item->quantity }}
                                &mdash; {{ \App\Support\Money::format($item->subtotal) }}
                            </div>
                        @endforeach
                    </td>
                </tr>
            @endif
            <tr style="border-top: 1px solid #f1f5f9;">
                <td style="padding: 12px 0 8px 0; color: #64748b; font-weight: 600;">Net Food Price:</td>
                <td style="padding: 12px 0 8px 0; color: #1e293b; font-weight: 700;">{{ \App\Support\Money::format($order->foodSubtotal()) }}</td>
            </tr>
            <tr>
                <td style="padding: 4px 0 12px 0; color: #64748b; font-weight: 600;">Courier Delivery Fee:</td>
                <td style="padding: 4px 0 12px 0; color: #16a34a; font-weight: 700;">{{ \App\Support\Money::format($order->delivery_fee ?? 0) }}</td>
            </tr>
            <tr style="border-top: 2px solid #800000;">
                <td style="padding: 12px 0 0 0; color: #1e293b; font-weight: 800; font-size: 15px;">GCash Paid Total:</td>
                <td style="padding: 12px 0 0 0; color: #800000; font-weight: 800; font-size: 16px;">{{ \App\Support\Money::format($order->total_amount) }}</td>
            </tr>
        </table>

        <div style="text-align: center; margin-top: 24px; border-top: 1px solid #e2e8f0; padding-top: 20px;">
            <a href="{{ url('/admin?tab=orders') }}" style="background: #800000; color: #ffffff; text-decoration: none; padding: 12px 24px; font-weight: 700; font-size: 13.5px; border-radius: 6px; display: inline-block;">Log In To Verify Order</a>
        </div>
    </div>
</div>
