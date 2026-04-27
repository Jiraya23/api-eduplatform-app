<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'categories';

    protected $fillable = [
        'base_entity_id',
        'nom',
        'slug',
        'description',
        'icone',
        'couleur',
        'ordre_affichage',
        'est_active',
    ];

    protected $casts = [
        'est_active' => 'boolean',
        'ordre_affichage' => 'integer',
    ];

    public function getEntityType(): string
    {
        return 'categorie';
    }

    public function formations(): HasMany
    {
        return $this->hasMany(Formation::class)->where('est_publiee', true);
    }

    public function scopeActive($query)
    {
        return $query->where('est_active', true);
    }
}
