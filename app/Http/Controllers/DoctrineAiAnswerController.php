<?php

namespace App\Http\Controllers;

use App\Services\Doctrine\DoctrineAiResponder;
use App\Services\OpenAI\MissingOpenAiKeyException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DoctrineAiAnswerController extends Controller
{
    public function __invoke(Request $request, DoctrineAiResponder $responder): JsonResponse
    {
        $validated = $request->validate([
            'denomination' => ['required', 'string', 'max:120'],
            'question' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        if (! config('openai.api_key')) {
            return response()->json([
                'message' => 'OPENAI_API_KEY ainda não está configurada.',
            ], 422);
        }

        try {
            return response()->json([
                'answer' => $responder->answer($validated['denomination'], $validated['question']),
            ]);
        } catch (MissingOpenAiKeyException) {
            return response()->json([
                'message' => 'OPENAI_API_KEY ainda não está configurada.',
            ], 422);
        } catch (RequestException|ConnectionException) {
            return response()->json([
                'message' => 'Não foi possível consultar a IA agora. Verifique a chave, saldo e conexão.',
            ], 502);
        }
    }
}
