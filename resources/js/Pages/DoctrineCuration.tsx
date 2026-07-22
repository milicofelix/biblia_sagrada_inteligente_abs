import { Head, router, useForm, usePage } from '@inertiajs/react';
import { BookOpen, Check, Landmark, Plus, Save } from 'lucide-react';
import type { FormEvent } from 'react';
import { useMemo, useState } from 'react';

import { DashboardSidebar } from '../Components/Dashboard/Sidebar';
import type { AuthUser, DashboardSettings, DashboardStats } from '../types/dashboard';

type CurationQuestion = {
    id: number;
    topicId: number;
    question: string;
    shortAnswer: string;
    category: string;
    classification: 'base_biblica' | 'tradicao_denominacional' | 'costume_local';
    references: string[];
    reviewStatus?: string | null;
    editorialNote?: string | null;
};

type CurationTopic = {
    id: number;
    slug: string;
    title: string;
    questions: CurationQuestion[];
};

type CurationDenomination = {
    id: number;
    slug: string;
    name: string;
    topics: CurationTopic[];
};

type DoctrineCurationProps = {
    stats: DashboardStats;
    settings?: DashboardSettings;
    denominations: CurationDenomination[];
};

type SharedProps = {
    auth?: { user?: AuthUser };
    flash?: { status?: string | null };
};

const classificationOptions = [
    { value: 'base_biblica', label: 'Base bíblica' },
    { value: 'tradicao_denominacional', label: 'Tradição denominacional' },
    { value: 'costume_local', label: 'Costume local' },
];

