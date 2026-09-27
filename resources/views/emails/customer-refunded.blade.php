<div style="font-family: 'Georgia', serif; max-width: 550px; margin: 0 auto; padding: 30px 20px; color: #2d3748; line-height: 1.6; background: #ffffff; border-top: 4px solid #10b981;">
    <h2 style="color: #2d3748; font-size: 1.4rem; font-weight: normal; margin-bottom: 24px;">Hello {{ $order->recipient_name }},</h2>
    
    <p>We are writing to let you know that your cancelled reservation (Tracking ID: <strong>{{ $order->tracking_number }}</strong>) has been successfully processed for a refund.</p>
    
    <p>The total transaction amount has been sent back via GCash. Your official refund reference track number is <strong>{{ $order->refund_reference_number }}</strong>. You can view the confirmation receipt file slip at any time through your account tracker portal.</p>
    
    <p>Thank you for your patience and understanding throughout this transaction process. We hope to serve you again in the future.</p>
    
    <p style="margin-top: 32px;">Warm regards,<br>
    <strong style="color: #800000;">The Ila Anju Foods Team</strong></p>
</div>
