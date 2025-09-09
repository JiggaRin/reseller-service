<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subuser extends Model
{
    use SoftDeletes;
    protected $table = 'subusers';
    protected $fillable = ['api_id', 'label', 'balance', 'threads', 'sticky_start', 'sticky_end', 'default_pool_parameters', 'blocked_hosts', 'supported_protocols', 'status'];
    protected $casts = [
        'default_pool_parameters' => 'array',
        'blocked_hosts' => 'array',
        'supported_protocols' => 'array',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'sub_user_id');
    }

    public function allowedIps(): HasMany
    {
        return $this->hasMany(AllowedIp::class, 'sub_user_id');
    }

    public function webhookLogs(): HasMany
    {
        return $this->hasMany(WebhookLog::class, 'sub_user_id');
    }
}
