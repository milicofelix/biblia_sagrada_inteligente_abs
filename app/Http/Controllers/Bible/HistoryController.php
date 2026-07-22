<?php

namespace App\Http\Controllers\Bible;

use App\Http\Controllers\Controller;
use App\Http\Resources\AiAnswerResource;
use App\Models\Bible\AiAnswer;
use App\Models\Bible\Verse;
use App\Services\UserSettingsResolver;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HistoryController extends Controller
{
    public function __invoke(Request $request, UserSettingsResolver $settingsResolver): Response
    {
        $settings = $settingsResolver->forUser($request->user());
        $answers = AiAnswer::query()
            ->whereHas('question', fn ($query) => $query->whereBelongsTo($request->user()))
            ->with(['question', 'agentRuns'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('PersonalLibrary', [
            'section' => 'history',
            'title' => 'Histórico',
            'subtitle' => 'Suas conversas e estudos gerados pelos agentes bíblicos.',
            'stats' => [
                'verses' => Verse::query()->count(),
                'agentRuns' => $answers->total(),
            ],
            'settings' => [
                'theme' => $settings->theme,
                'notificationsEnabled' => $settings->notifications_enabled,
            ],
            'answers' => [
                'data' => AiAnswerResource::collection($answers->items())->resolve(),
                'meta' => $this->paginationMeta($answers),
            ],
        ]);
    }

    private function paginationMeta($paginator): array
    {
        return [
            'currentPage' => $paginator->currentPage(),
            'lastPage' => $paginator->lastPage(),
            'perPage' => $paginator->perPage(),
            'total' => $paginator->total(),
            'nextPageUrl' => $paginator->nextPageUrl(),
            'previousPageUrl' => $paginator->previousPageUrl(),
        ];
    }
}
