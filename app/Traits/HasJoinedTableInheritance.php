<?php

namespace App\Traits;

use App\Models\BaseEntity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

trait HasJoinedTableInheritance
{
    // Boot: créer automatiquement le BaseEntity et lier via base_entity_id
    protected static function bootHasJoinedTableInheritance()
    {
        static::creating(function ($model) {
            if (empty($model->base_entity_id)) {
                $baseEntity = BaseEntity::create([
                    'entity_type' => $model->getEntityType(),
                    'is_active' => true,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
                $model->base_entity_id = $baseEntity->id;
            }
        });

        static::deleting(function ($model) {
            // Supprimer le base_entity en cascade
            $model->baseEntity?->delete();
        });
    }

    // Relation vers BaseEntity via base_entity_id
    public function baseEntity(): BelongsTo
    {
        return $this->belongsTo(BaseEntity::class, 'base_entity_id');
    }

    // Type d'entité pour le polymorphisme
    abstract public function getEntityType(): string;

    // Accesseurs pour created_at/updated_at depuis base_entities
    public function getCreatedAtAttribute($value)
    {
        return $this->baseEntity?->created_at ?? $value;
    }

    public function getUpdatedAtAttribute($value)
    {
        return $this->baseEntity?->updated_at ?? $value;
    }

    public function getIsActiveAttribute($value)
    {
        return $this->baseEntity?->is_active ?? true;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereHas('baseEntity', fn($q) => $q->where('is_active', true));
    }

    public function scopeWithTimestamps($query)
    {
        return $query->with('baseEntity');
    }
}
