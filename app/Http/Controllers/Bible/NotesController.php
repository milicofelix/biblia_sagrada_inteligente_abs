<?php

namespace App\Http\Controllers\Bible;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudyNoteResource;
use App\Models\Bible\StudyNote;
use App\Models\Bible\Verse;
use App\Services\UserSettingsResolver;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotesController extends Controller
{
    public function __invoke(Request $request, UserSettingsResolver $settingsResolver): Response
    {
        $settings = $settingsResolver->forUser($request->user());
        $notes = StudyNote::query()
            ->whereBelongsTo($request->user())
            ->with(['verse.translation'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('PersonalLibrary', [
            'section' => 'notes',
            'title' => 'Anotações',
            'subtitle' => 'Seu caderno pessoal de observações, aplicações e perguntas.',
            'stats' => [
                'verses' => Verse::query()->count(),
                'notes' => $notes->total(),
            ],
            'settings' => [
                'theme' => $settings->theme,
                'notificationsEnabled' => $settings->notifications_enabled,
            ],
            'notes' => [
                'data' => StudyNoteResource::collection($notes->items())->resolve(),
                'meta' => $this->paginationMeta($notes),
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
