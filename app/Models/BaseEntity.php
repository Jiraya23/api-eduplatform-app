<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Base Entity Model
 * 
 * Classe parente pour toutes les entités (JTI - Joined Table Inheritance).
 * Chaque table spécialisée a une FK vers cette table.
 */
class BaseEntity extends Model
{
    use HasFactory;

    protected $table = 'base_entities';

    protected $fillable = [
        'entity_type',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public $timestamps = true;
}
