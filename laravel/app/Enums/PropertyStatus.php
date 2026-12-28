<?php

namespace App\Enums;

/** Backed enum: validation uses Rule::enum(); DB stores the string value. */
enum PropertyStatus: string
{
    case Available = 'available';
    case Reserved = 'reserved';
    case Sold = 'sold';
}
