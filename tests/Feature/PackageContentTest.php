<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourType;
use App\Models\TravelStyle;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The copied Greece catalogue (source:import + database/seeders/data/greece.php) is complete. */
class PackageContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalogue_has_the_tour_types_destinations_styles_and_sample_packages(): void
    {
        $this->seedContent();

        $this->assertSame(['self-drive', 'chauffeur-driven', 'coach-tours'], TourType::orderBy('sort')->pluck('slug')->all());
        $this->assertSame(['athens', 'peloponnese', 'delphi-meteora', 'epirus', 'cyclades', 'crete', 'ionian-islands'], Destination::orderBy('sort')->pluck('slug')->all());
        $this->assertSame(6, TravelStyle::count());
        $this->assertGreaterThanOrEqual(30, Package::count());

        foreach (Package::all() as $p) {            $this->assertNotEmpty($p->itinerary, $p->slug);
            $this->assertNotEmpty($p->inclusions);
            $this->assertNotEmpty($p->travelStyles, $p->slug);
            $this->assertNull($p->rating, 'never invent ratings');
            $this->assertStringNotContainsStringIgnoringCase('scotland', json_encode($p->toArray()));
        }
    }

    public function test_package_page_shows_overview_highlights_itinerary_and_inclusions(): void
    {
        $this->seedContent();
        $p = Package::where('slug', 'cyclades-santorini-amorgos-paros')->firstOrFail();

        $this->get($p->url())->assertOk()->assertSee($p->title)->assertSee('Arrival in Santorini')->assertSee('Rental car');
    }

    public function test_reseeding_never_overwrites_admin_edits(): void
    {
        $this->seedContent();
        $p = Package::firstOrFail();
        $p->update(['title' => 'Edited in the admin']);

        $this->seed(CatalogSeeder::class);
        $this->assertSame('Edited in the admin', $p->fresh()->title);
    }
}
