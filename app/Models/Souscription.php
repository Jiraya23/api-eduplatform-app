<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inscription extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'inscriptions';

    protected $fillable = [
        'base_entity_id',
        'apprenant_id',
        'formation_id',
        'date_inscription',
        'completion_pourcentage',
        'date_derniere_activite',
    ];

    protected $casts = [
        'date_inscription' => 'datetime',
        'completion_pourcentage' => 'decimal:2',
        'date_derniere_activite' => 'datetime',
    ];

    public function getEntityType(): string
    {
        return 'inscription';
    }

    public function apprenant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'apprenant_id');
    }

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }

    public function progressions(): HasMany
    {
        return $this->hasMany(ProgressionLecon::class, 'inscription_id');
    }

    // Met à jour le % de completion
    public function updateCompletion(): void
    {
        $total = $this->formation->modules->flatMap->lecons->count();
        $completed = $this->progressions()->where('est_terminee', true)->count();
        
        $this->completion_pourcentage = $total > 0 ? round(($completed / $total) * 100, 2) : 0;
        $this->date_derniere_activite = now();
        $this->save();
    }
}
