<?php

namespace Database\Seeders\Doctrine;

use App\Models\Doctrine\DoctrineComparisonTopic;
use App\Models\Doctrine\DoctrineDenomination;
use Illuminate\Database\Seeder;

class DoctrineContentSeeder extends Seeder
{
    public function run(): void
    {
        $denominations = collect($this->denominations())
            ->map(function (array $data, int $index): DoctrineDenomination {
                $topics = $data['topics'];
                unset($data['topics']);

                $denomination = DoctrineDenomination::query()->updateOrCreate(
                    ['slug' => $data['slug']],
                    [
                        ...$data,
                        'position' => $index + 1,
                    ],
                );

                foreach ($topics as $topicIndex => $topicData) {
                    $questions = $topicData['questions'];
                    unset($topicData['questions']);

                    $topic = $denomination->topics()->updateOrCreate(
                        ['slug' => $topicData['slug']],
                        [
                            ...$topicData,
                            'position' => $topicIndex + 1,
                        ],
                    );

                    foreach ($questions as $questionIndex => $questionData) {
                        $questionData = [
                            ...$questionData,
                            'review_status' => 'Revisão inicial',
                            'editorial_note' => $this->editorialNote($questionData['classification']),
                            'sources' => $this->sourcesFor($questionData),
                            'position' => $questionIndex + 1,
                        ];

                        $topic->questions()->updateOrCreate(
                            ['question' => $questionData['question']],
                            $questionData,
                        );
                    }
                }

                return $denomination;
            });

        foreach ($this->comparisonTopics() as $topicIndex => $topicData) {
            $positions = $topicData['positions'];
            unset($topicData['positions']);

            $topic = DoctrineComparisonTopic::query()->updateOrCreate(
                ['slug' => $topicData['slug']],
                [
                    ...$topicData,
                    'position' => $topicIndex + 1,
                ],
            );

            foreach ($positions as $positionIndex => $positionData) {
                $denomination = $denominations->firstWhere('name', $positionData['denomination']);

                if (! $denomination) {
                    continue;
                }

                unset($positionData['denomination']);

                $topic->positions()->updateOrCreate(
                    ['doctrine_denomination_id' => $denomination->id],
                    [
                        ...$positionData,
                        'position' => $positionIndex + 1,
                    ],
                );
            }
        }
    }

