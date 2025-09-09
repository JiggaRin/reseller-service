<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AllowedIp extends Model
{
    use SoftDeletes;
    protected $fillable = ['sub_user_id', 'ip'];

    public function subuser(): BelongsTo
    {
        return $this->belongsTo(Subuser::class, 'sub_user_id');
    }
}
