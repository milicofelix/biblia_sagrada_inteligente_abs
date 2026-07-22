import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { vi } from 'vitest';

import DoctrineCuration from '../../Pages/DoctrineCuration';

const { post, setData } = vi.hoisted(() => ({
    post: vi.fn(),
    setData: vi.fn(),
}));

vi.mock('@inertiajs/react', () => ({
    Head: () => null,
    router: { get: vi.fn() },
    usePage: () => ({
        props: {
            auth: { user: { id: 1, name: 'Adriano', email: 'adriano@example.com' } },
            flash: {},
        },
    }),
    useForm: () => ({
        data: {
            topic_id: 10,
            question: '',
            short_answer: '',
            category: '',
            classification: 'tradicao_denominacional',
            references_text: '',
            editorial_note: '',
        },
        errors: {},
        processing: false,
        setData,
        clearErrors: vi.fn(),
        post,
        patch: vi.fn(),
    }),
}));

describe('DoctrineCuration', () => {
    it('exibe perguntas curadas e envia nova pergunta', async () => {
        const user = userEvent.setup();

        render(
            <DoctrineCuration
                stats={{ verses: 31098 }}
                settings={{ theme: 'light' }}
                denominations={[
                    {
                        id: 1,
                        slug: 'congregacao-crista',
                        name: 'Congregação Cristã',
                        topics: [
                            {
                                id: 10,
                                slug: 'ordem-do-culto',
                                title: 'Ordem do culto',
                                questions: [
                                    {
                                        id: 100,
                                        topicId: 10,
                                        question: 'Qual é o propósito da primeira oração no culto?',
                                        shortAnswer: 'A primeira oração costuma ter caráter de súplica.',
                                        category: 'Oração no culto',
                                        classification: 'tradicao_denominacional',
                                        references: ['Filipenses 4:6'],
                                    },
                                ],
                            },
                        ],
                    },
                ]}
            />,
        );

        expect(screen.getByRole('heading', { name: 'Curadoria de Doutrinas' })).toBeInTheDocument();
        expect(screen.getByText('Qual é o propósito da primeira oração no culto?')).toBeInTheDocument();

        await user.click(screen.getByRole('button', { name: 'Adicionar pergunta' }));

        expect(post).toHaveBeenCalledWith('/doutrinas-costumes/curadoria/perguntas', expect.objectContaining({ preserveScroll: true }));
    });
});
