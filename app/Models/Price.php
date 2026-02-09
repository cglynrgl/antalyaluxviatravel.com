<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $fillable = [
        'title',
        'price_eur',
        'price_gbp',
    ];

    protected $casts = [
        'price_eur' => 'decimal:2',
        'price_gbp' => 'decimal:2',
    ];
}
