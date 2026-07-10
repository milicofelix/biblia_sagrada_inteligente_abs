import { Loader2, Sparkles } from 'lucide-react';

export type DoctrineAiAnswer = {
    text: string;
    confidence: number;
};

type DoctrineAiInsightProps = {
    answer?: DoctrineAiAnswer | null;
    error?: string | null;
    processing?: boolean;
    disabled?: boolean;
    onGenerate: () => void;
};

export function DoctrineAiInsight({ answer, error, processing = false, disabled = false, onGenerate }: DoctrineAiInsightProps) {
    return (
        <section className="doctrine-ai-insight" aria-label="Explicação com IA baseada na curadoria">
            <header>
                <span>
                    <Sparkles className="h-4 w-4" />
                    IA com base validada
                </span>
                <button type="button" onClick={onGenerate} disabled={disabled || processing}>
                    {processing ? <Loader2 className="h-4 w-4 animate-spin" /> : <Sparkles className="h-4 w-4" />}
                    Gerar explicação
                </button>
            </header>

            {error && <p className="doctrine-ai-error">{error}</p>}

            {answer ? (
                <div className="doctrine-ai-answer">
                    {answer.text.split(/\n{2,}/).map((paragraph) => (
                        <p key={paragraph}>{paragraph}</p>
                    ))}
                    <small>Confiança da correspondência curada: {answer.confidence}%</small>
                </div>
            ) : (
                <p className="doctrine-ai-placeholder">
                    A explicação usa somente a resposta curada, referências e notas editoriais exibidas nesta tela.
                </p>
            )}
        </section>
    );
}
