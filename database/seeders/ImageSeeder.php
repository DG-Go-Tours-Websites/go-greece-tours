<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Page;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Imports the openly licensed photos in database/seed-images (photographer, licence and source per file in
 * credits.json, shown on /photo-credits; see docs/reference/IMAGE_CREDITS.md) and sets the home hero / share image.
 * Pages, tour types, destinations, styles and packages pick their photos by stem in CatalogSeeder.
 * `php artisan images:import-seed` (run on every deploy) imports any stem listed in credits.json that is not in the library yet.
 */
class ImageSeeder extends Seeder
{
    /** stem => alt text, read from database/seed-images/credits.json (written by scripts/source-import/make-seed-images.php). */
    public static function alts(): array
    {
        $rows = json_decode((string) (database_path('seed-images/credits.json')), true) ?: [];

        return array_column($rows, 'alt', 'slug');
    }

    public function run(): void
    {
        $dir = database_path('seed-images');
        if (! File::isDirectory($dir)) {
            return;
        }

        $svc = app(ImageService::class);
        foreach (self::alts() as $slug => $alt) {
            $file = "{$dir}/{$slug}.jpg";
            if (File::exists($file) && Media::where('original_name', "{$slug}.jpg")->doesntExist()) {
                $svc->store($file, $alt, "{$slug}.jpg");
            }
        }

        $hero = Media::where('original_name', 'ggt-hero.jpg')->first();
        $home = Page::where('key', 'home')->first();
        if ($hero && $home && empty($home->data['hero_image'])) {
            $home->update(['data' => array_merge($home->data ?? [], ['hero_image' => $hero->path]), 'og_image' => $hero->path]);
            Setting::put('default_og_image', $hero->path);
        }
    }

    /** Stored path of a seeded photo, or null when it is not imported (e.g. in tests). */
    public static function path(?string $stem): ?string
    {
        return $stem ? Media::where('original_name', "{$stem}.jpg")->value('path') : null;
    }
}
