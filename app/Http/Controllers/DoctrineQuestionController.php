<?php

namespace App\Http\Controllers;

use App\Services\Doctrine\DoctrineQuestionMatcher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DoctrineQuestionController extends Controller
{
    public function __invoke(Request $request, DoctrineQuestionMatcher $matcher): JsonResponse
    {
        $validated = $request->validate([
            'denomination' => ['required', 'string', 'max:120'],
            'question' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        return response()->json([
            'answer' => $matcher->match($validated['denomination'], $validated['question']),
        ]);
    }
}
