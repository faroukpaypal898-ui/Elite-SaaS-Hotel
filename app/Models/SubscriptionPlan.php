<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;
    use \App\Traits\Searchable;

    protected $searchable = ['name', 'slug', 'description'];

    protected $fillable = [
        'name',
        'description',
        'price_monthly',
        'price_yearly',
        'max_rooms',
        'max_branches',
        'is_active',
    ];

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }
}
