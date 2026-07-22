<?php

namespace Tests\Feature;

use App\Models\Doctrine\DoctrineQuestion;
use App\Models\Doctrine\DoctrineTopic;
use App\Models\User;
use Database\Seeders\Doctrine\DoctrineContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DoctrineCurationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DoctrineContentSeeder::class);
    }

    public function test_user_can_open_doctrine_curation_page(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->get('/doutrinas-costumes/curadoria')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('DoctrineCuration')
                ->has('denominations', 3)
                ->where('denominations.0.name', 'Congregação Cristã')
                ->where('denominations.0.topics.0.title', 'Primeira visita'));
    }

    public function test_user_can_create_curated_doctrine_question(): void
    {
        $user = User::factory()->create();
        $topic = DoctrineTopic::query()->where('slug', 'ordem-do-culto')->firstOrFail();

        $this
            ->actingAs($user)
            ->post('/doutrinas-costumes/curadoria/perguntas', [
                'topic_id' => $topic->id,
                'question' => 'Por que os testemunhos acontecem antes da Palavra?',
                'short_answer' => 'Os testemunhos costumam aparecer como parte da participação da irmandade antes da leitura e exortação da Palavra, preservando ordem e reverência.',
                'category' => 'Ordem do culto',
                'classification' => 'tradicao_denominacional',
                'references_text' => '1 Coríntios 14:26, 1 Coríntios 14:40',
                'editorial_note' => '',
            ])
            ->assertRedirect('/doutrinas-costumes/curadoria');

        $this->assertDatabaseHas('doctrine_questions', [
            'doctrine_topic_id' => $topic->id,
            'question' => 'Por que os testemunhos acontecem antes da Palavra?',
            'classification' => 'tradicao_denominacional',
        ]);
    }

    public function test_user_can_update_curated_doctrine_question(): void
    {
        $user = User::factory()->create();
        $question = DoctrineQuestion::query()->where('question', 'Qual é o propósito da primeira oração no culto?')->firstOrFail();

        $this
            ->actingAs($user)
            ->patch("/doutrinas-costumes/curadoria/perguntas/{$question->id}", [
                'topic_id' => $question->doctrine_topic_id,
                'question' => $question->question,
                'short_answer' => 'A primeira oração abre o culto em súplica, dependência e busca da direção de Deus para a Palavra.',
                'category' => 'Oração no culto',
                'classification' => 'tradicao_denominacional',
                'references_text' => 'Filipenses 4:6, Tiago 1:5',
                'editorial_note' => 'Resposta revisada para uso pastoral.',
            ])
            ->assertRedirect('/doutrinas-costumes/curadoria');

        $this->assertDatabaseHas('doctrine_questions', [
            'id' => $question->id,
            'short_answer' => 'A primeira oração abre o culto em súplica, dependência e busca da direção de Deus para a Palavra.',
            'editorial_note' => 'Resposta revisada para uso pastoral.',
        ]);
    }
}
