import { CheckCircle2, Clock3 } from 'lucide-react';

import type { DenominationGuide } from './types';

type DenominationSelectorProps = {
    denominations: DenominationGuide[];
    selectedSlug: string;
    onSelect: (slug: string) => void;
};

export function DenominationSelector({ denominations, selectedSlug, onSelect }: DenominationSelectorProps) {
    return (
        <section className="doctrine-denominations" aria-label="Denominações">
            {denominations.map((denomination) => {
                const isAvailable = denomination.topics.length > 0;
                const Icon = isAvailable ? CheckCircle2 : Clock3;

                return (
                    <button
                        key={denomination.slug}
                        type="button"
                        className={denomination.slug === selectedSlug ? 'selected' : ''}
                        onClick={() => isAvailable && onSelect(denomination.slug)}
                        disabled={!isAvailable}
                    >
                        <Icon className="h-4 w-4" />
                        <span>{denomination.name}</span>
                        <small>{denomination.status}</small>
                    </button>
                );
            })}
        </section>
    );
}
