export type DoctrineClassification = 'base_biblica' | 'tradicao_denominacional' | 'costume_local' | string;

export type DoctrineQuestion = {
    question: string;
    shortAnswer: string;
    category: string;
    classification: DoctrineClassification;
    references: string[];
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
    topics: DoctrineTopic[];
};
