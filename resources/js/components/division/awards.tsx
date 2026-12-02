import type { CSSProperties } from 'react';

export interface DivisionAward {
    name: string;
    image: string | null;
    rarity: string;
    rarityLabel: string;
    recipients: number;
    tiers: number | null;
}

function recipientsLabel(award: DivisionAward): string {
    const members = `${award.recipients.toLocaleString()} ${award.recipients === 1 ? 'member' : 'members'}`;

    return award.tiers ? `${award.tiers} tiers · ${members}` : members;
}

export function DivisionAwards({ awards }: { awards: DivisionAward[] }) {
    return (
        <ul className="grid gap-3 sm:grid-cols-2">
            {awards.map((award) => (
                <li key={award.name} className="next-award" style={{ '--award-color': `var(--rarity-${award.rarity})` } as CSSProperties}>
                    {award.image && <img src={award.image} alt="" loading="lazy" className="next-award-image" />}
                    <div className="min-w-0">
                        <div className="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <h3 className="font-semibold text-foreground">{award.name}</h3>
                            <span className="next-award-rarity">{award.rarityLabel}</span>
                        </div>
                        <p className="mt-1 text-xs text-dim-foreground">{recipientsLabel(award)}</p>
                    </div>
                </li>
            ))}
        </ul>
    );
}
