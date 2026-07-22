<?php

namespace Tests\Feature;

use App\Models\Bible\AiAnswer;
use App\Models\Bible\AiQuestion;
use App\Models\Bible\StudyNote;
use App\Models\Bible\Verse;
use App\Models\Bible\VerseFavorite;
use App\Models\User;
use Database\Seeders\Bible\BibleCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PersonalLibraryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_user_can_open_favorites_page_with_only_their_favorites(): void
    {
        $verse = $this->importSampleBible();
        $otherUser = User::factory()->create();

        VerseFavorite::query()->create([
            'user_id' => $this->user->id,
            'verse_id' => $verse->id,
        ]);

        VerseFavorite::query()->create([
            'user_id' => $otherUser->id,
            'verse_id' => $verse->id,
        ]);

        $this
            ->get('/favoritos')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('PersonalLibrary')
                ->where('section', 'favorites')
                ->where('favorites.meta.total', 1)
                ->where('favorites.data.0.reference', 'Joao 3:16'));
    }

    public function test_user_can_open_notes_page_with_only_their_notes(): void
    {
        $verse = $this->importSampleBible();

        StudyNote::query()->create([
            'user_id' => $this->user->id,
            'verse_id' => $verse->id,
            'title' => 'Nota em Joao 3:16',
            'body' => 'Amor de Deus.',
            'visibility' => 'private',
        ]);

        StudyNote::query()->create([
            'user_id' => User::factory()->create()->id,
            'verse_id' => $verse->id,
            'title' => 'Nota de outro usuario',
            'body' => 'Nao deve aparecer.',
            'visibility' => 'private',
        ]);

        $this
            ->get('/anotacoes')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('PersonalLibrary')
                ->where('section', 'notes')
                ->where('notes.meta.total', 1)
                ->where('notes.data.0.body', 'Amor de Deus.'));
    }

    public function test_user_can_open_history_page_with_only_their_answers(): void
    {
        $verse = $this->importSampleBible();
        $question = AiQuestion::query()->create([
            'user_id' => $this->user->id,
            'verse_id' => $verse->id,
            'question' => 'O que Joao 3:16 ensina?',
        ]);

        AiAnswer::query()->create([
            'question_id' => $question->id,
            'model' => 'test-model',
            'answer' => 'Ensina o amor de Deus.',
            'metadata' => ['status' => 'completed'],
        ]);

        $otherQuestion = AiQuestion::query()->create([
            'user_id' => User::factory()->create()->id,
            'verse_id' => $verse->id,
            'question' => 'Pergunta de outro usuario',
        ]);

        AiAnswer::query()->create([
            'question_id' => $otherQuestion->id,
            'model' => 'test-model',
            'answer' => 'Nao deve aparecer.',
            'metadata' => ['status' => 'completed'],
        ]);

        $this
            ->get('/historico')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('PersonalLibrary')
                ->where('section', 'history')
                ->where('answers.meta.total', 1)
                ->where('answers.data.0.question', 'O que Joao 3:16 ensina?'));
    }

    public function test_user_can_open_reading_plan_page_with_days(): void
    {
        $this->importSampleBible();

        $this
            ->get('/planos-leitura')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('PersonalLibrary')
                ->where('section', 'reading-plan')
                ->where('readingPlan.name', 'Novo Testamento em 90 dias')
                ->has('readingPlan.days'));
    }

    private function importSampleBible(): Verse
    {
        $this->seed(BibleCatalogSeeder::class);
        $this->artisan('bible:import', ['path' => 'tests/Fixtures/bible/sample-translation.json']);

        return Verse::query()
            ->where('reference', 'Joao 3:16')
            ->firstOrFail();
    }
}
