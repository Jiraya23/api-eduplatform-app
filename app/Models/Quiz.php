<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'quizzes';

    protected $fillable = [
        'base_entity_id',
        'lecon_id',
        'titre',
        'score_minimal',
    ];

    protected $casts = [
        'score_minimal' => 'integer',
    ];

    public function getEntityType(): string
    {
        return 'quiz';
    }

    public function lecon(): BelongsTo
    {
        return $this->belongsTo(Lecon::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
