import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { vi } from 'vitest';

import DoctrineGuide from '../../Pages/DoctrineGuide';

const { routerGet } = vi.hoisted(() => ({
    routerGet: vi.fn(),
}));

vi.mock('@inertiajs/react', () => ({
    Head: () => null,
    router: { get: routerGet },
    usePage: () => ({
        props: {
            auth: { user: { id: 1, name: 'Adriano', email: 'adriano@example.com' } },
        },
    }),
}));

beforeAll(() => {
    document.head.innerHTML = '<meta name="csrf-token" content="csrf-test-token">';
});

const denominations = [
    {
        slug: 'congregacao-crista',
        name: 'Congregação Cristã',
        summary: 'Guia inicial para visitantes.',
        status: 'Disponível',
        reviewStatus: 'Revisão inicial',
        lastReviewedAt: '2026-07-10',
        topics: [
            {
                slug: 'hinos',
                title: 'Hinos e participação',
                description: 'Como funciona o pedido de hinos.',
                questions: [
                    {
                        question: 'Como pedir um hino durante o culto?',
                        shortAnswer: 'A pessoa fica de pé, fala o número do hino e aguarda a confirmação.',
                        category: 'Etiqueta de culto',
                        classification: 'costume_local',
                        references: ['1 Coríntios 14:40'],
                        reviewStatus: 'Revisão inicial',
                        editorialNote: 'Resposta marcada como costume local.',
                        sources: [
                            {
                                label: 'Referências bíblicas relacionadas',
                                type: 'base_biblica',
                                note: '1 Coríntios 14:40',
                            },
                            {
                                label: 'Curadoria denominacional',
                                type: 'curadoria',
                                note: 'Síntese inicial baseada em práticas recorrentes.',
                            },
                        ],
                    },
                ],
            },
            {
                slug: 'vestimenta',
                title: 'Vestimenta e aparência',
                description: 'Perguntas sobre apresentação no culto.',
                questions: [
                    {
                        question: 'Por que muitos homens usam terno?',
                        shortAnswer: 'O terno costuma expressar sobriedade e respeito no culto.',
                        category: 'Tradição denominacional',
                        classification: 'tradicao_denominacional',
                        references: ['Romanos 12:1'],
                    },
                ],
            },
        ],
    },
    {
        slug: 'catolica',
        name: 'Igreja Católica',
        summary: 'Conteudo futuro.',
        status: 'Em breve',
        topics: [],
    },
];

const comparisonTopics = [
    {
        slug: 'hinos',
        title: 'Pedido de hinos',
        summary: 'Compara a participação musical no culto.',
        positions: [
            {
                denomination: 'Congregação Cristã',
                status: 'Curado',
                classification: 'Etiqueta de culto',
                stance: 'A pessoa fica de pé, informa o número do hino e aguarda confirmação.',
                references: ['1 Coríntios 14:40'],
                reviewNote: 'Comparação baseada na base curada.',
            },
            {
                denomination: 'Igreja Católica',
                status: 'Pendente',
                classification: 'Pendente de curadoria',
                stance: 'Ainda não há base revisada suficiente para comparar este tema com segurança nesta denominação.',
                references: [],
                reviewNote: 'Conteúdo reservado para curadoria.',
            },
        ],
    },
    {
        slug: 'vestimenta',
        title: 'Vestimenta e aparência',
        summary: 'Compara costumes ligados a vestimenta.',
        positions: [
            {
                denomination: 'Congregação Cristã',
                status: 'Curado',
                classification: 'Tradição denominacional e costume local',
                stance: 'Terno e aparência aparecem como tradição/costume, não como mandamento universal.',
                references: ['Romanos 12:1'],
                reviewNote: 'Comparação baseada na base curada.',
            },
        ],
    },
];

