<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Formation extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'formations';

    protected $fillable = [
        'base_entity_id',
        'categorie_id',
        'titre',
        'description',
        'description_detaillee',
        'description_supplementaire',
        'image_url',
        'niveau',
        'duree_estimee',
        'prix',
        'badge',
        'rating',
        'review_count',
        'instructor',
        'instructor_role',
        'instructor_avatar_url',
        'est_publiee',
        'est_featured',
        'meta_titre',
        'meta_description',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'rating' => 'decimal:1',
        'est_publiee' => 'boolean',
        'est_featured' => 'boolean',
    ];

    public function getEntityType(): string
    {
        return 'formation';
    }

    // Relations
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class)->orderBy('ordre');
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'formation_id');
    }

    // Scope publié
    public function scopePubliee($query)
    {
        return $query->where('est_publiee', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('est_featured', true)->where('est_publiee', true);
    }

    // Premier leçon pour le bouton "Commencer"
    public function getFirstLessonId(): ?int
    {
        $firstModule = $this->modules->first();
        return $firstModule?->lecons->first()?->id;
    }
}
