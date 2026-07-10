import { HelpCircle } from 'lucide-react';

import type { DoctrineQuestion, DoctrineTopic } from './types';

type DoctrineTopicListProps = {
    topics: DoctrineTopic[];
    selectedQuestion?: DoctrineQuestion | null;
    onSelectQuestion: (question: DoctrineQuestion) => void;
};

export function DoctrineTopicList({ topics, selectedQuestion, onSelectQuestion }: DoctrineTopicListProps) {
    return (
        <section className="doctrine-topics" aria-label="Tópicos de doutrina e costumes">
            {topics.map((topic) => (
                <article key={topic.slug} className="doctrine-topic-card">
                    <header>
                        <span>{topic.title}</span>
                        <p>{topic.description}</p>
                    </header>

                    <div className="doctrine-question-list">
                        {topic.questions.map((question) => (
                            <button
                                key={question.question}
                                type="button"
                                className={selectedQuestion?.question === question.question ? 'selected' : ''}
                                onClick={() => onSelectQuestion(question)}
                            >
                                <HelpCircle className="h-4 w-4" />
                                {question.question}
                            </button>
                        ))}
                    </div>
                </article>
            ))}
        </section>
    );
}
