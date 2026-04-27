<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reponse extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'reponses';

    protected $fillable = [
        'base_entity_id',
        'question_id',
        'texte',
        'est_correcte',
    ];

    protected $casts = [
        'est_correcte' => 'boolean',
    ];

    public function getEntityType(): string
    {
        return 'reponse';
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
