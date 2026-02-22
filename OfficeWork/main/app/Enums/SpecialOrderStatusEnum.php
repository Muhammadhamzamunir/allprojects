<?php

namespace App\Enums;
enum SpecialOrderStatusEnum:string
{
    case NOT_ORDERED = 'not ordered';

    case DRAFT = 'draft';
    case ORDERED = 'ordered';
    case RECEIVED = 'received';
    case FINISHED = 'finished';
}
