<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\Doctrine\DoctrineContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DoctrineGuideTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DoctrineContentSeeder::class);
    }

    public function test_user_can_open_doctrine_and_customs_guide(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->get('/doutrinas-costumes')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('DoctrineGuide')
                ->has('denominations', 3)
                ->where('denominations.0.slug', 'congregacao-crista')
                ->where('denominations.0.reviewStatus', 'Revisão inicial')
                ->where('denominations.0.topics.1.questions.0.question', 'Como pedir um hino durante o culto?')
                ->where('denominations.0.topics.2.questions.0.classification', 'base_biblica')
                ->where('denominations.0.topics.2.questions.0.reviewStatus', 'Revisão inicial')
                ->where('denominations.0.topics.2.questions.0.sources.0.label', 'Referências bíblicas relacionadas')
                ->where('denominations.0.topics.5.title', 'Ordem do culto')
                ->where('denominations.0.topics.5.questions.1.question', 'Qual é o propósito da primeira oração no culto?')
                ->has('comparisonTopics', 5)
                ->where('comparisonTopics.0.title', 'Pedido de hinos')
                ->where('comparisonTopics.4.title', 'Ordem do culto')
                ->where('comparisonTopics.0.positions.0.status', 'Curado')
                ->where('comparisonTopics.0.positions.1.status', 'Pendente')
                ->has('featuredQuestions', 6));
    }

    public function test_guest_is_redirected_from_doctrine_and_customs_guide(): void
    {
        $this
            ->get('/doutrinas-costumes')
            ->assertRedirect('/login');
    }

    public function test_user_can_ask_doctrine_question_and_receive_curated_match(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->getJson('/doutrinas-costumes/perguntar?denomination=congregacao-crista&question=por%20que%20preciso%20fazer%20a%20barba')
            ->assertOk()
            ->assertJsonPath('answer.question.question', 'Por que alguns orientam homens a fazer a barba?')
            ->assertJsonPath('answer.question.classification', 'costume_local')
            ->assertJsonPath('answer.question.sources.1.label', 'Curadoria denominacional');
    }

    public function test_doctrine_question_returns_suggestions_when_match_is_weak(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->getJson('/doutrinas-costumes/perguntar?denomination=congregacao-crista&question=estacionamento')
            ->assertOk()
            ->assertJsonPath('answer.question', null);
    }

    public function test_user_can_ask_about_the_first_prayer_in_the_service(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->getJson('/doutrinas-costumes/perguntar?denomination=congregacao-crista&question=o%20que%20deve%20ter%20na%20primeira%20oracao')
            ->assertOk()
            ->assertJsonPath('answer.question.question', 'Qual é o propósito da primeira oração no culto?')
            ->assertJsonPath('answer.question.category', 'Oração no culto')
            ->assertJsonPath('answer.question.classification', 'tradicao_denominacional');
    }

    public function test_user_can_generate_ai_answer_from_curated_doctrine_context(): void
    {
        config([
            'openai.api_key' => 'test-key',
            'openai.base_url' => 'https://api.openai.com/v1',
            'openai.model' => 'gpt-4.1-mini',
        ]);
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response([
                'output_text' => 'Use o costume como orientação de reverência, sem tratá-lo como mandamento universal.',
            ]),
        ]);

        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->postJson('/doutrinas-costumes/ia', [
                'denomination' => 'congregacao-crista',
                'question' => 'por que preciso fazer a barba?',
            ])
            ->assertOk()
            ->assertJsonPath('answer.text', 'Use o costume como orientação de reverência, sem tratá-lo como mandamento universal.')
            ->assertJsonPath('answer.matchedQuestion.question', 'Por que alguns orientam homens a fazer a barba?')
            ->assertJsonPath('answer.sources.1.label', 'Curadoria denominacional');
    }

    public function test_doctrine_ai_answer_requires_openai_key(): void
    {
        config(['openai.api_key' => null]);

        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->postJson('/doutrinas-costumes/ia', [
                'denomination' => 'congregacao-crista',
                'question' => 'por que preciso fazer a barba?',
            ])
            ->assertStatus(422)
            ->assertJsonPath('message', 'OPENAI_API_KEY ainda não está configurada.');
    }
}
