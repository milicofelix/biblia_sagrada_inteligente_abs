import { Loader2, Send, Sparkles } from 'lucide-react';
import type { FormEvent } from 'react';

import type { DoctrineQuestion } from './types';

export type DoctrineAskResult = {
    question: DoctrineQuestion | null;
    confidence: number;
    suggestions: DoctrineQuestion[];
};

type DoctrineAskBoxProps = {
    value: string;
    result?: DoctrineAskResult | null;
    error?: string | null;
    processing?: boolean;
    onChange: (value: string) => void;
    onSubmit: () => void;
    onSelectSuggestion: (question: DoctrineQuestion) => void;
};

export function DoctrineAskBox({
    value,
    result,
    error,
    processing = false,
    onChange,
    onSubmit,
    onSelectSuggestion,
}: DoctrineAskBoxProps) {
    function submit(event: FormEvent<HTMLFormElement>) {
        event.preventDefault();
        onSubmit();
    }

    return (
        <section className="doctrine-ask-box" aria-label="Perguntar sobre doutrinas e costumes">
            <div>
                <span>
                    <Sparkles className="h-4 w-4" />
                    Assistente de dúvidas
                </span>
                <h2>Pergunte como quem está chegando agora</h2>
            </div>

            <form onSubmit={submit}>
                <input
                    value={value}
                    onChange={(event) => onChange(event.target.value)}
                    placeholder="Ex: por que preciso fazer a barba?"
                />
                <button type="submit" disabled={processing || value.trim().length < 3}>
                    {processing ? <Loader2 className="h-4 w-4 animate-spin" /> : <Send className="h-4 w-4" />}
                    Perguntar
                </button>
            </form>

            {error && <p className="doctrine-ask-error">{error}</p>}

            {result && !result.question && result.suggestions.length > 0 && (
                <div className="doctrine-suggestions">
                    <strong>Não encontrei uma resposta exata. Talvez seja uma destas:</strong>
                    {result.suggestions.map((suggestion) => (
                        <button key={suggestion.question} type="button" onClick={() => onSelectSuggestion(suggestion)}>
                            {suggestion.question}
                        </button>
                    ))}
                </div>
            )}
        </section>
    );
}
