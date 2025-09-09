<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;
    protected $fillable = ['sub_user_id', 'api_payment_id', 'amount', 'traffic', 'currency', 'status', 'idempotency_key', 'usage_count', 'country_code', 'processed_at'];

    public function subuser(): BelongsTo
    {
        return $this->belongsTo(Subuser::class, 'sub_user_id');
    }
}
