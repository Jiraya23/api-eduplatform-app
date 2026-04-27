<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations audit
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Accès rapide aux timestamps depuis l'entité enfant
    public function getCreatedAtAttribute($value)
    {
        return $this->attributes['created_at'] ?? $this->baseEntity?->created_at;
    }

    public function getUpdatedAtAttribute($value)
    {
        return $this->attributes['updated_at'] ?? $this->baseEntity?->updated_at;
    }
}