export default function DoctrineCuration({ stats, settings = {}, denominations }: DoctrineCurationProps) {
    const shared = usePage<SharedProps>().props;
    const firstDenomination = denominations[0];
    const [selectedDenominationId, setSelectedDenominationId] = useState(firstDenomination?.id ?? 0);
    const selectedDenomination = denominations.find((denomination) => denomination.id === selectedDenominationId) ?? firstDenomination;
    const firstTopic = selectedDenomination?.topics[0];
    const [selectedTopicId, setSelectedTopicId] = useState(firstTopic?.id ?? 0);
    const selectedTopic = selectedDenomination?.topics.find((topic) => topic.id === selectedTopicId) ?? firstTopic;
    const [editingQuestionId, setEditingQuestionId] = useState<number | null>(null);
    const editingQuestion = selectedDenomination?.topics
        .flatMap((topic) => topic.questions)
        .find((question) => question.id === editingQuestionId) ?? null;

    const form = useForm({
        topic_id: selectedTopic?.id ?? 0,
        question: '',
        short_answer: '',
        category: '',
        classification: 'tradicao_denominacional',
        references_text: '',
        editorial_note: '',
    });

    const allQuestions = useMemo(() => selectedDenomination?.topics.flatMap((topic) => topic.questions.map((question) => ({
        ...question,
        topicTitle: topic.title,
    }))) ?? [], [selectedDenomination]);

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

    function selectDenomination(id: number) {
        const denomination = denominations.find((item) => item.id === id);
        const topic = denomination?.topics[0];

        setSelectedDenominationId(id);
        setSelectedTopicId(topic?.id ?? 0);
        startCreate(topic?.id ?? 0);
    }

    function selectTopic(id: number) {
        setSelectedTopicId(id);
        startCreate(id);
    }

    function startCreate(topicId = selectedTopic?.id ?? 0) {
        setEditingQuestionId(null);
        form.clearErrors();
        form.setData({
            topic_id: topicId,
            question: '',
            short_answer: '',
            category: '',
            classification: 'tradicao_denominacional',
            references_text: '',
            editorial_note: '',
        });
    }

    function startEdit(question: CurationQuestion) {
        setEditingQuestionId(question.id);
        setSelectedTopicId(question.topicId);
        form.clearErrors();
        form.setData({
            topic_id: question.topicId,
            question: question.question,
            short_answer: question.shortAnswer,
            category: question.category,
            classification: question.classification,
            references_text: question.references.join(', '),
            editorial_note: question.editorialNote ?? '',
        });
    }

    function submit(event: FormEvent<HTMLFormElement>) {
        event.preventDefault();

        if (editingQuestion) {
            form.patch(`/doutrinas-costumes/curadoria/perguntas/${editingQuestion.id}`, {
                preserveScroll: true,
                onSuccess: () => setEditingQuestionId(null),
            });

            return;
        }

        form.post('/doutrinas-costumes/curadoria/perguntas', {
            preserveScroll: true,
            onSuccess: () => startCreate(form.data.topic_id),
        });
    }

    return (
        <>
            <Head title="Curadoria de Doutrinas" />
            <main className={`settings-shell doctrine-curation-shell ${settings.theme === 'night' ? 'theme-night' : ''}`}>
                <DashboardSidebar stats={stats} activeLabel="Doutrinas" onNavigate={navigate} />

                <section className="settings-main doctrine-curation-main">
                    <header className="settings-header doctrine-header">
                        <div>
                            <span>Base curada</span>
                            <h1>Curadoria de Doutrinas</h1>
                            <p>{shared.auth?.user?.name ?? 'Leitor'}, revise perguntas, respostas e referências usadas pelo módulo de Doutrinas.</p>
                        </div>
                        <div className="doctrine-curation-header-actions">
                            <button type="button" className="settings-back" onClick={() => router.get('/doutrinas-costumes')}>
                                <Landmark className="h-4 w-4" />
                                Ver Doutrinas
                            </button>
                            <button type="button" className="settings-back" onClick={() => router.get('/')}>
                                <BookOpen className="h-4 w-4" />
                                Voltar para a Bíblia
                            </button>
                        </div>
                    </header>

                    {shared.flash?.status && (
                        <p className="doctrine-curation-feedback">
                            <Check className="h-4 w-4" />
                            {shared.flash.status === 'doctrine-question-created' ? 'Pergunta adicionada à base curada.' : 'Pergunta atualizada.'}
                        </p>
                    )}

                    <section className="doctrine-curation-grid">
                        <aside className="doctrine-curation-list">
                            <div className="doctrine-curation-selectors">
                                <label>
                                    <span>Denominação</span>
                                    <select value={selectedDenominationId} onChange={(event) => selectDenomination(Number(event.target.value))}>
                                        {denominations.map((denomination) => (
                                            <option key={denomination.id} value={denomination.id}>
                                                {denomination.name}
                                            </option>
                                        ))}
                                    </select>
                                </label>
                                <label>
                                    <span>Tópico</span>
                                    <select value={selectedTopicId} onChange={(event) => selectTopic(Number(event.target.value))}>
                                        {selectedDenomination?.topics.map((topic) => (
                                            <option key={topic.id} value={topic.id}>
                                                {topic.title}
                                            </option>
                                        ))}
                                    </select>
                                </label>
                            </div>

                            <button type="button" className="doctrine-curation-create" onClick={() => startCreate()}>
                                <Plus className="h-4 w-4" />
                                Nova pergunta
                            </button>

                            <div className="doctrine-curation-question-list">
                                {allQuestions.map((question) => (
                                    <button
                                        key={question.id}
                                        type="button"
                                        className={editingQuestionId === question.id ? 'selected' : ''}
                                        onClick={() => startEdit(question)}
                                    >
                                        <span>{question.topicTitle}</span>
                                        <strong>{question.question}</strong>
                                        <small>{classificationLabel(question.classification)}</small>
                                    </button>
                                ))}
                            </div>
                        </aside>

                        <form className="doctrine-curation-form" onSubmit={submit}>
                            <header>
                                <span>{editingQuestion ? 'Editar pergunta' : 'Nova pergunta'}</span>
                                <h2>{editingQuestion ? editingQuestion.question : selectedTopic?.title}</h2>
                            </header>

                            <label>
                                <span>Pergunta</span>
                                <input
                                    value={form.data.question}
                                    onChange={(event) => form.setData('question', event.target.value)}
                                    placeholder="Ex: Qual é o propósito da primeira oração no culto?"
                                />
                                {form.errors.question && <small>{form.errors.question}</small>}
                            </label>

                            <label>
                                <span>Resposta curta curada</span>
                                <textarea
                                    value={form.data.short_answer}
                                    onChange={(event) => form.setData('short_answer', event.target.value)}
                                    rows={6}
                                    placeholder="Explique com cuidado pastoral, diferenciando doutrina bíblica, tradição e costume local."
                                />
                                {form.errors.short_answer && <small>{form.errors.short_answer}</small>}
                            </label>

                            <div className="doctrine-curation-two-cols">
                                <label>
                                    <span>Categoria</span>
                                    <input
                                        value={form.data.category}
                                        onChange={(event) => form.setData('category', event.target.value)}
                                        placeholder="Oração no culto"
                                    />
                                    {form.errors.category && <small>{form.errors.category}</small>}
                                </label>

                                <label>
                                    <span>Classificação</span>
                                    <select
                                        value={form.data.classification}
                                        onChange={(event) => form.setData('classification', event.target.value)}
                                    >
                                        {classificationOptions.map((option) => (
                                            <option key={option.value} value={option.value}>
                                                {option.label}
                                            </option>
                                        ))}
                                    </select>
                                    {form.errors.classification && <small>{form.errors.classification}</small>}
                                </label>
                            </div>

                            <label>
                                <span>Referências bíblicas</span>
                                <input
                                    value={form.data.references_text}
                                    onChange={(event) => form.setData('references_text', event.target.value)}
                                    placeholder="1 Coríntios 14:40, Filipenses 4:6"
                                />
                                {form.errors.references_text && <small>{form.errors.references_text}</small>}
                            </label>

                            <label>
                                <span>Nota editorial</span>
                                <textarea
                                    value={form.data.editorial_note}
                                    onChange={(event) => form.setData('editorial_note', event.target.value)}
                                    rows={3}
                                    placeholder="Deixe vazio para usar a nota editorial automática da classificação."
                                />
                                {form.errors.editorial_note && <small>{form.errors.editorial_note}</small>}
                            </label>

                            <footer>
                                <button type="submit" disabled={form.processing}>
                                    <Save className="h-4 w-4" />
                                    {form.processing ? 'Salvando...' : editingQuestion ? 'Salvar edição' : 'Adicionar pergunta'}
                                </button>
                            </footer>
                        </form>
                    </section>
                </section>
            </main>
        </>
    );
}

function classificationLabel(value: string) {
    return classificationOptions.find((option) => option.value === value)?.label ?? value;
}
