<?php

namespace App\Models\Doctrine;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctrineQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctrine_topic_id',
        'question',
        'short_answer',
        'category',
        'classification',
        'references',
        'review_status',
        'editorial_note',
        'sources',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'references' => 'array',
            'sources' => 'array',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(DoctrineTopic::class, 'doctrine_topic_id');
    }
}
