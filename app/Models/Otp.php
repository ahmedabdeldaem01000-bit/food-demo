<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Otp extends Model
{
    protected $fillable = [
        'phone',
        'code',
        'expires_at',
        'email',
        'name',
        'password',
        'purpose',
        'attempts',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }
}
