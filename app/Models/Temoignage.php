<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Temoignage extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'temoignages';

    protected $fillable = [
        'base_entity_id',
        'auteur_nom',
        'auteur_role',
        'auteur_avatar_url',
        'contenu',
        'note',
        'formation_id',
        'est_affiche',
        'date_publication',
    ];

    protected $casts = [
        'note' => 'integer',
        'est_affiche' => 'boolean',
        'date_publication' => 'datetime',
    ];

    public function getEntityType(): string
    {
        return 'temoignage';
    }

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }

    public function scopeVisible($query)
    {
        return $query->where('est_affiche', true)->whereNotNull('date_publication');
    }
}
