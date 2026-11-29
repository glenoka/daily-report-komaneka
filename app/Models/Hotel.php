<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'is_active',
        'whatsapp_header_template',
        'whatsapp_footer_template',
        'auto_backup_enabled',
        'auto_backup_frequency',
        'auto_backup_time',
        'auto_backup_retention',
        'last_backup_at',
        'last_backup_file',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'auto_backup_enabled' => 'boolean',
            'auto_backup_retention' => 'integer',
            'last_backup_at' => 'datetime',
        ];
    }

    public static function defaultHeaderTemplate(): string
    {
        return "Dear Bapak and Ibu,\n\nWe are pleased to share daily report from {{hotel_name}} on {{dd, MMMM Do YYYY}} as below:";
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class)->orderBy('sort_order');
    }

    public function reportTemplates(): HasMany
    {
        return $this->hasMany(ReportTemplate::class);
    }

    public function dailyReports(): HasMany
    {
        return $this->hasMany(DailyReport::class);
    }
}
