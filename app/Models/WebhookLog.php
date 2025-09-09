<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebhookLog extends Model
{
    use SoftDeletes;
    protected $fillable = ['sub_user_id', 'webhook_type', 'idempotency_key', 'payload', 'signature', 'status', 'error_message', 'amount', 'traffic', 'processed_at'];
    protected $casts = ['payload' => 'array'];

    public function subuser(): BelongsTo
    {
        return $this->belongsTo(Subuser::class, 'sub_user_id');
    }
}
