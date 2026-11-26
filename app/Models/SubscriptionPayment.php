<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPayment extends Model
{
    protected $fillable = [
        'organization_id',
        'reference',
        'plan',
        'amount',
        'currency',
        'payment_method',
        'status',
        'duration_months',
        'period_start',
        'period_end',
        'amount_received',
        'confirmed_by_user_id',
        'confirmed_at',
        'notes',
        'created_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'duration_months' => 'integer',
            'period_start' => 'date',
            'period_end' => 'date',
            'amount_received' => 'decimal:2',
            'confirmed_at' => 'datetime',
        ];
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
