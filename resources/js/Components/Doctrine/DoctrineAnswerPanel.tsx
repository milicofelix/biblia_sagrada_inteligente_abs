import { BookOpen, ClipboardCheck, Landmark, Scale } from 'lucide-react';

import type { DoctrineQuestion } from './types';

const classificationLabels: Record<string, string> = {
    base_biblica: 'Base bíblica',
    tradicao_denominacional: 'Tradição denominacional',
    costume_local: 'Costume local',
};

type DoctrineAnswerPanelProps = {
    question?: DoctrineQuestion | null;
};

export function DoctrineAnswerPanel({ question }: DoctrineAnswerPanelProps) {
    if (!question) {
        return (
            <aside className="doctrine-answer-panel is-empty">
                <Landmark className="h-8 w-8" />
                <h2>Escolha uma pergunta</h2>
                <p>As respostas destacam o que é prática bíblica, tradição da denominação ou costume local.</p>
            </aside>
        );
    }

    return (
        <aside className="doctrine-answer-panel">
            <span className="doctrine-answer-category">
                <Scale className="h-4 w-4" />
                {question.category}
            </span>

            <h2>{question.question}</h2>
            <p>{question.shortAnswer}</p>

            <div className="doctrine-answer-meta">
                <span>{classificationLabels[question.classification] ?? question.classification}</span>
                {question.reviewStatus && <span>{question.reviewStatus}</span>}
            </div>

            <div className="doctrine-references">
                <strong>
                    <BookOpen className="h-4 w-4" />
                    Referências relacionadas
                </strong>
                <ul>
                    {question.references.map((reference) => (
                        <li key={reference}>{reference}</li>
                    ))}
                </ul>
            </div>

            {(question.editorialNote || question.sources?.length) && (
                <div className="doctrine-editorial">
                    <strong>
                        <ClipboardCheck className="h-4 w-4" />
                        Fontes e revisão
                    </strong>

                    {question.editorialNote && <p>{question.editorialNote}</p>}

                    {question.sources && question.sources.length > 0 && (
                        <ul>
                            {question.sources.map((source) => (
                                <li key={`${source.type}-${source.label}`}>
                                    <span>{source.label}</span>
                                    <small>{source.note}</small>
                                </li>
                            ))}
                        </ul>
                    )}
                </div>
            )}

            <small>
                Costumes podem variar por localidade. Use este guia como orientação inicial e confirme pontos sensíveis com o ministério local.
            </small>
        </aside>
    );
}
