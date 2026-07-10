<?php

namespace App\Services\Doctrine;

use App\Services\OpenAI\OpenAIResponsesClient;

class DoctrineAiResponder
{
    public function __construct(
        private readonly DoctrineQuestionMatcher $matcher,
        private readonly OpenAIResponsesClient $client,
    ) {}

    /**
     * @return array{matchedQuestion: array<string, mixed>|null, confidence: int, text: string, sources: array<int, array<string, mixed>>}
     */
    public function answer(string $denominationSlug, string $question): array
    {
        $match = $this->matcher->match($denominationSlug, $question);
        $matchedQuestion = $match['question'];

        if (! $matchedQuestion) {
            return [
                'matchedQuestion' => null,
                'confidence' => $match['confidence'],
                'text' => 'Ainda não há base curada suficiente para responder esta dúvida com segurança. Veja as sugestões relacionadas ou reformule a pergunta.',
                'sources' => $match['suggestions'],
            ];
        }

        $text = $this->client->text([
            'instructions' => $this->instructions(),
            'input' => $this->input($question, $matchedQuestion),
        ]);

        return [
            'matchedQuestion' => $matchedQuestion,
            'confidence' => $match['confidence'],
            'text' => $text,
            'sources' => $matchedQuestion['sources'] ?? [],
        ];
    }

    private function instructions(): string
    {
        return <<<'PROMPT'
Você é um assistente de doutrinas e costumes cristãos. Responda em português do Brasil, com tom respeitoso, acolhedor e pastoral.

Regras obrigatórias:
- Use somente a base curada enviada no input.
- Diferencie doutrina bíblica, tradição denominacional, costume local e etiqueta de culto.
- Não trate costume local como mandamento bíblico universal.
- Quando a dúvida envolver prática local, recomende confirmar com o ministério local.
- Não invente regras, documentos, datas, lideranças ou normas que não estejam na base enviada.
- Responda em 3 a 5 parágrafos curtos.
PROMPT;
    }

    /**
     * @param  array<string, mixed>  $matchedQuestion
     */
    private function input(string $userQuestion, array $matchedQuestion): string
    {
        $references = implode(', ', $matchedQuestion['references'] ?? []);
        $sources = collect($matchedQuestion['sources'] ?? [])
            ->map(fn (array $source): string => "- {$source['label']}: {$source['note']}")
            ->implode("\n");

        return <<<PROMPT
Pergunta do usuário:
{$userQuestion}

Pergunta curada correspondente:
{$matchedQuestion['question']}

Resposta curada:
{$matchedQuestion['shortAnswer']}

Categoria:
{$matchedQuestion['category']}

Classificação:
{$matchedQuestion['classification']}

Referências:
{$references}

Nota editorial:
{$matchedQuestion['editorialNote']}

Fontes e observações:
{$sources}
PROMPT;
    }
}
