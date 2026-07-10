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

const denominations = [
    {
        slug: 'congregacao-crista',
        name: 'Congregacao Crista',
        summary: 'Guia inicial para visitantes.',
        status: 'Disponivel',
        topics: [
            {
                slug: 'hinos',
                title: 'Hinos e participacao',
                description: 'Como funciona o pedido de hinos.',
                questions: [
                    {
                        question: 'Como pedir um hino durante o culto?',
                        shortAnswer: 'A pessoa fica de pe, fala o numero do hino e aguarda a confirmacao.',
                        category: 'Etiqueta de culto',
                        classification: 'costume_local',
                        references: ['1 Corintios 14:40'],
                    },
                ],
            },
            {
                slug: 'vestimenta',
                title: 'Vestimenta e aparencia',
                description: 'Perguntas sobre apresentacao no culto.',
                questions: [
                    {
                        question: 'Por que muitos homens usam terno?',
                        shortAnswer: 'O terno costuma expressar sobriedade e respeito no culto.',
                        category: 'Tradicao denominacional',
                        classification: 'tradicao_denominacional',
                        references: ['Romanos 12:1'],
                    },
                ],
            },
        ],
    },
    {
        slug: 'catolica',
        name: 'Igreja Catolica',
        summary: 'Conteudo futuro.',
        status: 'Em breve',
        topics: [],
    },
];

describe('DoctrineGuide', () => {
    it('exibe guia de doutrinas e permite consultar uma pergunta curada', async () => {
        const user = userEvent.setup();

        render(
            <DoctrineGuide
                stats={{ verses: 31098 }}
                settings={{ theme: 'light' }}
                denominations={denominations}
                featuredQuestions={[denominations[0].topics[0].questions[0]]}
            />,
        );

        expect(screen.getByRole('heading', { name: 'Doutrinas e Costumes' })).toBeInTheDocument();
        expect(screen.getByRole('button', { name: /Congregacao Crista/i })).toHaveClass('selected');
        expect(screen.getByText('A pessoa fica de pe, fala o numero do hino e aguarda a confirmacao.')).toBeInTheDocument();

        await user.type(screen.getByPlaceholderText('Buscar por veu, hino, terno, barba...'), 'terno');
        await user.click(screen.getByRole('button', { name: /Por que muitos homens usam terno/i }));

        expect(screen.getByText('O terno costuma expressar sobriedade e respeito no culto.')).toBeInTheDocument();
        expect(screen.getAllByText('Tradicao denominacional').length).toBeGreaterThan(0);
    });

    it('navega de volta para a Biblia pelo botao superior', async () => {
        const user = userEvent.setup();

        render(
            <DoctrineGuide
                stats={{ verses: 31098 }}
                settings={{ theme: 'light' }}
                denominations={denominations}
                featuredQuestions={[denominations[0].topics[0].questions[0]]}
            />,
        );

        await user.click(screen.getByRole('button', { name: 'Voltar para a Biblia' }));

        expect(routerGet).toHaveBeenCalledWith('/');
    });
});
