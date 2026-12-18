<?php

namespace App\Support;

/**
 * Per-package counters shown on the tour-type pages (the pill on the photo and the "N customer reviews" line), copied from
 * gogreecetours.com: database/seeders/data/source/trip-badges.php. [CONFIRM: owner to confirm the numbers.]
 */
class TripBadges
{
    private static ?array $all = null;

    /** @return array{booked?: string, reviews?: int} */
    public static function for(string $slug): array
    {
        self::$all ??= (array) (@include database_path('seeders/data/source/trip-badges.php'));

        return self::$all[$slug] ?? [];
    }
}
