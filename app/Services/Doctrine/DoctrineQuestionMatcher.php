<?php

namespace App\Services\Doctrine;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DoctrineQuestionMatcher
{
    public function __construct(private readonly DoctrineGuideRepository $repository) {}

    /**
     * @return array{question: array<string, mixed>|null, confidence: int, suggestions: array<int, array<string, mixed>>}
     */
    public function match(string $denominationSlug, string $question): array
    {
        $questions = $this->questionsFor($denominationSlug);
        $terms = $this->terms($question);

        if ($terms === []) {
            return [
                'question' => null,
                'confidence' => 0,
                'suggestions' => $questions->take(3)->values()->all(),
            ];
        }

        $ranked = $questions
            ->map(fn (array $item): array => [
                ...$item,
                'score' => $this->score($terms, $item),
            ])
            ->sortByDesc('score')
            ->values();

        $best = $ranked->first();
        $confidence = $best ? min(100, (int) round($best['score'] * 14)) : 0;

        return [
            'question' => $confidence >= 28 ? $this->withoutScore($best) : null,
            'confidence' => $confidence,
            'suggestions' => $ranked
                ->filter(fn (array $item): bool => $item['score'] > 0)
                ->take(3)
                ->map(fn (array $item): array => $this->withoutScore($item))
                ->values()
                ->all(),
        ];
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function questionsFor(string $denominationSlug): Collection
    {
        $denomination = collect($this->repository->denominations())->firstWhere('slug', $denominationSlug);

        if (! $denomination) {
            return collect();
        }

        return collect($denomination['topics'])
            ->flatMap(fn (array $topic): array => $topic['questions'])
            ->values();
    }

    /**
     * @return array<int, string>
     */
    private function terms(string $question): array
    {
        return collect(explode(' ', $this->normalize($question)))
            ->map(fn (string $term): string => trim($term))
            ->filter(fn (string $term): bool => strlen($term) >= 3)
            ->reject(fn (string $term): bool => in_array($term, ['como', 'porque', 'para', 'qual', 'quando', 'devo', 'deve', 'sobre', 'igreja'], true))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string>  $terms
     */
    private function score(array $terms, array $item): float
    {
        $haystacks = [
            [$this->normalize($item['question']), 3.0],
            [$this->normalize($item['shortAnswer']), 1.4],
            [$this->normalize($item['category']), 1.0],
            [$this->normalize(implode(' ', $item['references'] ?? [])), 0.8],
        ];

        return collect($terms)->sum(function (string $term) use ($haystacks): float {
            foreach ($haystacks as [$haystack, $weight]) {
                if (Str::contains($haystack, $term)) {
                    return $weight;
                }
            }

            return 0;
        });
    }

    private function normalize(string $value): string
    {
        $normalized = Str::ascii(Str::lower($value));

        return (string) preg_replace('/[^a-z0-9 ]+/', ' ', $normalized);
    }

    /**
     * @return array<string, mixed>
     */
    private function withoutScore(?array $item): array
    {
        if (! $item) {
            return [];
        }

        unset($item['score']);

        return $item;
    }
}
