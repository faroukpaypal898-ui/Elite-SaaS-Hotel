<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationAudit extends Model
{
    protected $fillable = [
        'webhook_id',
        'user_id',
        'action',
        'result',
    ];

    public function webhook()
    {
        return $this->belongsTo(Webhook::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
