<?php

namespace App\Enums;

enum DataQuality: string
{
    case Measured = 'measured';
    case Estimated = 'estimated';
    case SpendBased = 'spend_based';
}

