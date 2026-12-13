<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonsumsiStaff extends Model
{
    protected $table = 'konsumsi_staff';

    protected $fillable = [
        'hotel_id',
        'report_date',
        'occ',
        'rooms_projected',
        'ea',
        'ed',
        'rows',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'occ'         => 'float',
            'rooms_projected' => 'integer',
            'ea'          => 'integer',
            'ed'          => 'integer',
            'rows'        => 'array',
        ];
    }

    /**
     * Default department rows for Konsumsi Staff.
     *
     * @return array<int, array{name: string, values: array<int, string>}>
     */
    public static function defaultRows(): array
    {
        $departments = [
            'Roomboy',
            'FBS',
            'FO',
            'FBP',
            'Engineering',
            'Accounting',
            'Security',
            'Manager',
            'IT',
            'SPA',
            'Tukang Rindik',
        ];

        return array_map(fn (string $name) => [
            'name'   => $name,
            'values' => ['', '', '', '', ''],
        ], $departments);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
