<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DoctrineGuideTest extends TestCase
{
    use RefreshDatabase;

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
}
