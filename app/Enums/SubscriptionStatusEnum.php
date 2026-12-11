<?php

namespace App\Enums;

enum SubscriptionStatusEnum: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Cancelled = 'cancelled';
    case Expired = 'expired';
    case PastDue = 'past_due';
}
