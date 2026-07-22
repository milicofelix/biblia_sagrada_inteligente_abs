<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserNotification;
use Database\Seeders\Bible\BibleCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_creates_initial_notifications_when_enabled(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $this->seed(BibleCatalogSeeder::class);
        $this->artisan('bible:import', ['path' => 'tests/Fixtures/bible/sample-translation.json']);

        $this
            ->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('notifications.unreadCount', 2)
                ->where('notifications.latest.0.title', 'Leitura de hoje disponível'));

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $user->id,
            'type' => 'welcome',
        ]);

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $user->id,
            'type' => 'reading_plan',
        ]);
    }

    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $user = User::factory()->create();

        UserNotification::query()->create([
            'user_id' => $user->id,
            'type' => 'general',
            'title' => 'Aviso',
            'body' => 'Mensagem de teste.',
        ]);

        $this->actingAs($user);

        $this
            ->patch('/notificacoes/ler-todas')
            ->assertRedirect();

        $this->assertNotNull(UserNotification::query()->whereBelongsTo($user)->firstOrFail()->read_at);
    }

    public function test_notifications_page_lists_only_current_user_notifications(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        UserNotification::query()->create([
            'user_id' => $user->id,
            'type' => 'general',
            'title' => 'Minha notificação',
            'body' => 'Conteúdo pessoal.',
        ]);

        UserNotification::query()->create([
            'user_id' => $otherUser->id,
            'type' => 'general',
            'title' => 'Notificação de outro usuário',
            'body' => 'Não deve aparecer.',
        ]);

        $this
            ->actingAs($user)
            ->get('/notificacoes')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Notifications')
                ->where('summary.unreadCount', 2)
                ->has('notifications', 2)
                ->where('notifications.0.title', 'Minha notificação')
                ->where('notifications.1.title', 'Bem-vindo à sua jornada bíblica'));
    }
}
