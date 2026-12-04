import type { SectionLink } from '@/hooks/use-section-links';

export function SectionLinks({ links }: { links: SectionLink[] }) {
    if (links.length < 2) {
        return null;
    }

    return (
        <nav aria-label="On this page" className="mb-8 flex flex-wrap gap-2">
            {links.map((link) => (
                <a key={link.id} href={`#${link.id}`} className="next-button-ghost min-h-10 px-4 py-1.5 text-lg tracking-[0.06em]">
                    {link.label}
                </a>
            ))}
        </nav>
    );
}
