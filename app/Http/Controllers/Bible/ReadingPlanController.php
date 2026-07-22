<?php

namespace App\Http\Controllers\Bible;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReadingPlanResource;
use App\Models\Bible\Verse;
use App\Services\Bible\ReadingPlanBootstrapper;
use App\Services\UserSettingsResolver;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReadingPlanController extends Controller
{
    public function __invoke(
        Request $request,
        ReadingPlanBootstrapper $readingPlanBootstrapper,
        UserSettingsResolver $settingsResolver
    ): Response {
        $settings = $settingsResolver->forUser($request->user());
        $plan = $readingPlanBootstrapper->defaultNewTestamentPlan($request->user());

        return Inertia::render('PersonalLibrary', [
            'section' => 'reading-plan',
            'title' => 'Plano de Leitura',
            'subtitle' => 'Acompanhe cada dia do plano e retome exatamente de onde parou.',
            'stats' => [
                'verses' => Verse::query()->count(),
            ],
            'settings' => [
                'theme' => $settings->theme,
                'notificationsEnabled' => $settings->notifications_enabled,
            ],
            'readingPlan' => $plan
                ? ReadingPlanResource::make($plan->load(['days' => fn ($query) => $query->orderBy('day_number')]))->resolve()
                : null,
        ]);
    }
}