    private function denominations(): array
    {
        return [
            [
                'slug' => 'congregacao-crista',
                'name' => 'Congregação Cristã',
                'summary' => 'Guia inicial para visitantes e novos frequentadores entenderem costumes, reverência e práticas do culto.',
                'status' => 'Disponível',
                'review_status' => 'Revisão inicial',
                'last_reviewed_at' => '2026-07-10',
                'topics' => [
                    [
                        'slug' => 'primeira-visita',
                        'title' => 'Primeira visita',
                        'description' => 'Orientações para chegar, participar e observar o culto com tranquilidade.',
                        'questions' => [
                            [
                                'question' => 'Como devo me comportar se cheguei depois do culto começar?',
                                'short_answer' => 'Entre com discrição, procure um lugar sem interromper a ordem do culto e acompanhe os momentos de oração, hinos e palavra com reverência.',
                                'category' => 'Etiqueta de culto',
                                'classification' => 'costume_local',
                                'references' => ['1 Coríntios 14:40'],
                            ],
                            [
                                'question' => 'Posso perguntar algo durante o culto?',
                                'short_answer' => 'Em regra, dúvidas são melhor tratadas antes ou depois do culto com alguém do ministério ou com uma pessoa experiente da comum congregação.',
                                'category' => 'Etiqueta de culto',
                                'classification' => 'tradicao_denominacional',
                                'references' => ['1 Coríntios 14:33'],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'hinos',
                        'title' => 'Hinos e participação',
                        'description' => 'Como funciona o pedido de hinos e a participação da irmandade.',
                        'questions' => [
                            [
                                'question' => 'Como pedir um hino durante o culto?',
                                'short_answer' => 'Em muitas congregações, a pessoa fica de pé, fala o número do hino e aguarda o ancião ou cooperador confirmar. Depois da confirmação, costuma sentar-se novamente.',
                                'category' => 'Etiqueta de culto',
                                'classification' => 'costume_local',
                                'references' => ['1 Coríntios 14:40', 'Salmos 100:2'],
                            ],
                            [
                                'question' => 'Por que existe tanto cuidado com a ordem dos hinos?',
                                'short_answer' => 'O cuidado busca preservar ordem, reverência e unidade no culto. A música é vista como parte do serviço espiritual, não como apresentação individual.',
                                'category' => 'Tradição denominacional',
                                'classification' => 'tradicao_denominacional',
                                'references' => ['Colossenses 3:16'],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'veu-e-reverencia',
                        'title' => 'Véu e reverência',
                        'description' => 'Orientações sobre uso do véu e postura durante o culto.',
                        'questions' => [
                            [
                                'question' => 'Por que as mulheres usam véu?',
                                'short_answer' => 'A prática é associada ao ensino de 1 Coríntios 11 e a uma compreensão de reverência durante a oração e o culto. A forma de uso pode variar conforme orientação local.',
                                'category' => 'Base bíblica e costume',
                                'classification' => 'base_biblica',
                                'references' => ['1 Coríntios 11:5-6', '1 Coríntios 11:13'],
                            ],
                            [
                                'question' => 'Se o culto já começou, a mulher deve entrar com o véu na cabeça?',
                                'short_answer' => 'Em muitos lugares, orienta-se que sim, por respeito ao ambiente de culto já iniciado. Isso funciona mais como prática de reverência e costume local do que como regra universal explícita.',
                                'category' => 'Etiqueta de culto',
                                'classification' => 'costume_local',
                                'references' => ['1 Coríntios 14:40'],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'vestimenta',
                        'title' => 'Vestimenta e aparência',
                        'description' => 'Perguntas sobre terno, barba, sobriedade e apresentação no culto.',
                        'questions' => [
                            [
                                'question' => 'Por que muitos homens usam terno?',
                                'short_answer' => 'O terno costuma expressar sobriedade, respeito e apresentação formal no culto. Não há mandamento bíblico exigindo terno, mas há uma tradição de reverência adotada pela comunidade.',
                                'category' => 'Tradição denominacional',
                                'classification' => 'tradicao_denominacional',
                                'references' => ['Romanos 12:1', '1 Timóteo 2:9'],
                            ],
                            [
                                'question' => 'Por que alguns orientam homens a fazer a barba?',
                                'short_answer' => 'Essa orientação costuma estar ligada a padrões de apresentação, sobriedade e costume interno. Deve ser explicada como prática denominacional/local, não como mandamento bíblico direto.',
                                'category' => 'Costume local',
                                'classification' => 'costume_local',
                                'references' => ['1 Samuel 16:7', '1 Coríntios 10:31'],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'ministerio',
                        'title' => 'Ministério e ordem do culto',
                        'description' => 'Como anciães, cooperadores e diáconos ajudam na ordem espiritual e prática.',
                        'questions' => [
                            [
                                'question' => 'Qual é o papel do ancião no culto?',
                                'short_answer' => 'O ancião atua no cuidado espiritual, na condução da palavra e em responsabilidades ministeriais. A terminologia e a organização fazem parte da estrutura denominacional.',
                                'category' => 'Tradição denominacional',
                                'classification' => 'tradicao_denominacional',
                                'references' => ['1 Pedro 5:1-3', 'Atos 20:28'],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'ordem-do-culto',
                        'title' => 'Ordem do culto',
                        'description' => 'Sequência comum do culto, hinos, orações, testemunhos, palavra e encerramento.',
                        'questions' => [
                            [
                                'question' => 'Como costuma ser a sequência do culto na Congregação Cristã?',
                                'short_answer' => 'Em muitas comuns congregações, o culto segue uma ordem reconhecível: hino instrumental inicial, abertura pelo ancião ou cooperador, pedido de hinos pela irmandade, primeira oração, testemunhos, mais um hino, busca e leitura da Palavra, exortação, segunda oração, hino final cantado, encerramento e hino instrumental de saída. Essa sequência expressa ordem, reverência e participação da irmandade, mas detalhes podem variar conforme orientação local.',
                                'category' => 'Ordem do culto',
                                'classification' => 'tradicao_denominacional',
                                'references' => ['1 Coríntios 14:26', '1 Coríntios 14:33', '1 Coríntios 14:40'],
                            ],
                            [
                                'question' => 'Qual é o propósito da primeira oração no culto?',
                                'short_answer' => 'A primeira oração costuma ter caráter de súplica e busca da direção de Deus para o culto. Nela, a irmandade geralmente pede que Deus visite a igreja, console, atenda necessidades, prepare os corações e envie a Palavra ao servo que conduzirá a leitura e a exortação. Não deve ser entendida como fórmula obrigatória, mas como oração de dependência, reverência e comunhão.',
                                'category' => 'Oração no culto',
                                'classification' => 'tradicao_denominacional',
                                'references' => ['1 Timóteo 2:1', 'Filipenses 4:6', 'Tiago 1:5'],
                            ],
                            [
                                'question' => 'Qual é o propósito da segunda oração no culto?',
                                'short_answer' => 'A segunda oração costuma ocorrer após a Palavra e tem forte sentido de gratidão, confirmação e entrega. Nela, a igreja agradece pela Palavra recebida, pede que Deus confirme o ensino nos corações, guarde a irmandade e conduza cada um em paz. Pode também incluir pedidos, mas o tom normalmente se aproxima mais de agradecimento, reverência e consagração do que da abertura do culto.',
                                'category' => 'Oração no culto',
                                'classification' => 'tradicao_denominacional',
                                'references' => ['Colossenses 3:16-17', '1 Tessalonicenses 5:17-18', 'Judas 1:24-25'],
                            ],
                            [
                                'question' => 'Por que há hino instrumental no início e no fim do culto?',
                                'short_answer' => 'O hino instrumental inicial ajuda a preparar o ambiente de reverência antes da abertura formal do culto. O hino instrumental final costuma acompanhar a saída ou o encerramento prático, sem a mesma necessidade de participação cantada da igreja. Essa prática funciona como costume de ordem e solenidade, não como mandamento bíblico universal.',
                                'category' => 'Etiqueta de culto',
                                'classification' => 'costume_local',
                                'references' => ['Salmos 150:3-6', '1 Coríntios 14:40'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'catolica',
                'name' => 'Igreja Católica',
                'summary' => 'História, sacramentos, liturgia e práticas devocionais em uma fase futura.',
                'status' => 'Em breve',
                'review_status' => 'Pendente',
                'last_reviewed_at' => null,
                'topics' => [],
            ],
            [
                'slug' => 'assembleia-de-deus',
                'name' => 'Assembleia de Deus',
                'summary' => 'Pentecostalismo, culto, usos e costumes e organização ministerial em uma fase futura.',
                'status' => 'Em breve',
                'review_status' => 'Pendente',
                'last_reviewed_at' => null,
                'topics' => [],
            ],
        ];
    }

    private function comparisonTopics(): array
    {
        return [
            [
                'slug' => 'hinos',
                'title' => 'Pedido de hinos',
                'summary' => 'Compara como a participação musical é entendida no culto e qual o nível de orientação disponível na base.',
                'positions' => [
                    $this->curatedComparisonPosition('Congregação Cristã', 'Em muitas congregações, a pessoa fica de pé, informa o número do hino e aguarda a confirmação do ancião ou cooperador antes de se sentar.', 'Etiqueta de culto', ['1 Coríntios 14:40', 'Salmos 100:2']),
                    $this->pendingComparisonPosition('Igreja Católica'),
                    $this->pendingComparisonPosition('Assembleia de Deus'),
                ],
            ],
            [
                'slug' => 'veu',
                'title' => 'Uso do véu',
                'summary' => 'Compara se o tema está tratado como base bíblica, costume, tradição ou conteúdo ainda pendente.',
                'positions' => [
                    $this->curatedComparisonPosition('Congregação Cristã', 'A prática é associada ao ensino de 1 Coríntios 11 e entendida como reverência durante oração e culto, com variações de orientação local.', 'Base bíblica e costume', ['1 Coríntios 11:5-6', '1 Coríntios 11:13']),
                    $this->pendingComparisonPosition('Igreja Católica'),
                    $this->pendingComparisonPosition('Assembleia de Deus'),
                ],
            ],
            [
                'slug' => 'vestimenta',
                'title' => 'Vestimenta e aparência',
                'summary' => 'Compara a forma como sobriedade, apresentação e costumes locais aparecem na base curada.',
                'positions' => [
                    $this->curatedComparisonPosition('Congregação Cristã', 'Terno e orientações de aparência aparecem como tradição/costume ligado à sobriedade e reverência, não como mandamento bíblico universal.', 'Tradição denominacional e costume local', ['Romanos 12:1', '1 Timóteo 2:9', '1 Samuel 16:7']),
                    $this->pendingComparisonPosition('Igreja Católica'),
                    $this->pendingComparisonPosition('Assembleia de Deus'),
                ],
            ],
            [
                'slug' => 'ministerio',
                'title' => 'Ministério e condução do culto',
                'summary' => 'Compara papéis ministeriais e organização do culto quando há base validada.',
                'positions' => [
                    $this->curatedComparisonPosition('Congregação Cristã', 'O ancião é apresentado como figura de cuidado espiritual, condução da palavra e responsabilidades ministeriais dentro da estrutura denominacional.', 'Tradição denominacional', ['1 Pedro 5:1-3', 'Atos 20:28']),
                    $this->pendingComparisonPosition('Igreja Católica'),
                    $this->pendingComparisonPosition('Assembleia de Deus'),
                ],
            ],
            [
                'slug' => 'ordem-do-culto',
                'title' => 'Ordem do culto',
                'summary' => 'Compara como a sequência litúrgica, hinos, orações, testemunhos e Palavra aparecem na base curada.',
                'positions' => [
                    $this->curatedComparisonPosition('Congregação Cristã', 'O culto costuma seguir uma ordem com hinos, primeira oração, testemunhos, Palavra, segunda oração, hino final e encerramento, expressando reverência, participação e organização comunitária.', 'Tradição denominacional e ordem de culto', ['1 Coríntios 14:26', '1 Coríntios 14:40']),
                    $this->pendingComparisonPosition('Igreja Católica'),
                    $this->pendingComparisonPosition('Assembleia de Deus'),
                ],
            ],
        ];
    }

    private function editorialNote(string $classification): string
    {
        return match ($classification) {
            'base_biblica' => 'Resposta marcada como base bíblica por se apoiar diretamente em referências bíblicas explícitas.',
            'tradicao_denominacional' => 'Resposta marcada como tradição denominacional: explica uma prática da comunidade sem tratá-la como mandamento bíblico universal.',
            'costume_local' => 'Resposta marcada como costume local: pode variar conforme orientação da comum congregação.',
            default => 'Resposta em revisão editorial.',
        };
    }

    private function sourcesFor(array $question): array
    {
        $sources = [
            [
                'label' => 'Referências bíblicas relacionadas',
                'type' => 'base_biblica',
                'note' => implode(', ', $question['references']),
            ],
        ];

        if ($question['classification'] !== 'base_biblica') {
            $sources[] = [
                'label' => 'Curadoria denominacional',
                'type' => 'curadoria',
                'note' => 'Síntese inicial baseada em práticas recorrentes observadas em contexto congregacional. Requer validação local para casos sensíveis.',
            ];
        }

        $sources[] = [
            'label' => 'Observação pastoral',
            'type' => 'orientacao',
            'note' => 'Costumes podem variar por localidade; confirme detalhes com o ministério da comum congregação.',
        ];

        return $sources;
    }

    private function curatedComparisonPosition(string $denomination, string $stance, string $classification, array $references): array
    {
        return [
            'denomination' => $denomination,
            'status' => 'Curado',
            'classification' => $classification,
            'stance' => $stance,
            'references' => $references,
            'review_note' => 'Comparação baseada na base curada da denominação e sujeita a revisão editorial.',
        ];
    }

    private function pendingComparisonPosition(string $denomination): array
    {
        return [
            'denomination' => $denomination,
            'status' => 'Pendente',
            'classification' => 'Pendente de curadoria',
            'stance' => 'Ainda não há base revisada suficiente para comparar este tema com segurança nesta denominação.',
            'references' => [],
            'review_note' => 'Conteúdo reservado para a fase de curadoria específica desta denominação.',
        ];
    }
}
