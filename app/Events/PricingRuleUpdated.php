<?php

namespace App\Events;

use App\Models\PricingRule;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PricingRuleUpdated
{
    use Dispatchable, SerializesModels;

    public PricingRule $rule;

    public function __construct(PricingRule $rule)
    {
        $this->rule = $rule;
    }
}
