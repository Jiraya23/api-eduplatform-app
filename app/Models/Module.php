<?php

namespace App\Models;

use App\Traits\HasJoinedTableInheritance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    use HasFactory, HasJoinedTableInheritance;

    protected $table = 'modules';

    protected $fillable = [
        'base_entity_id',
        'formation_id',
        'titre',
        'icone',
        'ordre',
    ];

    public function getEntityType(): string
    {
        return 'module';
    }

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }

    public function lecons(): HasMany
    {
        return $this->hasMany(Lecon::class)->orderBy('ordre');
    }
}
