<?php

namespace App\Services\Doctrine;

class DoctrineGuideRepository
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function denominations(): array
    {
        return [
            [
                'slug' => 'congregacao-crista',
                'name' => 'Congregação Cristã',
                'summary' => 'Guia inicial para visitantes e novos frequentadores entenderem costumes, reverência e práticas do culto.',
                'status' => 'Disponivel',
                'topics' => $this->congregacaoCristaTopics(),
            ],
            [
                'slug' => 'catolica',
                'name' => 'Igreja Catolica',
                'summary' => 'História, sacramentos, liturgia e práticas devocionais em uma fase futura.',
                'status' => 'Em breve',
                'topics' => [],
            ],
            [
                'slug' => 'assembleia-de-deus',
                'name' => 'Assembleia de Deus',
                'summary' => 'Pentecostalismo, culto, usos e costumes e organização ministerial em uma fase futura.',
                'status' => 'Em breve',
                'topics' => [],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function featuredQuestions(): array
    {
        return collect($this->congregacaoCristaTopics())
            ->flatMap(fn (array $topic): array => $topic['questions'])
            ->take(6)
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function congregacaoCristaTopics(): array
    {
        return [
            [
                'slug' => 'primeira-visita',
                'title' => 'Primeira visita',
                'description' => 'Orientações para chegar, participar e observar o culto com tranquilidade.',
                'questions' => [
                    [
                        'question' => 'Como devo me comportar se cheguei depois do culto começar?',
                        'shortAnswer' => 'Entre com discrição, procure um lugar sem interromper a ordem do culto e acompanhe os momentos de oração, hinos e palavra com reverência.',
                        'category' => 'Etiqueta de culto',
                        'classification' => 'costume_local',
                        'references' => ['1 Corintios 14:40'],
                    ],
                    [
                        'question' => 'Posso perguntar algo durante o culto?',
                        'shortAnswer' => 'Em regra, dúvidas são melhor tratadas antes ou depois do culto com alguém do ministério ou com uma pessoa experiente da comum congregação.',
                        'category' => 'Etiqueta de culto',
                        'classification' => 'tradicao_denominacional',
                        'references' => ['1 Corintios 14:33'],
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
                        'shortAnswer' => 'Em muitas congregações, a pessoa fica de pé, fala o número do hino e aguarda o ancião ou cooperador confirmar. Depois da confirmação, costuma sentar-se novamente.',
                        'category' => 'Etiqueta de culto',
                        'classification' => 'costume_local',
                        'references' => ['1 Corintios 14:40', 'Salmos 100:2'],
                    ],
                    [
                        'question' => 'Por que existe tanto cuidado com a ordem dos hinos?',
                        'shortAnswer' => 'O cuidado busca preservar ordem, reverência e unidade no culto. A música é vista como parte do serviço espiritual, não como apresentação individual.',
                        'category' => 'Tradicao denominacional',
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
                        'shortAnswer' => 'A prática é associada ao ensino de 1 Coríntios 11 e a uma compreensão de reverência durante a oração e o culto. A forma de uso pode variar conforme orientação local.',
                        'category' => 'Base bíblica e costume',
                        'classification' => 'base_biblica',
                        'references' => ['1 Corintios 11:5-6', '1 Corintios 11:13'],
                    ],
                    [
                        'question' => 'Se o culto já começou, a mulher deve entrar com o véu na cabeça?',
                        'shortAnswer' => 'Em muitos lugares, orienta-se que sim, por respeito ao ambiente de culto já iniciado. Isso funciona mais como prática de reverência e costume local do que como regra universal explícita.',
                        'category' => 'Etiqueta de culto',
                        'classification' => 'costume_local',
                        'references' => ['1 Corintios 14:40'],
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
                        'shortAnswer' => 'O terno costuma expressar sobriedade, respeito e apresentação formal no culto. Não há mandamento bíblico exigindo terno, mas há uma tradição de reverência adotada pela comunidade.',
                        'category' => 'Tradição denominacional',
                        'classification' => 'tradicao_denominacional',
                        'references' => ['Romanos 12:1', '1 Timoteo 2:9'],
                    ],
                    [
                        'question' => 'Por que alguns orientam homens a fazer a barba?',
                        'shortAnswer' => 'Essa orientação costuma estar ligada a padrões de apresentação, sobriedade e costume interno. Deve ser explicada como prática denominacional/local, não como mandamento bíblico direto.',
                        'category' => 'Costume local',
                        'classification' => 'costume_local',
                        'references' => ['1 Samuel 16:7', '1 Corintios 10:31'],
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
                        'shortAnswer' => 'O ancião atua no cuidado espiritual, na condução da palavra e em responsabilidades ministeriais. A terminologia e a organização fazem parte da estrutura denominacional.',
                        'category' => 'Tradição denominacional',
                        'classification' => 'tradicao_denominacional',
                        'references' => ['1 Pedro 5:1-3', 'Atos 20:28'],
                    ],
                ],
            ],
        ];
    }
}
