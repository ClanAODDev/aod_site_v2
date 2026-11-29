<?php

declare(strict_types=1);

namespace App\Support;

use Facades\App\Repositories\AOD\DivisionRepository;
use Illuminate\Support\Str;

class OnSiteDivisions
{
    public const CACHE_KEY = 'aod_divisions';

    public static function get(): array
    {
        return TrackerCache::remember(self::CACHE_KEY, fn () => self::fetch()) ?? [];
    }

    /**
     * The API returns divisions keyed by id rather than as a sequential list, and
     * array_filter() preserves those keys. usort() re-indexes them while sorting
     * by name, so this serializes as a JSON array (the Inertia `divisions` prop is
     * typed as one), not an object.
     */
    private static function fetch(): array
    {
        if (! $divisions = DivisionRepository::all()->throw()->json('data')) {
            return [];
        }

        $onSite = array_filter($divisions, fn ($division) => isset($division['show_on_site']) && $division['show_on_site'] !== false);

        $onSite = array_map(
            fn ($division) => [
                'name' => $division['name'],
                'slug' => $division['slug'] ?? null,
                'icon' => $division['icon'] ?? null,
                'members_count' => $division['members_count'] ?? null,
                'href' => route('division.show', Str::slug($division['name'])),
            ],
            $onSite
        );

        usort($onSite, fn (array $a, array $b) => strnatcasecmp($a['name'], $b['name']));

        return $onSite;
    }
}
