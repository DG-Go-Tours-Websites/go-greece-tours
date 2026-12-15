<?php

namespace App\Support;

use App\Models\Package;
use Illuminate\Support\Collection;

/**
 * The packages featured in each tour type's mega menu box (and on the tour type pages), as listed in the
 * gogreecetours.com menu. Despite the name this covers all three tour types: all('coach-tours') is the default.
 */
class CoachTrips
{
    /** tour type slug => [package slug => [label as written on the source menu, which gallery photo to show]]. */
    private const TRIPS = [
        'self-drive' => [
            'mainland-to-island-peloponnese-to-paros-adventures' => ['Ancient Mainland Greece and Paros: A 10-Day Cultural Escape', 0],
            'cyclades-santorini-amorgos-paros' => ['Three Cycladic Islands: Santorini, Amorgos and Paros Uncovered', 0],
            'discover-epirus-a-scenic-drive-journey' => ['DISCOVER EPIRUS: A SCENIC-DRIVE JOURNEY', 0],
            'peloponnese-coastal-escape-drive' => ['Peloponnese Coastlines and Historic Towns: A 12-Day Road Trip', 0],
            'the-ultimate-crete-drive-experience' => ['Crete by Car: A 10-Day Island Discovery', 0],
            'historic-greece-road-adventure' => ['Ancient Greece by Road: A 10-Day Cultural Journey', 0],
        ],
        'chauffeur-driven' => [
            'peloponnese-seaside-discovery-beaches-villages-and-heritage' => ['Peloponnese Seaside Discovery: Beaches, Villages and Heritage', 0],
            'private-journey-to-delphi-and-meteora' => ['Private Journey to Delphi and Meteora', 0],
            'ancient-mainland-greece-zakynthos-a-private-journey' => ['Ancient Mainland Greece & Zakynthos: A Private Journey', 0],
            'private-driver-journey-through-the-peloponnese-coast' => ['Private Driver Journey Through the Peloponnese Coast', 0],
            'peloponnes-to-paros-chauffeur-tour' => ['Private Greece Mainland and Island Journey: Historic Peloponnese and Paros', 0],
            'secret-cyclades-santorini-to-paros' => ['Private Aegean Island Journey: Santorini, Amorgos and Paros', 0],
        ],
        'coach-tours' => [
            'greece-from-north-to-crete-a-15-day-cultural-journeyancient-dion-and-thessaloniki' => ['Greece from North to Crete: A 15-Day Cultural Journey Ancient Dion and Thessaloniki', 0],
            'essence-of-the-greek-islands' => ['Aegean Island Discovery: Greece’s Coastal Highlights', 0],
            'greeces-ancient-treasures-athens-meteora-and-the-peloponnese' => ['Greece’s Ancient Treasures: Athens, Meteora and the Peloponnese', 0],
            'curated-greece-heritage-coasts' => ['Curated Greece: Heritage, Coastines & Islands', 0],
            'timeless-italy-and-greece' => ['TIMELESS ITALY AND GREECE', 0],
            'greek-heritage-corfu-island-escape' => ['GREEK HERITAGE & CORFU ISLAND ESCAPE', 0],
        ],
    ];

    /** One entry per trip, in order. Photo and nights are null until the package exists and is published. */
    public static function all(string $type = 'coach-tours'): Collection
    {
        $trips = self::TRIPS[$type] ?? [];
        $packages = Package::with('images')->where('is_published', true)->whereIn('slug', array_keys($trips))->get()->keyBy('slug');

        return collect($trips)->map(function (array $trip, string $slug) use ($packages) {
            $package = $packages->get($slug);
            $photos = $package?->images->sortBy('sort')->values();

            return (object) [
                'url' => route('packages.show', $slug),
                'title' => $trip[0],
                'nights' => $package?->nights,
                'photo' => ($photos?->get($trip[1]) ?? $photos?->first())?->path,
            ];
        })->values();
    }
}
