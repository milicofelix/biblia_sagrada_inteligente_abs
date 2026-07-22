<?php

namespace App\Services\Doctrine;

use App\Models\Doctrine\DoctrineComparisonTopic;
use App\Models\Doctrine\DoctrineDenomination;

class DoctrineGuideRepository
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function denominations(): array
    {
        return DoctrineDenomination::query()
            ->with(['topics.questions'])
            ->orderBy('position')
            ->get()
            ->map(fn (DoctrineDenomination $denomination): array => [
                'slug' => $denomination->slug,
                'name' => $denomination->name,
                'summary' => $denomination->summary,
                'status' => $denomination->status,
                'reviewStatus' => $denomination->review_status,
                'lastReviewedAt' => $denomination->last_reviewed_at?->toDateString(),
                'topics' => $denomination->topics
                    ->map(fn ($topic): array => [
                        'slug' => $topic->slug,
                        'title' => $topic->title,
                        'description' => $topic->description,
                        'questions' => $topic->questions
                            ->map(fn ($question): array => [
                                'question' => $question->question,
                                'shortAnswer' => $question->short_answer,
                                'category' => $question->category,
                                'classification' => $question->classification,
                                'references' => $question->references ?? [],
                                'reviewStatus' => $question->review_status,
                                'editorialNote' => $question->editorial_note,
                                'sources' => $question->sources ?? [],
                            ])
                            ->values()
                            ->all(),
                    ])
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function featuredQuestions(): array
    {
        $denomination = collect($this->denominations())->firstWhere('slug', 'congregacao-crista');

        if (! $denomination) {
            return [];
        }

        return collect($denomination['topics'])
            ->flatMap(fn (array $topic): array => $topic['questions'])
            ->take(6)
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function comparisonTopics(): array
    {
        return DoctrineComparisonTopic::query()
            ->with(['positions.denomination'])
            ->orderBy('position')
            ->get()
            ->map(fn (DoctrineComparisonTopic $topic): array => [
                'slug' => $topic->slug,
                'title' => $topic->title,
                'summary' => $topic->summary,
                'positions' => $topic->positions
                    ->map(fn ($position): array => [
                        'denomination' => $position->denomination?->name,
                        'status' => $position->status,
                        'classification' => $position->classification,
                        'stance' => $position->stance,
                        'references' => $position->references ?? [],
                        'reviewNote' => $position->review_note,
                    ])
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();
    }
}
