<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Notification extends Model
{
    protected $fillable = [
        'title',
        'body',
        'type',
        'image',
        'product_id',
        'description',
        'notifiable_id',
        'notifiable_type',
        'discount_id',
        'activation_token',
        'email_sent_at',
        'created_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'email_sent_at' => 'datetime',
        ];
    }

    /** @param Builder<Notification> $query */
    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query
            ->where('notifiable_id', (string) $user->getKey())
            ->where(function (Builder $query) use ($user): void {
                $query->where('notifiable_type', $user->getMorphClass())
                    ->orWhereNull('notifiable_type');
            });
    }

    /** @param Builder<Notification> $query */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function (Builder $query): void {
            $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
        });
    }

    /** @return HasMany<NotificationRead, $this> */
    public function reads(): HasMany
    {
        return $this->hasMany(NotificationRead::class);
    }
}
