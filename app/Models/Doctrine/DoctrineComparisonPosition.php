<?php

namespace App\Models\Doctrine;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctrineComparisonPosition extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctrine_comparison_topic_id',
        'doctrine_denomination_id',
        'status',
        'classification',
        'stance',
        'references',
        'review_note',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'references' => 'array',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(DoctrineComparisonTopic::class, 'doctrine_comparison_topic_id');
    }

    public function denomination(): BelongsTo
    {
        return $this->belongsTo(DoctrineDenomination::class, 'doctrine_denomination_id');
    }
}
