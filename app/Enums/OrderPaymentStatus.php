<?php

namespace App\Enums;

enum OrderPaymentStatus: string
{
    case Pending = 'pending';
    case Verified = 'verified';
    case Rejected = 'rejected';
    case Paid = 'paid';
    case RefundPending = 'refund_pending';
    case Refunded = 'refunded';
    case FraudDenied = 'fraud_denied';
}
