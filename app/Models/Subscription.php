<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'hotel_id', 'subscription_plan_id', 'stripe_customer_id', 
        'stripe_subscription_id', 'status', 'current_period_end', 'cancel_at_period_end'
    ];

    protected $casts = [
        'current_period_end' => 'datetime',
        'cancel_at_period_end' => 'boolean',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function isActive()
    {
        return in_array($this->status, ['active', 'trialing']);
    }
}
