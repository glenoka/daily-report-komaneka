<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestFollowUpHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'guest_follow_up_id',
        'commit_hash',
        'target_type',
        'target_label',
        'target_id',
        'old_value',
        'new_value',
        'action',
        'user_id',
        'user_name',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function guestFollowUp(): BelongsTo
    {
        return $this->belongsTo(GuestFollowUp::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
