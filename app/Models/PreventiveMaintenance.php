<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreventiveMaintenance extends Model
{
    protected $fillable = [
        'hotel_id',
        'title',
        'description',
        'scheduled_date',
        'assigned_contractor',
        'status',
    ];
}