describe('DoctrineGuide', () => {
    beforeEach(() => {
        vi.restoreAllMocks();
    });

    it('exibe guia de doutrinas e permite consultar uma pergunta curada', async () => {
        const user = userEvent.setup();

        render(
            <DoctrineGuide
                stats={{ verses: 31098 }}
                settings={{ theme: 'light' }}
                denominations={denominations}
                featuredQuestions={[denominations[0].topics[0].questions[0]]}
                comparisonTopics={comparisonTopics}
            />,
        );

        expect(screen.getByRole('heading', { name: 'Doutrinas e Costumes' })).toBeInTheDocument();
        expect(screen.getByRole('button', { name: /Congregação Cristã/i })).toHaveClass('selected');
        expect(screen.getByText('A pessoa fica de pé, fala o número do hino e aguarda a confirmação.')).toBeInTheDocument();
        expect(screen.getByText('Fontes e revisão')).toBeInTheDocument();
        expect(screen.getByText('Curadoria denominacional')).toBeInTheDocument();
        expect(screen.getByText('Comparação entre denominações')).toBeInTheDocument();
        expect(screen.getByText('Pendente de curadoria')).toBeInTheDocument();

        await user.type(screen.getByPlaceholderText('Buscar por véu, hino, terno, barba...'), 'terno');
        await user.click(screen.getByRole('button', { name: /Por que muitos homens usam terno/i }));

        expect(screen.getByText('O terno costuma expressar sobriedade e respeito no culto.')).toBeInTheDocument();
        expect(screen.getAllByText('Tradição denominacional').length).toBeGreaterThan(0);
    });

    it('navega de volta para a Bíblia pelo botão superior', async () => {
        const user = userEvent.setup();

        render(
            <DoctrineGuide
                stats={{ verses: 31098 }}
                settings={{ theme: 'light' }}
                denominations={denominations}
                featuredQuestions={[denominations[0].topics[0].questions[0]]}
                comparisonTopics={comparisonTopics}
            />,
        );

        await user.click(screen.getByRole('button', { name: 'Voltar para a Bíblia' }));

        expect(routerGet).toHaveBeenCalledWith('/');
    });

    it('consulta o assistente de dúvidas e seleciona a resposta encontrada pelo backend', async () => {
        const user = userEvent.setup();
        const fetchMock = vi.spyOn(window, 'fetch').mockResolvedValue({
            ok: true,
            json: async () => ({
                answer: {
                    question: {
                        question: 'Por que muitos homens usam terno?',
                        shortAnswer: 'O terno costuma expressar sobriedade e respeito no culto.',
                        category: 'Tradição denominacional',
                        classification: 'tradicao_denominacional',
                        references: ['Romanos 12:1'],
                    },
                    confidence: 42,
                    suggestions: [],
                },
            }),
        } as Response);

        render(
            <DoctrineGuide
                stats={{ verses: 31098 }}
                settings={{ theme: 'light' }}
                denominations={denominations}
                featuredQuestions={[denominations[0].topics[0].questions[0]]}
                comparisonTopics={comparisonTopics}
            />,
        );

        await user.type(screen.getByPlaceholderText('Ex: por que preciso fazer a barba?'), 'por que usar terno');
        await user.click(screen.getByRole('button', { name: 'Perguntar' }));

        expect(fetchMock).toHaveBeenCalledWith(
            '/doutrinas-costumes/perguntar?denomination=congregacao-crista&question=por+que+usar+terno',
            expect.objectContaining({ headers: { Accept: 'application/json' } }),
        );
        expect(await screen.findByText('O terno costuma expressar sobriedade e respeito no culto.')).toBeInTheDocument();
    });

    it('gera explicação com IA usando a base curada selecionada', async () => {
        const user = userEvent.setup();
        const fetchMock = vi.spyOn(window, 'fetch').mockResolvedValue({
            ok: true,
            json: async () => ({
                answer: {
                    text: 'Esta prática deve ser entendida como costume local e expressão de reverência.',
                    confidence: 84,
                },
            }),
        } as Response);

        render(
            <DoctrineGuide
                stats={{ verses: 31098 }}
                settings={{ theme: 'light' }}
                denominations={denominations}
                featuredQuestions={[denominations[0].topics[0].questions[0]]}
                comparisonTopics={comparisonTopics}
            />,
        );

        await user.click(screen.getByRole('button', { name: 'Gerar explicação' }));

        expect(fetchMock).toHaveBeenCalledWith(
            '/doutrinas-costumes/ia',
            expect.objectContaining({
                method: 'POST',
                headers: expect.objectContaining({ 'X-CSRF-TOKEN': 'csrf-test-token' }),
            }),
        );
        expect(await screen.findByText('Esta prática deve ser entendida como costume local e expressão de reverência.')).toBeInTheDocument();
        expect(screen.getByText('Confiança da correspondência curada: 84%')).toBeInTheDocument();
    });

    it('permite alternar o tema comparado entre denominações', async () => {
        const user = userEvent.setup();

        render(
            <DoctrineGuide
                stats={{ verses: 31098 }}
                settings={{ theme: 'light' }}
                denominations={denominations}
                featuredQuestions={[denominations[0].topics[0].questions[0]]}
                comparisonTopics={comparisonTopics}
            />,
        );

        await user.click(screen.getByRole('button', { name: 'Vestimenta e aparência' }));

        expect(screen.getByText('Compara costumes ligados a vestimenta.')).toBeInTheDocument();
        expect(screen.getByText('Terno e aparência aparecem como tradição/costume, não como mandamento universal.')).toBeInTheDocument();
    });
});
