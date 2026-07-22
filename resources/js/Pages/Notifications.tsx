import { Head, router, usePage } from '@inertiajs/react';
import { Bell, BookOpen, CheckCheck, Circle } from 'lucide-react';

import { DashboardSidebar } from '../Components/Dashboard/Sidebar';
import type { AuthUser, DashboardSettings, DashboardStats, NotificationSummary, UserNotification } from '../types/dashboard';
import { formatDate } from '../utils/date';

type NotificationsProps = {
    stats: DashboardStats;
    settings: DashboardSettings;
    summary: NotificationSummary;
    notifications: UserNotification[];
};

type SharedProps = {
    auth?: { user?: AuthUser };
    flash?: { status?: string | null };
};

export default function Notifications({ stats, settings, summary, notifications }: NotificationsProps) {
    const shared = usePage<SharedProps>().props;

    function navigate(label: string) {
        const routes: Record<string, string> = {
            Início: '/',
            Bíblia: '/',
            Estudos: '/',
            'Planos de Leitura': '/planos-leitura',
            'Diário de Cultos': '/diario-cultos',
            Doutrinas: '/doutrinas-costumes',
            Favoritos: '/favoritos',
            Anotações: '/anotacoes',
            Histórico: '/historico',
            Configurações: '/configuracoes',
        };

        router.get(routes[label] ?? '/');
    }

    return (
        <>
            <Head title="Notificações" />
            <main className={`settings-shell notifications-shell ${settings.theme === 'night' ? 'theme-night' : ''}`}>
                <DashboardSidebar stats={stats} activeLabel="Início" onNavigate={navigate} />

                <section className="notifications-main">
                    <header className="notifications-header">
                        <div>
                            <span>Central pessoal</span>
                            <h1>
                                <Bell className="h-7 w-7" />
                                Notificações
                            </h1>
                            <p>{shared.auth?.user?.name ?? 'Leitor'}, acompanhe lembretes do plano de leitura e avisos importantes do seu estudo.</p>
                        </div>

                        <div className="notifications-actions">
                            <button type="button" className="settings-back" onClick={() => router.get('/')}>
                                <BookOpen className="h-4 w-4" />
                                Voltar para a Bíblia
                            </button>
                            <button
                                type="button"
                                className="notifications-read-button"
                                disabled={summary.unreadCount === 0}
                                onClick={() => router.patch('/notificacoes/ler-todas', {}, { preserveScroll: true })}
                            >
                                <CheckCheck className="h-4 w-4" />
                                Marcar tudo como lido
                            </button>
                        </div>
                    </header>

                    {shared.flash?.status === 'notifications-read' && (
                        <p className="notifications-feedback">Notificações marcadas como lidas.</p>
                    )}

                    {notifications.length === 0 ? (
                        <section className="notifications-empty">
                            <Bell className="h-8 w-8" />
                            <h2>Nada por aqui ainda</h2>
                            <p>Quando houver lembretes ou avisos importantes, eles aparecerão nesta central.</p>
                        </section>
                    ) : (
                        <section className="notifications-list">
                            {notifications.map((notification) => (
                                <article key={notification.id} className={notification.readAt ? 'read' : 'unread'}>
                                    <Circle className="notification-dot h-3 w-3" />
                                    <div>
                                        <span>{formatDate(notification.createdAt)}</span>
                                        <h2>{notification.title}</h2>
                                        <p>{notification.body}</p>
                                        {notification.actionUrl && (
                                            <button type="button" onClick={() => router.get(notification.actionUrl ?? '/')}>
                                                {notification.actionLabel ?? 'Abrir'}
                                            </button>
                                        )}
                                    </div>
                                </article>
                            ))}
                        </section>
                    )}
                </section>
            </main>
        </>
    );
}
