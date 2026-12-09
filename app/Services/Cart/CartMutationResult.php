<?php

declare(strict_types=1);

namespace App\Services\Cart;

enum CartMutationResult: string
{
    case UPDATED = 'updated';
    case NOT_FOUND = 'not_found';
    case MINIMUM_QUANTITY = 'minimum_quantity';
}
