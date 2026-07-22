import { Head, router, usePage } from '@inertiajs/react';
import { BookOpen, PenLine, Search } from 'lucide-react';
import { useMemo, useState } from 'react';

import { DashboardSidebar } from '../Components/Dashboard/Sidebar';
import { DenominationSelector } from '../Components/Doctrine/DenominationSelector';
import { DoctrineAskBox } from '../Components/Doctrine/DoctrineAskBox';
import type { DoctrineAskResult } from '../Components/Doctrine/DoctrineAskBox';
import { DoctrineAnswerPanel } from '../Components/Doctrine/DoctrineAnswerPanel';
import { DoctrineAiInsight } from '../Components/Doctrine/DoctrineAiInsight';
import type { DoctrineAiAnswer } from '../Components/Doctrine/DoctrineAiInsight';
import { DoctrineComparison } from '../Components/Doctrine/DoctrineComparison';
import { DoctrineTopicList } from '../Components/Doctrine/DoctrineTopicList';
import type { DenominationGuide, DoctrineComparisonTopic, DoctrineQuestion } from '../Components/Doctrine/types';
import type { AuthUser, DashboardSettings, DashboardStats } from '../types/dashboard';

type DoctrineGuideProps = {
    stats: DashboardStats;
    settings?: DashboardSettings;
    denominations: DenominationGuide[];
    featuredQuestions: DoctrineQuestion[];
    comparisonTopics: DoctrineComparisonTopic[];
};

type SharedProps = {
    auth?: { user?: AuthUser };
};

export default function DoctrineGuide({ stats, settings = {}, denominations, featuredQuestions, comparisonTopics }: DoctrineGuideProps) {
    const shared = usePage<SharedProps>().props;
    const firstAvailable = denominations.find((denomination) => denomination.topics.length > 0);
    const [selectedSlug, setSelectedSlug] = useState(firstAvailable?.slug ?? denominations[0]?.slug ?? '');
    const selectedDenomination = denominations.find((denomination) => denomination.slug === selectedSlug) ?? firstAvailable;
    const [query, setQuery] = useState('');
    const [askValue, setAskValue] = useState('');
    const [askResult, setAskResult] = useState<DoctrineAskResult | null>(null);
    const [askError, setAskError] = useState<string | null>(null);
    const [askProcessing, setAskProcessing] = useState(false);
    const [aiAnswer, setAiAnswer] = useState<DoctrineAiAnswer | null>(null);
    const [aiError, setAiError] = useState<string | null>(null);
    const [aiProcessing, setAiProcessing] = useState(false);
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

        if (label === 'Doutrinas') {
            return;
        }

        router.get(routes[label] ?? '/');
    }

    function selectDenomination(slug: string) {
        const denomination = denominations.find((item) => item.slug === slug);
        const firstQuestion = denomination?.topics.flatMap((topic) => topic.questions)[0] ?? null;

        setSelectedSlug(slug);
        setSelectedQuestion(firstQuestion);
        setQuery('');
        setAskValue('');
        setAskResult(null);
        setAskError(null);
        setAiAnswer(null);
        setAiError(null);
    }

    async function askDoctrineQuestion() {
        if (!selectedDenomination || askValue.trim().length < 3) {
            return;
        }

        setAskProcessing(true);
        setAskError(null);

        try {
            const search = new URLSearchParams({
                denomination: selectedDenomination.slug,
                question: askValue,
            });
            const response = await fetch(`/doutrinas-costumes/perguntar?${search.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message ?? 'Não foi possível consultar o guia agora.');
            }

            const result = data.answer as DoctrineAskResult;
            setAskResult(result);

            if (result.question) {
                setSelectedQuestion(result.question);
                setQuery('');
                setAiAnswer(null);
                setAiError(null);
            }
        } catch (error) {
            setAskError(error instanceof Error ? error.message : 'Não foi possível consultar o guia agora.');
        } finally {
            setAskProcessing(false);
        }
    }

    async function generateAiInsight() {
        if (!selectedDenomination || !selectedQuestion) {
            return;
        }

        setAiProcessing(true);
        setAiError(null);

        try {
            const response = await fetch('/doutrinas-costumes/ia', {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify({
                    denomination: selectedDenomination.slug,
                    question: askValue.trim() || selectedQuestion.question,
                }),
            });
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message ?? 'Não foi possível gerar a explicação com IA agora.');
            }

            setAiAnswer({
                text: data.answer.text,
                confidence: data.answer.confidence,
            });
        } catch (error) {
            setAiError(error instanceof Error ? error.message : 'Não foi possível gerar a explicação com IA agora.');
        } finally {
            setAiProcessing(false);
        }
    }

    return (
        <>
            <Head title="Doutrinas e Costumes" />
            <main className={`settings-shell doctrine-shell ${settings.theme === 'night' ? 'theme-night' : ''}`}>
                <DashboardSidebar stats={stats} activeLabel="Doutrinas" onNavigate={navigate} />

                <section className="settings-main doctrine-main">
                    <header className="settings-header doctrine-header">
                        <div>
                            <span>Guia denominacional</span>
                            <h1>Doutrinas e Costumes</h1>
                            <p>{shared.auth?.user?.name ?? 'Leitor'}, entenda práticas da igreja com respeito, contexto e referências.</p>
                        </div>
                        <div className="doctrine-curation-header-actions">
                            <button type="button" className="settings-back" onClick={() => router.get('/doutrinas-costumes/curadoria')}>
                                <PenLine className="h-4 w-4" />
                                Curadoria
                            </button>
                            <button type="button" className="settings-back" onClick={() => router.get('/')}>
                                <BookOpen className="h-4 w-4" />
                                Voltar para a Bíblia
                            </button>
                        </div>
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
                                {selectedDenomination.reviewStatus && (
                                    <small className="doctrine-review-line">
                                        {selectedDenomination.reviewStatus}
                                        {selectedDenomination.lastReviewedAt ? ` em ${formatReviewDate(selectedDenomination.lastReviewedAt)}` : ''}
                                    </small>
                                )}
                            </div>
                            <label className="doctrine-search">
                                <Search className="h-4 w-4" />
                                <input
                                    value={query}
                                    onChange={(event) => setQuery(event.target.value)}
                                    placeholder="Buscar por véu, hino, terno, barba..."
                                />
                            </label>
                        </section>
                    )}

                    <DoctrineAskBox
                        value={askValue}
                        result={askResult}
                        error={askError}
                        processing={askProcessing}
                        onChange={setAskValue}
                        onSubmit={askDoctrineQuestion}
                        onSelectSuggestion={(question) => {
                            setSelectedQuestion(question);
                            setAskResult(null);
                            setQuery('');
                            setAiAnswer(null);
                            setAiError(null);
                        }}
                    />

                    <DoctrineComparison topics={comparisonTopics} />

                    <section className="doctrine-content">
                        <DoctrineTopicList
                            topics={filteredTopics}
                            selectedQuestion={selectedQuestion}
                            onSelectQuestion={(question) => {
                                setSelectedQuestion(question);
                                setAiAnswer(null);
                                setAiError(null);
                            }}
                        />
                        <div className="doctrine-side-stack">
                            <DoctrineAnswerPanel question={selectedQuestion} />
                            <DoctrineAiInsight
                                answer={aiAnswer}
                                error={aiError}
                                processing={aiProcessing}
                                disabled={!selectedQuestion}
                                onGenerate={generateAiInsight}
                            />
                        </div>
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

function formatReviewDate(value: string) {
    return new Intl.DateTimeFormat('pt-BR', { dateStyle: 'short' }).format(new Date(`${value}T00:00:00`));
}
