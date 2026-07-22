import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { vi } from 'vitest';

import PersonalLibrary from '../../Pages/PersonalLibrary';

const { get } = vi.hoisted(() => ({
    get: vi.fn(),
}));

vi.mock('@inertiajs/react', () => ({
    Head: () => null,
    router: { get },
    usePage: () => ({
        props: {
            auth: { user: { id: 1, name: 'Adriano', email: 'adriano@example.com' } },
        },
    }),
}));

const meta = {
    currentPage: 1,
    lastPage: 1,
    perPage: 12,
    total: 1,
    nextPageUrl: null,
    previousPageUrl: null,
};

describe('PersonalLibrary', () => {
    it('exibe uma página completa de favoritos com filtro local', async () => {
        const user = userEvent.setup();

        render(
            <PersonalLibrary
                section="favorites"
                title="Favoritos"
                subtitle="Todos os versículos separados."
                stats={{ verses: 31098, favorites: 1 }}
                settings={{ theme: 'light', notificationsEnabled: true }}
                favorites={{
                    meta,
                    data: [
                        {
                            id: 1,
                            verseId: 10,
                            reference: 'Joao 3:16',
                            text: 'Porque Deus amou o mundo...',
                            translation: 'ARC',
                            createdAt: '2026-06-01T12:00:00.000Z',
                        },
                    ],
                }}
            />,
        );

        expect(screen.getByRole('heading', { name: /Favoritos/i })).toBeInTheDocument();
        expect(screen.getByRole('heading', { name: 'Joao 3:16' })).toBeInTheDocument();

        await user.type(screen.getByPlaceholderText('Filtrar nesta página...'), 'mundo');

        expect(screen.getByText('Porque Deus amou o mundo...')).toBeInTheDocument();
    });

    it('exibe o plano de leitura com os dias do plano', () => {
        render(
            <PersonalLibrary
                section="reading-plan"
                title="Plano de Leitura"
                subtitle="Acompanhe cada dia."
                stats={{ verses: 31098 }}
                settings={{ theme: 'light', notificationsEnabled: true }}
                readingPlan={{
                    id: 1,
                    name: 'Novo Testamento em 90 dias',
                    description: 'Leitura guiada.',
                    daysCount: 90,
                    completedDays: 1,
                    progressPercent: 1,
                    currentDay: {
                        id: 2,
                        dayNumber: 2,
                        title: 'Joao 2',
                        reference: 'Joao 2',
                    },
                    days: [
                        {
                            id: 1,
                            dayNumber: 1,
                            title: 'Joao 1',
                            reference: 'Joao 1',
                            completedAt: '2026-06-01T12:00:00.000Z',
                        },
                    ],
                }}
            />,
        );

        expect(screen.getByText('Novo Testamento em 90 dias')).toBeInTheDocument();
        expect(screen.getByText('Dia 1')).toBeInTheDocument();
        expect(screen.getByText('Concluído')).toBeInTheDocument();
    });
});
