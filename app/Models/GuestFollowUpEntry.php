<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestFollowUpEntry extends Model
{
    protected $fillable = [
        'guest_follow_up_id',
        'room_number',
        'note',
        'sort_order',
        'updated_by',
    ];

    public function guestFollowUp(): BelongsTo
    {
        return $this->belongsTo(GuestFollowUp::class);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
