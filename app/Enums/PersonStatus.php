<?php

namespace App\Enums;

enum PersonStatus: string
{
    case Approved = 'approved';
    case NotApproved = 'not-approved';
}
