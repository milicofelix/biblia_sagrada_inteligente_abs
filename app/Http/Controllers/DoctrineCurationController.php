<?php

namespace App\Http\Controllers;

use App\Models\Doctrine\DoctrineDenomination;
use App\Models\Doctrine\DoctrineQuestion;
use App\Models\Doctrine\DoctrineTopic;
use App\Services\UserSettingsResolver;
use App\Support\DashboardProps;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class DoctrineCurationController extends Controller
{
    public function index(Request $request, UserSettingsResolver $settingsResolver): Response
    {
        $settings = $settingsResolver->forUser($request->user());

        return Inertia::render('DoctrineCuration', [
            ...DashboardProps::make($request->user()),
            'settings' => [
                'theme' => $settings->theme,
                'notificationsEnabled' => $settings->notifications_enabled,
            ],
            'denominations' => DoctrineDenomination::query()
                ->with(['topics.questions'])
                ->orderBy('position')
                ->get()
                ->map(fn (DoctrineDenomination $denomination): array => [
                    'id' => $denomination->id,
                    'slug' => $denomination->slug,
                    'name' => $denomination->name,
                    'topics' => $denomination->topics
                        ->map(fn (DoctrineTopic $topic): array => [
                            'id' => $topic->id,
                            'slug' => $topic->slug,
                            'title' => $topic->title,
                            'questions' => $topic->questions
                                ->map(fn (DoctrineQuestion $question): array => $this->questionPayload($question))
                                ->values()
                                ->all(),
                        ])
                        ->values()
                        ->all(),
                ])
                ->values()
                ->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $topic = DoctrineTopic::query()->findOrFail($validated['topic_id']);

        $topic->questions()->create([
            ...$this->payloadForPersistence($validated),
            'position' => ($topic->questions()->max('position') ?? 0) + 1,
        ]);

        return redirect()
            ->route('doctrine-curation.index')
            ->with('status', 'doctrine-question-created');
    }

    public function update(Request $request, DoctrineQuestion $question): RedirectResponse
    {
        $validated = $this->validated($request);

        $question->update($this->payloadForPersistence($validated));

        return redirect()
            ->route('doctrine-curation.index')
            ->with('status', 'doctrine-question-updated');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'topic_id' => ['required', 'integer', Rule::exists('doctrine_topics', 'id')],
            'question' => ['required', 'string', 'min:5', 'max:1000'],
            'short_answer' => ['required', 'string', 'min:10', 'max:5000'],
            'category' => ['required', 'string', 'max:120'],
            'classification' => ['required', Rule::in(['base_biblica', 'tradicao_denominacional', 'costume_local'])],
            'references_text' => ['nullable', 'string', 'max:1000'],
            'editorial_note' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function payloadForPersistence(array $validated): array
    {
        $references = $this->referencesFromText($validated['references_text'] ?? '');
        $classification = $validated['classification'];

        return [
            'doctrine_topic_id' => $validated['topic_id'],
            'question' => $validated['question'],
            'short_answer' => $validated['short_answer'],
            'category' => $validated['category'],
            'classification' => $classification,
            'references' => $references,
            'review_status' => 'Revisão inicial',
            'editorial_note' => $validated['editorial_note'] ?: $this->editorialNote($classification),
            'sources' => $this->sourcesFor($classification, $references),
        ];
    }

    private function questionPayload(DoctrineQuestion $question): array
    {
        return [
            'id' => $question->id,
            'topicId' => $question->doctrine_topic_id,
            'question' => $question->question,
            'shortAnswer' => $question->short_answer,
            'category' => $question->category,
            'classification' => $question->classification,
            'references' => $question->references ?? [],
            'reviewStatus' => $question->review_status,
            'editorialNote' => $question->editorial_note,
        ];
    }

    /**
     * @return array<int, string>
     */
    private function referencesFromText(?string $value): array
    {
        return collect(explode(',', $value ?? ''))
            ->map(fn (string $reference): string => trim($reference))
            ->filter()
            ->values()
            ->all();
    }

    private function editorialNote(string $classification): string
    {
        return match ($classification) {
            'base_biblica' => 'Resposta marcada como base bíblica por se apoiar diretamente em referências bíblicas explícitas.',
            'tradicao_denominacional' => 'Resposta marcada como tradição denominacional: explica uma prática da comunidade sem tratá-la como mandamento bíblico universal.',
            'costume_local' => 'Resposta marcada como costume local: pode variar conforme orientação da comum congregação.',
        };
    }

    /**
     * @param  array<int, string>  $references
     * @return array<int, array{label: string, type: string, note: string}>
     */
    private function sourcesFor(string $classification, array $references): array
    {
        $sources = [
            [
                'label' => 'Referências bíblicas relacionadas',
                'type' => 'base_biblica',
                'note' => implode(', ', $references),
            ],
        ];

        if ($classification !== 'base_biblica') {
            $sources[] = [
                'label' => 'Curadoria denominacional',
                'type' => 'curadoria',
                'note' => 'Síntese inicial baseada em práticas recorrentes observadas em contexto congregacional. Requer validação local para casos sensíveis.',
            ];
        }

        $sources[] = [
            'label' => 'Observação pastoral',
            'type' => 'orientacao',
            'note' => 'Costumes podem variar por localidade; confirme detalhes com o ministério da comum congregação.',
        ];

        return $sources;
    }
}
