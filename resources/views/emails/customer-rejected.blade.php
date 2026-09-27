<div style="font-family: 'Georgia', serif; max-width: 550px; margin: 0 auto; padding: 30px 20px; color: #2d3748; line-height: 1.6; background: #ffffff; border-top: 4px solid #800000;">
    <h2 style="color: #800000; font-size: 1.4rem; font-weight: normal; margin-bottom: 24px;">Hello {{ $order->recipient_name }},</h2>
    
    <p>Thank you for reaching out to Ila Anju Foods. We are writing to inform you regarding your catering order reservation (Tracking ID: <strong>{{ $order->tracking_number }}</strong>).</p>
    
    <p>Unfortunately, we are unable to accept this order because our administration team could not verify the GCash receipt screenshot uploaded during your checkout transaction. Because the payment verification failed, this request has been automatically cancelled.</p>
    
    <p>We kindly ask that you place a new order and upload a valid, official GCash confirmation receipt so we can successfully verify and lock in your cooking slot.</p>
    
    <p>We truly appreciate your interest in our food trays and hope to have the honor of preparing your catering dishes soon.</p>
    
    <p style="margin-top: 32px;">Warm regards,<br>
    <strong style="color: #800000;">The Ila Anju Foods Team</strong></p>
</div>
