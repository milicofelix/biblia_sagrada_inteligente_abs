export type DoctrineClassification = 'base_biblica' | 'tradicao_denominacional' | 'costume_local' | string;

export type DoctrineQuestion = {
    question: string;
    shortAnswer: string;
    category: string;
    classification: DoctrineClassification;
    references: string[];
    reviewStatus?: string | null;
    editorialNote?: string | null;
    sources?: DoctrineSource[];
};

export type DoctrineSource = {
    label: string;
    type: string;
    note: string;
};

export type DoctrineTopic = {
    slug: string;
    title: string;
    description: string;
    questions: DoctrineQuestion[];
};

export type DenominationGuide = {
    slug: string;
    name: string;
    summary: string;
    status: string;
    reviewStatus?: string | null;
    lastReviewedAt?: string | null;
    topics: DoctrineTopic[];
};

export type DoctrineComparisonPosition = {
    denomination: string;
    status: string;
    classification: string;
    stance: string;
    references: string[];
    reviewNote: string;
};

export type DoctrineComparisonTopic = {
    slug: string;
    title: string;
    summary: string;
    positions: DoctrineComparisonPosition[];
};
