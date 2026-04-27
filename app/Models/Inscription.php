<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inscription extends Model
{
    use HasFactory;

    protected $table = 'inscriptions';

    protected $fillable = [
        'base_entity_id',
        'user_id',
        'formation_id',
        'date_inscription',
        'completion_pourcentage',
        'date_derniere_activite',
        'certificat_delivre',
    ];

    protected $casts = [
        'date_inscription' => 'datetime',
        'date_derniere_activite' => 'datetime',
        'completion_pourcentage' => 'decimal:2',
        'certificat_delivre' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }

    public function baseEntity(): BelongsTo
    {
        return $this->belongsTo(BaseEntity::class);
    }
}
