import type { LucideIcon } from 'lucide-react';

export type DashboardStats = {
    books?: number;
    verses?: number;
    notes?: number;
    favorites?: number;
    agentRuns?: number;
    worshipJournalEntries?: number;
    notifications?: number;
};

export type VerseResultData = {
    id: number;
    reference: string;
    text: string;
    translation?: string | null;
    book?: string | null;
    isFavorited?: boolean;
    crossReferences?: BibleCrossReference[];
    timeline?: BiblicalTimeline | null;
    latestNote?: StudyNote | null;
};

export type BiblicalTimelinePhaseSummary = {
    title: string;
    period: string;
};

export type BiblicalTimeline = {
    book: string;
    testament: string;
    chapter: number;
    verse: number;
    phase: {
        key: string;
        title: string;
        period: string;
        summary: string;
        position: number;
        total: number;
    };
    previousPhase?: BiblicalTimelinePhaseSummary | null;
    nextPhase?: BiblicalTimelinePhaseSummary | null;
};

export type BibleCrossReference = {
    id: number;
    verseId?: number | null;
    reference?: string | null;
    text?: string | null;
    translation?: string | null;
    relationship?: string | null;
    notes?: string | null;
    direction?: 'outgoing' | 'incoming' | string;
};

export type VerseFavorite = {
    id: number;
    verseId: number;
    reference?: string | null;
    text?: string | null;
    translation?: string | null;
    createdAt?: string | null;
};

export type DailyVerse = {
    id: number;
    reference: string;
    text: string;
    translation?: string | null;
};

export type ReadingPlanDay = {
    id: number;
    dayNumber: number;
    title: string;
    reference: string;
    completedAt?: string | null;
};

export type ReadingPlan = {
    id: number;
    name: string;
    description?: string | null;
    daysCount: number;
    completedDays: number;
    progressPercent: number;
    currentDay?: ReadingPlanDay | null;
    days?: ReadingPlanDay[];
};

export type StudyNote = {
    id: number;
    verseId?: number;
    reference?: string | null;
    translation?: string | null;
    title?: string | null;
    body: string;
    createdAt?: string | null;
};

export type AgentStatus = 'pending' | 'queued' | 'running' | 'completed' | 'failed' | string;

export type AiAgentRun = {
    agent: string;
    title: string;
    status: AgentStatus;
};

export type AiSection = {
    agent: string;
    title?: string;
    text?: string;
    status?: AgentStatus;
};

export type Citation = {
    reference: string;
    translation?: string | null;
};

export type AiAnswer = {
    id: number;
    question?: string;
    status?: AgentStatus;
    error?: string | null;
    sections?: AiSection[];
    agents?: AiAgentRun[];
    citations?: Citation[];
    createdAt?: string | null;
};

export type DashboardSearch = {
    term?: string;
    results?: VerseResultData[];
};

export type DashboardProps = {
    initialReference?: string;
    search?: DashboardSearch;
    stats?: DashboardStats;
    recentAnswers?: AiAnswer[];
    recentNotes?: StudyNote[];
    recentFavorites?: VerseFavorite[];
    activeReadingPlan?: ReadingPlan | null;
    dailyVerse?: DailyVerse | null;
    settings?: DashboardSettings;
    notifications?: NotificationSummary;
    auth?: {
        user: AuthUser;
    };
};

export type UserNotification = {
    id: number;
    type: string;
    title: string;
    body: string;
    actionLabel?: string | null;
    actionUrl?: string | null;
    readAt?: string | null;
    createdAt?: string | null;
};

export type NotificationSummary = {
    unreadCount: number;
    latest: UserNotification[];
};

export type PaginationMeta = {
    currentPage: number;
    lastPage: number;
    perPage: number;
    total: number;
    nextPageUrl?: string | null;
    previousPageUrl?: string | null;
};

export type PaginatedData<T> = {
    data: T[];
    meta: PaginationMeta;
};

export type DashboardSettings = {
    theme?: 'light' | 'night' | string;
    notificationsEnabled?: boolean;
};

export type AuthUser = {
    id: number;
    name: string;
    email: string;
};

export type NavigationItem = {
    label: string;
    icon: LucideIcon;
    disabled?: boolean;
};

export type AudioItem = {
    reference?: string;
    text?: string;
};

export type PodcastEpisode = {
    title: string;
    reference: string;
    description: string;
    durationLabel: string;
    items: AudioItem[];
    script: string;
    preview: string[];
};
