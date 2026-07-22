<?php

namespace App\Models\Doctrine;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctrineTopic extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctrine_denomination_id',
        'slug',
        'title',
        'description',
        'position',
    ];

    public function denomination(): BelongsTo
    {
        return $this->belongsTo(DoctrineDenomination::class, 'doctrine_denomination_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(DoctrineQuestion::class)->orderBy('position');
    }
}
