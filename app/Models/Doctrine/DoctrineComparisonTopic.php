<?php

namespace App\Models\Doctrine;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctrineComparisonTopic extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'summary',
        'position',
    ];

    public function positions(): HasMany
    {
        return $this->hasMany(DoctrineComparisonPosition::class)->orderBy('position');
    }
}
