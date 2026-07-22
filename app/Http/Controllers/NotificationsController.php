<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserNotificationResource;
use App\Models\Bible\Verse;
use App\Models\UserNotification;
use App\Services\Bible\ReadingPlanBootstrapper;
use App\Services\UserNotificationService;
use App\Services\UserSettingsResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotificationsController extends Controller
{
    public function index(
        Request $request,
        ReadingPlanBootstrapper $readingPlanBootstrapper,
        UserNotificationService $notificationService,
        UserSettingsResolver $settingsResolver
    ): Response {
        $user = $request->user();
        $settings = $settingsResolver->forUser($user);

        $notificationService->syncForUser(
            $user,
            $readingPlanBootstrapper->defaultNewTestamentPlan($user),
        );

        return Inertia::render('Notifications', [
            'stats' => [
                'verses' => Verse::query()->count(),
                'notifications' => UserNotification::query()->whereBelongsTo($user)->count(),
            ],
            'settings' => [
                'theme' => $settings->theme,
                'notificationsEnabled' => $settings->notifications_enabled,
            ],
            'summary' => $notificationService->summaryForUser($user),
            'notifications' => UserNotificationResource::collection(
                UserNotification::query()
                    ->whereBelongsTo($user)
                    ->latest()
                    ->paginate(15)
                    ->items()
            )->resolve(),
        ]);
    }

    public function markAllAsRead(Request $request, UserNotificationService $notificationService): RedirectResponse
    {
        $notificationService->markAllAsRead($request->user());

        return back()->with('status', 'notifications-read');
    }
}
