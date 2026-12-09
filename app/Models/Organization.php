<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Organization extends Model
{
    public const UNLIMITED_QUOTA = 2_147_483_647;

    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'domain',
        'plan',
        'trial_ends_at',
        'subscription_ends_at',
        'status',
        'max_users',
        'max_terminals',
        'current_users',
        'current_terminals',
        'is_super_admin',
        'logo_path',
        'primary_color',
        'settings',
        'approved_at',
        'approved_by',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'trial_ends_at' => 'date',
            'subscription_ends_at' => 'date',
            'is_super_admin' => 'boolean',
            'settings' => 'array',
            'approved_at' => 'datetime',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function database(): HasOne
    {
        return $this->hasOne(OrganizationDatabase::class);
    }

    public function isTrial(): bool
    {
        return $this->plan === 'trial' && $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function isSubscriptionActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->plan === 'trial') {
            return $this->isTrial();
        }

        return ! $this->subscription_ends_at || $this->subscription_ends_at->isFuture();
    }

    public function subscriptionExpiredAt(): ?\Carbon\Carbon
    {
        if ($this->plan === 'trial') {
            return $this->trial_ends_at;
        }

        return $this->subscription_ends_at;
    }

    public function isInGracePeriod(): bool
    {
        $graceDays = (int) config('subscription.grace_days', 0);
        $expiredAt = $this->subscriptionExpiredAt();

        if ($graceDays <= 0 || ! $expiredAt) {
            return false;
        }

        return now()->startOfDay()->lessThanOrEqualTo($expiredAt->copy()->addDays($graceDays)->endOfDay());
    }

    public function canAddUser(): bool
    {
        return $this->current_users < $this->max_users;
    }

    public function canAddTerminal(): bool
    {
        return $this->current_terminals < $this->max_terminals;
    }

    public function getPlanLimits(): array
    {
        return match($this->plan) {
            'trial' => ['max_users' => 2, 'max_terminals' => 1],
            'starter' => ['max_users' => 2, 'max_terminals' => 1],
            'pro' => ['max_users' => 5, 'max_terminals' => 3],
            'enterprise' => ['max_users' => self::UNLIMITED_QUOTA, 'max_terminals' => self::UNLIMITED_QUOTA],
            default => ['max_users' => 2, 'max_terminals' => 1],
        };
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SubscriptionPayment::class);
    }

    public function recalculateCurrentUsers(): int
    {
        $count = User::on(config('database.central'))
            ->where('organization_id', $this->id)
            ->where('is_active', true)
            ->count();

        $this->current_users = $count;
        $this->save();

        return $count;
    }

    public function updatePlanLimits(): void
    {
        $limits = $this->getPlanLimits();
        $this->max_users = $limits['max_users'];
        $this->max_terminals = $limits['max_terminals'];
        $this->save();
    }
}
