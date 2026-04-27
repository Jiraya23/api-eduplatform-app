<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ressource extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'ressources';

    // Désactiver les timestamps car pas présents dans la table
    public $timestamps = false;

    protected $fillable = [
        'base_entity_id',
        'lecon_id',
        'nom',
        'url',
        'type',
    ];

    public function getEntityType(): string
    {
        return 'ressource';
    }

    public function lecon(): BelongsTo
    {
        return $this->belongsTo(Lecon::class);
    }
}
