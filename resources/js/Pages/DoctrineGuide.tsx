import { Head, router, usePage } from '@inertiajs/react';
import { BookOpen, Search } from 'lucide-react';
import { useMemo, useState } from 'react';

import { DashboardSidebar } from '../Components/Dashboard/Sidebar';
import { DenominationSelector } from '../Components/Doctrine/DenominationSelector';
import { DoctrineAnswerPanel } from '../Components/Doctrine/DoctrineAnswerPanel';
import { DoctrineTopicList } from '../Components/Doctrine/DoctrineTopicList';
import type { DenominationGuide, DoctrineQuestion } from '../Components/Doctrine/types';
import type { AuthUser, DashboardSettings, DashboardStats } from '../types/dashboard';

type DoctrineGuideProps = {
    stats: DashboardStats;
    settings?: DashboardSettings;
    denominations: DenominationGuide[];
    featuredQuestions: DoctrineQuestion[];
};

type SharedProps = {
    auth?: { user?: AuthUser };
};

export default function DoctrineGuide({ stats, settings = {}, denominations, featuredQuestions }: DoctrineGuideProps) {
    const shared = usePage<SharedProps>().props;
    const firstAvailable = denominations.find((denomination) => denomination.topics.length > 0);
    const [selectedSlug, setSelectedSlug] = useState(firstAvailable?.slug ?? denominations[0]?.slug ?? '');
    const selectedDenomination = denominations.find((denomination) => denomination.slug === selectedSlug) ?? firstAvailable;
    const [query, setQuery] = useState('');
    const [selectedQuestion, setSelectedQuestion] = useState<DoctrineQuestion | null>(featuredQuestions[0] ?? null);

    const filteredTopics = useMemo(() => {
        const topics = selectedDenomination?.topics ?? [];
        const normalizedQuery = normalize(query);

        if (!normalizedQuery) {
            return topics;
        }

        return topics
            .map((topic) => ({
                ...topic,
                questions: topic.questions.filter((question) =>
                    [
                        question.question,
                        question.shortAnswer,
                        question.category,
                        question.references.join(' '),
                    ].some((value) => normalize(value).includes(normalizedQuery)),
                ),
            }))
            .filter((topic) => topic.questions.length > 0);
    }, [query, selectedDenomination]);

    function navigate(label: string) {
        if (label === 'Doutrinas e Costumes') {
            return;
        }

        if (label === 'Diario de Cultos') {
            router.get('/diario-cultos');

            return;
        }

        if (label === 'Configuracoes') {
            router.get('/configuracoes');

            return;
        }

        router.get('/');
    }

    function selectDenomination(slug: string) {
        const denomination = denominations.find((item) => item.slug === slug);
        const firstQuestion = denomination?.topics.flatMap((topic) => topic.questions)[0] ?? null;

        setSelectedSlug(slug);
        setSelectedQuestion(firstQuestion);
        setQuery('');
    }

    return (
        <>
            <Head title="Doutrinas e Costumes" />
            <main className={`settings-shell doctrine-shell ${settings.theme === 'night' ? 'theme-night' : ''}`}>
                <DashboardSidebar stats={stats} activeLabel="Doutrinas e Costumes" onNavigate={navigate} />

                <section className="settings-main doctrine-main">
                    <header className="settings-header doctrine-header">
                        <div>
                            <span>Guia denominacional</span>
                            <h1>Doutrinas e Costumes</h1>
                            <p>{shared.auth?.user?.name ?? 'Leitor'}, entenda praticas da igreja com respeito, contexto e referencias.</p>
                        </div>
                        <button type="button" className="settings-back" onClick={() => router.get('/')}>
                            <BookOpen className="h-4 w-4" />
                            Voltar para a Biblia
                        </button>
                    </header>

                    <DenominationSelector
                        denominations={denominations}
                        selectedSlug={selectedSlug}
                        onSelect={selectDenomination}
                    />

                    {selectedDenomination && (
                        <section className="doctrine-overview">
                            <div>
                                <span>{selectedDenomination.status}</span>
                                <h2>{selectedDenomination.name}</h2>
                                <p>{selectedDenomination.summary}</p>
                            </div>
                            <label className="doctrine-search">
                                <Search className="h-4 w-4" />
                                <input
                                    value={query}
                                    onChange={(event) => setQuery(event.target.value)}
                                    placeholder="Buscar por veu, hino, terno, barba..."
                                />
                            </label>
                        </section>
                    )}

                    <section className="doctrine-content">
                        <DoctrineTopicList
                            topics={filteredTopics}
                            selectedQuestion={selectedQuestion}
                            onSelectQuestion={setSelectedQuestion}
                        />
                        <DoctrineAnswerPanel question={selectedQuestion} />
                    </section>
                </section>
            </main>
        </>
    );
}

function normalize(value: string) {
    return value
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '');
}
