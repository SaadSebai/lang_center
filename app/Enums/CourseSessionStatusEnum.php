<?php

namespace App\Enums;

enum CourseSessionStatusEnum: string
{
    case Scheduled = 'scheduled';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
