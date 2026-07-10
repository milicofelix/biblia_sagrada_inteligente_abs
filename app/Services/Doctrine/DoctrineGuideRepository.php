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
                'name' => 'Congregacao Crista',
                'summary' => 'Guia inicial para visitantes e novos frequentadores entenderem costumes, reverencia e praticas do culto.',
                'status' => 'Disponivel',
                'topics' => $this->congregacaoCristaTopics(),
            ],
            [
                'slug' => 'catolica',
                'name' => 'Igreja Catolica',
                'summary' => 'Historia, sacramentos, liturgia e praticas devocionais em uma fase futura.',
                'status' => 'Em breve',
                'topics' => [],
            ],
            [
                'slug' => 'assembleia-de-deus',
                'name' => 'Assembleia de Deus',
                'summary' => 'Pentecostalismo, culto, usos e costumes e organizacao ministerial em uma fase futura.',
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
                'description' => 'Orientacoes para chegar, participar e observar o culto com tranquilidade.',
                'questions' => [
                    [
                        'question' => 'Como devo me comportar se cheguei depois do culto comecar?',
                        'shortAnswer' => 'Entre com discricao, procure um lugar sem interromper a ordem do culto e acompanhe os momentos de oracao, hinos e palavra com reverencia.',
                        'category' => 'Etiqueta de culto',
                        'classification' => 'costume_local',
                        'references' => ['1 Corintios 14:40'],
                    ],
                    [
                        'question' => 'Posso perguntar algo durante o culto?',
                        'shortAnswer' => 'Em regra, duvidas sao melhor tratadas antes ou depois do culto com alguem do ministerio ou com uma pessoa experiente da comum congregacao.',
                        'category' => 'Etiqueta de culto',
                        'classification' => 'tradicao_denominacional',
                        'references' => ['1 Corintios 14:33'],
                    ],
                ],
            ],
            [
                'slug' => 'hinos',
                'title' => 'Hinos e participacao',
                'description' => 'Como funciona o pedido de hinos e a participacao da irmandade.',
                'questions' => [
                    [
                        'question' => 'Como pedir um hino durante o culto?',
                        'shortAnswer' => 'Em muitas congregacoes, a pessoa fica de pe, fala o numero do hino e aguarda o anciao ou cooperador confirmar. Depois da confirmacao, costuma sentar-se novamente.',
                        'category' => 'Etiqueta de culto',
                        'classification' => 'costume_local',
                        'references' => ['1 Corintios 14:40', 'Salmos 100:2'],
                    ],
                    [
                        'question' => 'Por que existe tanto cuidado com a ordem dos hinos?',
                        'shortAnswer' => 'O cuidado busca preservar ordem, reverencia e unidade no culto. A musica e vista como parte do servico espiritual, nao como apresentacao individual.',
                        'category' => 'Tradicao denominacional',
                        'classification' => 'tradicao_denominacional',
                        'references' => ['Colossenses 3:16'],
                    ],
                ],
            ],
            [
                'slug' => 'veu-e-reverencia',
                'title' => 'Veu e reverencia',
                'description' => 'Orientacoes sobre uso do veu e postura durante o culto.',
                'questions' => [
                    [
                        'question' => 'Por que as mulheres usam veu?',
                        'shortAnswer' => 'A pratica e associada ao ensino de 1 Corintios 11 e a uma compreensao de reverencia durante a oracao e o culto. A forma de uso pode variar conforme orientacao local.',
                        'category' => 'Base biblica e costume',
                        'classification' => 'base_biblica',
                        'references' => ['1 Corintios 11:5-6', '1 Corintios 11:13'],
                    ],
                    [
                        'question' => 'Se o culto ja comecou, a mulher deve entrar com o veu na cabeca?',
                        'shortAnswer' => 'Em muitos lugares, orienta-se que sim, por respeito ao ambiente de culto ja iniciado. Isso funciona mais como pratica de reverencia e costume local do que como regra universal explicita.',
                        'category' => 'Etiqueta de culto',
                        'classification' => 'costume_local',
                        'references' => ['1 Corintios 14:40'],
                    ],
                ],
            ],
            [
                'slug' => 'vestimenta',
                'title' => 'Vestimenta e aparencia',
                'description' => 'Perguntas sobre terno, barba, sobriedade e apresentacao no culto.',
                'questions' => [
                    [
                        'question' => 'Por que muitos homens usam terno?',
                        'shortAnswer' => 'O terno costuma expressar sobriedade, respeito e apresentacao formal no culto. Nao ha mandamento biblico exigindo terno, mas ha uma tradicao de reverencia adotada pela comunidade.',
                        'category' => 'Tradicao denominacional',
                        'classification' => 'tradicao_denominacional',
                        'references' => ['Romanos 12:1', '1 Timoteo 2:9'],
                    ],
                    [
                        'question' => 'Por que alguns orientam homens a fazer a barba?',
                        'shortAnswer' => 'Essa orientacao costuma estar ligada a padroes de apresentacao, sobriedade e costume interno. Deve ser explicada como pratica denominacional/local, nao como mandamento biblico direto.',
                        'category' => 'Costume local',
                        'classification' => 'costume_local',
                        'references' => ['1 Samuel 16:7', '1 Corintios 10:31'],
                    ],
                ],
            ],
            [
                'slug' => 'ministerio',
                'title' => 'Ministerio e ordem do culto',
                'description' => 'Como anciaes, cooperadores e diaconos ajudam na ordem espiritual e pratica.',
                'questions' => [
                    [
                        'question' => 'Qual e o papel do anciao no culto?',
                        'shortAnswer' => 'O anciao atua no cuidado espiritual, na conducao da palavra e em responsabilidades ministeriais. A terminologia e a organizacao fazem parte da estrutura denominacional.',
                        'category' => 'Tradicao denominacional',
                        'classification' => 'tradicao_denominacional',
                        'references' => ['1 Pedro 5:1-3', 'Atos 20:28'],
                    ],
                ],
            ],
        ];
    }
}
