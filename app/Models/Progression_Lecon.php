<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressionLecon extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'progression__lecons';

    protected $fillable = [
        'base_entity_id',
        'inscription_id',
        'lecon_id',
        'pourcentage',
        'temps_passe_secondes',
        'derniere_position_video',
        'est_terminee',
        'date_derniere_mise_a_jour',
    ];

    protected $casts = [
        'pourcentage' => 'decimal:2',
        'temps_passe_secondes' => 'integer',
        'derniere_position_video' => 'integer',
        'est_terminee' => 'boolean',
        'date_derniere_mise_a_jour' => 'datetime',
    ];

    public function getEntityType(): string
    {
        return 'progression_lecon';
    }

    public function inscription(): BelongsTo
    {
        return $this->belongsTo(Inscription::class);
    }

    public function lecon(): BelongsTo
    {
        return $this->belongsTo(Lecon::class);
    }

    // Met à jour et recalcule la progression globale
    public function updateProgress(float $percent, ?int $videoPosition = null): void
    {
        $this->pourcentage = min(100, $percent);
        $this->est_terminee = $this->pourcentage >= 95;
        
        if ($videoPosition !== null) {
            $this->derniere_position_video = $videoPosition;
        }
        
        $this->date_derniere_mise_a_jour = now();
        $this->save();

        // Recalcule la progression globale de l'inscription
        $this->inscription->updateCompletion();
    }
}
