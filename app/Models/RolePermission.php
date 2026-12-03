<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class RolePermission extends Model
{
    protected $fillable = [
        'role',
        'permissions',
    ];

    protected function casts(): array
    {
        return [
            'permissions' => 'array',
        ];
    }

    /**
     * Menu definitions displayed in Manage Role modal.
     *
     * @return array<string, array{label: string, description: string}>
     */
    public static function menuDefinitions(): array
    {
        return [
            'dashboard' => [
                'label' => 'Dashboard',
                'description' => 'View daily report overview and quick shortcuts.',
            ],
            'reports' => [
                'label' => 'Daily Reports',
                'description' => 'View report history, preview, export PDF/DOCX, and WhatsApp copy.',
            ],
            'guest_follow_up' => [
                'label' => 'Guest Follow Up',
                'description' => 'Manage daily room follow-up notes, special notes, and revision history.',
            ],
            'konsumsi_staff' => [
                'label' => 'Consumption List',
                'description' => 'Manage daily staff consumption list and print sheets.',
            ],
            'create_report' => [
                'label' => 'Create Report',
                'description' => 'Create and fill in new daily reports.',
            ],
            'users' => [
                'label' => 'Users & Roles',
                'description' => 'Manage staff names, PINs, and role menu access.',
            ],
        ];
    }

    /**
     * Default menu visibility per role.
     *
     * @return array<string, bool>
     */
    public static function defaultPermissionsFor(string $role): array
    {
        if ($role === 'admin') {
            return [
                'dashboard' => true,
                'reports' => true,
                'guest_follow_up' => true,
                'konsumsi_staff' => true,
                'create_report' => true,
                'users' => true,
            ];
        }

        return [
            'dashboard' => true,
            'reports' => true,
            'guest_follow_up' => true,
            'konsumsi_staff' => true,
            'create_report' => true,
            'users' => false,
        ];
    }

    /**
     * Retrieve effective menu permissions for a role.
     *
     * @return array<string, bool>
     */
    public static function getMenuPermissions(string $role): array
    {
        $defaults = static::defaultPermissionsFor($role);

        if ($role === 'admin') {
            return $defaults;
        }

        if (!Schema::hasTable('role_permissions')) {
            return $defaults;
        }

        $record = static::where('role', $role)->first();

        if (!$record || !is_array($record->permissions)) {
            return $defaults;
        }

        return array_merge($defaults, array_map('boolval', $record->permissions));
    }
}
