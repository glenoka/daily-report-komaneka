<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuestFollowUp extends Model
{
    protected $fillable = [
        'hotel_id',
        'follow_up_date',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_date' => 'date',
        ];
    }

    /**
     * Standard room numbers from the Komaneka at Bisma Guest Follow Up sheet.
     *
     * @return array<int, string>
     */
    public static function defaultRoomNumbers(): array
    {
        return [
            '101', '102', '103', '104', '105', '106', '107', '108', '109', '110',
            '201', '202',
            '211', '212', '213', '214', '215', '216', '217', '218',
            '221', '222', '223', '224', '225', '226', '227', '228',
            '231', '232', '233', '234', '235', '236', '237', '238',
            '241', '242', '243', '244', '245', '246', '247', '248',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function entries(): HasMany
    {
        return $this->hasMany(GuestFollowUpEntry::class)->orderBy('sort_order')->orderBy('id');
    }

    public function specialNotes(): HasMany
    {
        return $this->hasMany(GuestFollowUpSpecialNote::class)->orderBy('sort_order')->orderBy('id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(GuestFollowUpHistory::class)->orderByDesc('id');
    }
}
