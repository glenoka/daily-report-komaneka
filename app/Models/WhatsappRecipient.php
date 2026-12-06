<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsappRecipient extends Model
{
    protected $fillable = [
        'hotel_id',
        'name',
        'phone',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForHotel(Builder $query, ?int $hotelId): Builder
    {
        return $query->where(function (Builder $q) use ($hotelId): void {
            $q->whereNull('hotel_id');
            if ($hotelId !== null) {
                $q->orWhere('hotel_id', $hotelId);
            }
        });
    }

    public static function normalizePhone(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return $digits;
    }

    public function waUrl(string $message): string
    {
        return 'https://wa.me/'.static::normalizePhone($this->phone).'?text='.rawurlencode($message);
    }
}
