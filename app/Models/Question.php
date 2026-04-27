<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'questions';

    protected $fillable = [
        'base_entity_id',
        'quiz_id',
        'texte',
        'type',
    ];

    public function getEntityType(): string
    {
        return 'question';
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function reponses(): HasMany
    {
        return $this->hasMany(Reponse::class);
    }

    public function bonnesReponses(): HasMany
    {
        return $this->hasMany(Reponse::class)->where('est_correcte', true);
    }
}
