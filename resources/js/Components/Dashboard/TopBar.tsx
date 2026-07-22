import type { FormEvent } from 'react';

import { router } from '@inertiajs/react';
import { Bell, LogOut, Moon, Search, UserRound } from 'lucide-react';
import type { LucideIcon } from 'lucide-react';

import type { AuthUser } from '../../types/dashboard';
import type { NotificationSummary } from '../../types/dashboard';

type TopBarProps = {
    reference: string;
    user?: AuthUser;
    onReferenceChange: (reference: string) => void;
    onSubmit: (event: FormEvent<HTMLFormElement>) => void;
    onReadingMode?: () => void;
    notifications?: NotificationSummary;
};

export function TopBar({ reference, user, onReferenceChange, onSubmit, onReadingMode, notifications }: TopBarProps) {
    const unreadCount = notifications?.unreadCount ?? 0;

    return (
        <header className="bible-topbar">
            <form onSubmit={onSubmit} className="top-search">
                <Search className="h-4 w-4" />
                <input
                    value={reference}
                    onChange={(event) => onReferenceChange(event.target.value)}
                    placeholder="Buscar por palavra-chave, versiculo ou tema..."
                />
                <kbd>Ctrl K</kbd>
                <button type="submit">Buscar</button>
            </form>

            <div className="top-actions">
                <TopIconButton label="Modo leitura" icon={Moon} onClick={onReadingMode} />
                <TopIconButton label="Notificações" icon={Bell} onClick={() => router.get('/notificacoes')} badge={unreadCount} />
                <div className="profile-chip">
                    <div className="profile-avatar">
                        <UserRound className="h-4 w-4" />
                    </div>
                    <div>
                        <strong>{user?.name ?? 'Leitor'}</strong>
                        <span>{user?.email ?? 'Conta pessoal'}</span>
                    </div>
                </div>
                <TopIconButton label="Sair" icon={LogOut} onClick={() => router.post('/logout')} />
            </div>
        </header>
    );
}

function TopIconButton({
    label,
    icon: Icon,
    onClick,
    disabled = false,
    badge = 0,
}: {
    label: string;
    icon: LucideIcon;
    onClick?: () => void;
    disabled?: boolean;
    badge?: number;
}) {
    return (
        <button
            type="button"
            className="top-icon-button"
            aria-label={label}
            onClick={onClick}
            disabled={disabled}
            title={disabled ? 'Em breve' : undefined}
        >
            <Icon className="h-4 w-4" />
            {badge > 0 && <span className="top-icon-badge">{badge > 9 ? '9+' : badge}</span>}
        </button>
    );
}
