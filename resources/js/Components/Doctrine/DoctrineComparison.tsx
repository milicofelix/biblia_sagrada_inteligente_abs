import { GitCompareArrows } from 'lucide-react';
import { useMemo, useState } from 'react';

import type { DoctrineComparisonTopic } from './types';

type DoctrineComparisonProps = {
    topics: DoctrineComparisonTopic[];
};

export function DoctrineComparison({ topics }: DoctrineComparisonProps) {
    const [selectedSlug, setSelectedSlug] = useState(topics[0]?.slug ?? '');
    const selectedTopic = useMemo(
        () => topics.find((topic) => topic.slug === selectedSlug) ?? topics[0],
        [selectedSlug, topics],
    );

    if (!selectedTopic) {
        return null;
    }

    return (
        <section className="doctrine-comparison" aria-label="Comparação entre denominações">
            <header>
                <span>
                    <GitCompareArrows className="h-4 w-4" />
                    Comparação entre denominações
                </span>
                <h2>{selectedTopic.title}</h2>
                <p>{selectedTopic.summary}</p>
            </header>

            <div className="doctrine-comparison-tabs" role="tablist" aria-label="Temas comparáveis">
                {topics.map((topic) => (
                    <button
                        key={topic.slug}
                        type="button"
                        className={topic.slug === selectedTopic.slug ? 'selected' : ''}
                        onClick={() => setSelectedSlug(topic.slug)}
                    >
                        {topic.title}
                    </button>
                ))}
            </div>

            <div className="doctrine-comparison-grid">
                {selectedTopic.positions.map((position) => (
                    <article key={position.denomination} className={position.status === 'Curado' ? 'is-curated' : 'is-pending'}>
                        <div>
                            <h3>{position.denomination}</h3>
                            <span>{position.status}</span>
                        </div>
                        <strong>{position.classification}</strong>
                        <p>{position.stance}</p>

                        {position.references.length > 0 && (
                            <ul>
                                {position.references.map((reference) => (
                                    <li key={reference}>{reference}</li>
                                ))}
                            </ul>
                        )}

                        <small>{position.reviewNote}</small>
                    </article>
                ))}
            </div>
        </section>
    );
}
