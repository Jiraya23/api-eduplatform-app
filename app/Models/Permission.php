<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'permissions';

    protected $fillable = [
        'base_entity_id',
        'code',
        'name',
        'description',
        'module',
    ];

    public function getEntityType(): string
    {
        return 'permission';
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }

    // Helper pour créer des permissions par module
    public static function forModule(string $module): array
    {
        $actions = ['view', 'create', 'update', 'delete'];
        $permissions = [];
        
        foreach ($actions as $action) {
            $permissions[] = [
                'code' => "{$module}.{$action}",
                'name' => ucfirst($action) . ' ' . ucfirst($module),
                'module' => $module,
            ];
        }
        
        return $permissions;
    }
}
