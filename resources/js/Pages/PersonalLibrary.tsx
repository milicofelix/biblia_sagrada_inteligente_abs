import { Head, router, usePage } from '@inertiajs/react';
import { BookOpen, CalendarDays, CheckCircle2, Clock3, Library, NotebookPen, Search, Star } from 'lucide-react';
import type { LucideIcon } from 'lucide-react';
import { useMemo, useState } from 'react';

import { DashboardSidebar } from '../Components/Dashboard/Sidebar';
import type { AiAnswer, AuthUser, DashboardSettings, DashboardStats, PaginatedData, ReadingPlan, StudyNote, VerseFavorite } from '../types/dashboard';
import { formatDate } from '../utils/date';

type LibrarySection = 'favorites' | 'notes' | 'history' | 'reading-plan';

type PersonalLibraryProps = {
    section: LibrarySection;
    title: string;
    subtitle: string;
    stats: DashboardStats;
    settings: DashboardSettings;
    favorites?: PaginatedData<VerseFavorite>;
    notes?: PaginatedData<StudyNote>;
    answers?: PaginatedData<AiAnswer>;
    readingPlan?: ReadingPlan | null;
};

type SharedProps = {
    auth?: { user?: AuthUser };
};

const activeLabels: Record<LibrarySection, string> = {
    favorites: 'Favoritos',
    notes: 'Anotações',
    history: 'Histórico',
    'reading-plan': 'Planos de Leitura',
};

const sectionIcons: Record<LibrarySection, LucideIcon> = {
    favorites: Star,
    notes: NotebookPen,
    history: Clock3,
    'reading-plan': CalendarDays,
};

export default function PersonalLibrary({ section, title, subtitle, stats, settings, favorites, notes, answers, readingPlan }: PersonalLibraryProps) {
    const shared = usePage<SharedProps>().props;
    const [filter, setFilter] = useState('');
    const Icon = sectionIcons[section];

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
            <Head title={title} />
            <main className={`settings-shell library-shell ${settings.theme === 'night' ? 'theme-night' : ''}`}>
                <DashboardSidebar stats={stats} activeLabel={activeLabels[section]} onNavigate={navigate} />

                <section className="library-main">
                    <header className="library-header">
                        <div>
                            <span>Biblioteca pessoal</span>
                            <h1>
                                <Icon className="h-7 w-7" />
                                {title}
                            </h1>
                            <p>{shared.auth?.user?.name ?? 'Leitor'}, {subtitle}</p>
                        </div>
                        <button type="button" className="settings-back" onClick={() => router.get('/')}>
                            <BookOpen className="h-4 w-4" />
                            Voltar para a Bíblia
                        </button>
                    </header>

                    {section !== 'reading-plan' && (
                        <label className="library-search">
                            <Search className="h-4 w-4" />
                            <input
                                value={filter}
                                onChange={(event) => setFilter(event.target.value)}
                                placeholder="Filtrar nesta página..."
                            />
                        </label>
                    )}

                    {section === 'favorites' && <FavoritesList favorites={favorites} filter={filter} />}
                    {section === 'notes' && <NotesList notes={notes} filter={filter} />}
                    {section === 'history' && <HistoryList answers={answers} filter={filter} />}
                    {section === 'reading-plan' && <ReadingPlanDetail plan={readingPlan} />}
                </section>
            </main>
        </>
    );
}

function FavoritesList({ favorites, filter }: { favorites?: PaginatedData<VerseFavorite>; filter: string }) {
    const items = useFilteredItems(favorites?.data ?? [], filter, (item) => `${item.reference} ${item.text} ${item.translation}`);

    if (!favorites || favorites.data.length === 0) {
        return <EmptyState icon={Star} title="Nenhum favorito ainda" text="Marque uma passagem com a estrela para ela aparecer aqui." />;
    }

    return (
        <>
            <div className="library-grid">
                {items.map((favorite) => (
                    <button key={favorite.id} type="button" className="library-item-card" onClick={() => router.get(`/buscar?q=${encodeURIComponent(favorite.reference ?? '')}`)}>
                        <span>{favorite.translation ?? 'Bíblia'}</span>
                        <h2>{favorite.reference}</h2>
                        <p>{favorite.text}</p>
                        <small>{formatDate(favorite.createdAt)}</small>
                    </button>
                ))}
            </div>
            <Pagination meta={favorites.meta} />
        </>
    );
}

