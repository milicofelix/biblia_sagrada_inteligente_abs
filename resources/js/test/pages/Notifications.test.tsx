import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { vi } from 'vitest';

import Notifications from '../../Pages/Notifications';

const { get, patch } = vi.hoisted(() => ({
    get: vi.fn(),
    patch: vi.fn(),
}));

vi.mock('@inertiajs/react', () => ({
    Head: () => null,
    router: { get, patch },
    usePage: () => ({
        props: {
            auth: { user: { id: 1, name: 'Adriano', email: 'adriano@example.com' } },
            flash: {},
        },
    }),
}));

describe('Notifications', () => {
    it('lista notificações e permite marcar tudo como lido', async () => {
        const user = userEvent.setup();

        render(
            <Notifications
                stats={{ verses: 31098, notifications: 1 }}
                settings={{ theme: 'light', notificationsEnabled: true }}
                summary={{ unreadCount: 1, latest: [] }}
                notifications={[
                    {
                        id: 1,
                        type: 'reading_plan',
                        title: 'Leitura de hoje disponível',
                        body: 'Dia 1: Mateus 1.',
                        actionLabel: 'Ver plano',
                        actionUrl: '/planos-leitura',
                        readAt: null,
                        createdAt: '2026-07-22T12:00:00.000Z',
                    },
                ]}
            />,
        );

        expect(screen.getByRole('heading', { name: /Notificações/i })).toBeInTheDocument();
        expect(screen.getByText('Leitura de hoje disponível')).toBeInTheDocument();

        await user.click(screen.getByRole('button', { name: 'Marcar tudo como lido' }));

        expect(patch).toHaveBeenCalledWith('/notificacoes/ler-todas', {}, { preserveScroll: true });
    });
});
