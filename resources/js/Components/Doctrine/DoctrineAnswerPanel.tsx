import { BookOpen, Landmark, Scale } from 'lucide-react';

import type { DoctrineQuestion } from './types';

const classificationLabels: Record<string, string> = {
    base_biblica: 'Base biblica',
    tradicao_denominacional: 'Tradicao denominacional',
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
                <p>As respostas destacam o que e pratica biblica, tradicao da denominacao ou costume local.</p>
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
            </div>

            <div className="doctrine-references">
                <strong>
                    <BookOpen className="h-4 w-4" />
                    Referencias relacionadas
                </strong>
                <ul>
                    {question.references.map((reference) => (
                        <li key={reference}>{reference}</li>
                    ))}
                </ul>
            </div>

            <small>
                Costumes podem variar por localidade. Use este guia como orientacao inicial e confirme pontos sensiveis com o ministerio local.
            </small>
        </aside>
    );
}
