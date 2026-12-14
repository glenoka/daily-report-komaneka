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
        'flag_warning',
        'flag_danger',
        'is_showing_room',
        'sort_order',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'flag_warning' => 'boolean',
            'flag_danger'  => 'boolean',
            'is_showing_room' => 'boolean',
        ];
    }

    public function guestFollowUp(): BelongsTo
    {
        return $this->belongsTo(GuestFollowUp::class);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
