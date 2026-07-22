<?php

namespace App\Http\Controllers\Bible;

use App\Http\Controllers\Controller;
use App\Http\Resources\VerseFavoriteResource;
use App\Models\Bible\Verse;
use App\Models\Bible\VerseFavorite;
use App\Services\UserSettingsResolver;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FavoritesController extends Controller
{
    public function __invoke(Request $request, UserSettingsResolver $settingsResolver): Response
    {
        $settings = $settingsResolver->forUser($request->user());
        $favorites = VerseFavorite::query()
            ->whereBelongsTo($request->user())
            ->with(['verse.translation'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('PersonalLibrary', [
            'section' => 'favorites',
            'title' => 'Favoritos',
            'subtitle' => 'Todos os versículos que você separou para voltar depois.',
            'stats' => [
                'verses' => Verse::query()->count(),
                'favorites' => $favorites->total(),
            ],
            'settings' => [
                'theme' => $settings->theme,
                'notificationsEnabled' => $settings->notifications_enabled,
            ],
            'favorites' => [
                'data' => VerseFavoriteResource::collection($favorites->items())->resolve(),
                'meta' => $this->paginationMeta($favorites),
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
