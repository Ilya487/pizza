<?php

namespace App\Enum;

enum OrderStatus: string
{
    case IN_WORK = 'in work';
    case DELIVERY = 'delivery';
    case RECEIVED = 'received';
}
