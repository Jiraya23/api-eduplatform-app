<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lecon extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'lecons';

    protected $fillable = [
        'base_entity_id',
        'module_id',
        'titre',
        'contenu_texte',
        'contenu_sections',
        'key_principles',
        'key_takeaway',
        'url_video',
        'duree_affichage',
        'duree_video_secondes',
        'ordre',
        'status',
    ];

    protected $casts = [
        'contenu_sections' => 'array',
        'key_principles' => 'array',
        'duree_video_secondes' => 'integer',
        'ordre' => 'integer',
    ];

    public function getEntityType(): string
    {
        return 'lecon';
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }

    public function ressources(): HasMany
    {
        return $this->hasMany(Ressource::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Prochaine leçon dans le même module ou module suivant
    public function nextLesson(): ?self
    {
        $nextInModule = self::where('module_id', $this->module_id)
            ->where('ordre', '>', $this->ordre)
            ->where('status', 'published')
            ->orderBy('ordre')
            ->first();

        if ($nextInModule) {
            return $nextInModule;
        }

        // Chercher dans le module suivant
        $nextModule = Module::where('formation_id', $this->module->formation_id)
            ->where('ordre', '>', $this->module->ordre)
            ->orderBy('ordre')
            ->first();

        return $nextModule?->lecons()->published()->orderBy('ordre')->first();
    }

    // Leçon précédente
    public function prevLesson(): ?self
    {
        $prevInModule = self::where('module_id', $this->module_id)
            ->where('ordre', '<', $this->ordre)
            ->where('status', 'published')
            ->orderByDesc('ordre')
            ->first();

        if ($prevInModule) {
            return $prevInModule;
        }

        // Chercher dans le module précédent
        $prevModule = Module::where('formation_id', $this->module->formation_id)
            ->where('ordre', '<', $this->module->ordre)
            ->orderByDesc('ordre')
            ->first();

        return $prevModule?->lecons()->published()->orderByDesc('ordre')->first();
    }
}
