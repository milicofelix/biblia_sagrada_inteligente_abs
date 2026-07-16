<?php

namespace App\Http\Controllers;

use App\Services\Doctrine\DoctrineGuideRepository;
use App\Services\UserSettingsResolver;
use App\Support\DashboardProps;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DoctrineGuideController extends Controller
{
    public function __invoke(
        Request $request,
        DoctrineGuideRepository $repository,
        UserSettingsResolver $settingsResolver,
    ): Response {
        $settings = $settingsResolver->forUser($request->user());

        return Inertia::render('DoctrineGuide', [
            ...DashboardProps::make($request->user()),
            'settings' => [
                'theme' => $settings->theme,
                'notificationsEnabled' => $settings->notifications_enabled,
            ],
            'denominations' => $repository->denominations(),
            'featuredQuestions' => $repository->featuredQuestions(),
            'comparisonTopics' => $repository->comparisonTopics(),
        ]);
    }
}