function NotesList({ notes, filter }: { notes?: PaginatedData<StudyNote>; filter: string }) {
    const items = useFilteredItems(notes?.data ?? [], filter, (item) => `${item.reference} ${item.title} ${item.body} ${item.translation}`);

    if (!notes || notes.data.length === 0) {
        return <EmptyState icon={NotebookPen} title="Seu caderno está vazio" text="Salve uma nota em uma passagem para construir seu caderno pessoal." />;
    }

    return (
        <>
            <div className="library-grid">
                {items.map((note) => (
                    <article key={note.id} className="library-item-card">
                        <span>{note.reference ?? 'Nota pessoal'}</span>
                        <h2>{note.title ?? 'Nota de estudo'}</h2>
                        <p>{note.body}</p>
                        <small>{formatDate(note.createdAt)}</small>
                    </article>
                ))}
            </div>
            <Pagination meta={notes.meta} />
        </>
    );
}

function HistoryList({ answers, filter }: { answers?: PaginatedData<AiAnswer>; filter: string }) {
    const items = useFilteredItems(answers?.data ?? [], filter, (item) => `${item.question} ${item.status} ${item.sections?.map((section) => section.text).join(' ')}`);

    if (!answers || answers.data.length === 0) {
        return <EmptyState icon={Clock3} title="Histórico vazio" text="Quando você perguntar aos agentes, os estudos gerados aparecerão aqui." />;
    }

    return (
        <>
            <div className="library-list">
                {items.map((answer) => (
                    <button key={answer.id} type="button" className="library-history-row" onClick={() => router.get(`/ai/respostas/${answer.id}`)}>
                        <div>
                            <span>{formatDate(answer.createdAt)}</span>
                            <h2>{answer.question}</h2>
                            <p>{answer.sections?.length ?? 0} seções geradas pelos agentes bíblicos.</p>
                        </div>
                        <strong>{statusLabel(answer.status)}</strong>
                    </button>
                ))}
            </div>
            <Pagination meta={answers.meta} />
        </>
    );
}

function ReadingPlanDetail({ plan }: { plan?: ReadingPlan | null }) {
    if (!plan) {
        return <EmptyState icon={CalendarDays} title="Nenhum plano disponível" text="Importe uma Bíblia para montar o plano do Novo Testamento." />;
    }

    return (
        <div className="reading-plan-detail">
            <section className="reading-plan-summary">
                <div>
                    <span>Plano ativo</span>
                    <h2>{plan.name}</h2>
                    <p>{plan.description}</p>
                </div>
                <strong>{plan.progressPercent}%</strong>
                <div className="progress-track">
                    <span style={{ width: `${plan.progressPercent}%` }} />
                </div>
                <small>{plan.completedDays} de {plan.daysCount} dias concluídos</small>
            </section>

            <section className="reading-days-grid">
                {(plan.days ?? []).map((day) => (
                    <button key={day.id} type="button" className={day.completedAt ? 'completed' : ''} onClick={() => router.get(`/buscar?q=${encodeURIComponent(day.reference)}`)}>
                        <span>Dia {day.dayNumber}</span>
                        <h3>{day.title}</h3>
                        <p>{day.reference}</p>
                        {day.completedAt && (
                            <small>
                                <CheckCircle2 className="h-4 w-4" />
                                Concluído
                            </small>
                        )}
                    </button>
                ))}
            </section>
        </div>
    );
}

function Pagination({ meta }: { meta: PaginatedData<unknown>['meta'] }) {
    if (meta.lastPage <= 1) {
        return null;
    }

    return (
        <nav className="library-pagination" aria-label="Paginação">
            <button type="button" disabled={!meta.previousPageUrl} onClick={() => meta.previousPageUrl && router.get(meta.previousPageUrl)}>
                Anterior
            </button>
            <span>Página {meta.currentPage} de {meta.lastPage}</span>
            <button type="button" disabled={!meta.nextPageUrl} onClick={() => meta.nextPageUrl && router.get(meta.nextPageUrl)}>
                Próxima
            </button>
        </nav>
    );
}

function EmptyState({ icon: Icon, title, text }: { icon: LucideIcon; title: string; text: string }) {
    return (
        <div className="library-empty">
            <Icon className="h-7 w-7" />
            <h2>{title}</h2>
            <p>{text}</p>
        </div>
    );
}

function useFilteredItems<T>(items: T[], filter: string, getText: (item: T) => string) {
    return useMemo(() => {
        const normalizedFilter = filter.trim().toLowerCase();

        if (!normalizedFilter) {
            return items;
        }

        return items.filter((item) => getText(item).toLowerCase().includes(normalizedFilter));
    }, [filter, getText, items]);
}

function statusLabel(status?: string) {
    return ({
        queued: 'Na fila',
        running: 'Em andamento',
        completed: 'Concluído',
        failed: 'Falhou',
        pending: 'Pendente',
    } as Record<string, string>)[status ?? ''] ?? 'Registrado';
}
