<?php

namespace App\Services;

use App\Http\Resources\UserNotificationResource;
use App\Models\Bible\ReadingPlan;
use App\Models\User;
use App\Models\UserNotification;

class UserNotificationService
{
    public function syncForUser(User $user, ?ReadingPlan $readingPlan = null): void
    {
        $settings = app(UserSettingsResolver::class)->forUser($user);

        if (! $settings->notifications_enabled) {
            return;
        }

        UserNotification::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'dedupe_key' => 'welcome',
            ],
            [
                'type' => 'welcome',
                'title' => 'Bem-vindo à sua jornada bíblica',
                'body' => 'Use favoritos, anotações, histórico e plano de leitura para construir uma rotina de estudo mais constante.',
                'action_label' => 'Abrir Bíblia',
                'action_url' => '/',
            ],
        );

        $currentDay = $readingPlan?->days
            ->sortBy('day_number')
            ->firstWhere('completed_at', null);

        if (! $readingPlan || ! $currentDay) {
            return;
        }

        UserNotification::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'dedupe_key' => sprintf('reading-plan:%s:day:%s:%s', $readingPlan->id, $currentDay->id, now()->toDateString()),
            ],
            [
                'type' => 'reading_plan',
                'title' => 'Leitura de hoje disponível',
                'body' => "Dia {$currentDay->day_number}: {$currentDay->reference}. Separe alguns minutos para continuar o plano.",
                'action_label' => 'Ver plano',
                'action_url' => '/planos-leitura',
                'metadata' => [
                    'readingPlanId' => $readingPlan->id,
                    'readingPlanDayId' => $currentDay->id,
                ],
            ],
        );
    }

    public function summaryForUser(User $user): array
    {
        return [
            'unreadCount' => UserNotification::query()
                ->whereBelongsTo($user)
                ->whereNull('read_at')
                ->count(),
            'latest' => UserNotificationResource::collection(
                UserNotification::query()
                    ->whereBelongsTo($user)
                    ->latest()
                    ->limit(5)
                    ->get()
            )->resolve(),
        ];
    }

    public function markAllAsRead(User $user): int
    {
        return UserNotification::query()
            ->whereBelongsTo($user)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
