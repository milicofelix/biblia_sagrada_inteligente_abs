<?php

namespace App\Models\Doctrine;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctrineDenomination extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'summary',
        'status',
        'review_status',
        'last_reviewed_at',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'last_reviewed_at' => 'date',
        ];
    }

    public function topics(): HasMany
    {
        return $this->hasMany(DoctrineTopic::class)->orderBy('position');
    }

    public function comparisonPositions(): HasMany
    {
        return $this->hasMany(DoctrineComparisonPosition::class);
    }
}
