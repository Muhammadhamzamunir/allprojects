<?php

namespace App\Enums;
enum RequestStatusEnum:string
{
    case UNSCHEDULED = 'unscheduled';
    case SCHEDULED = 'scheduled';
    case OVERDUE = 'overdue';
    case ARCHIVED = 'archived';
    case CONVERTED = 'converted';
}
