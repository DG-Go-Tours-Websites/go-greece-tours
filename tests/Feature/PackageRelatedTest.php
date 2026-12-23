<?php

namespace Tests\Feature;

use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageRelatedTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedContent();
    }

    public function test_package_page_shows_you_might_also_like_with_packages_of_the_same_type_only(): void
    {
        $package = Package::published()->get()->first(fn ($p) => Package::published()->where('tour_type_id', $p->tour_type_id)->where('id', '!=', $p->id)->exists());
        $this->assertNotNull($package, 'the seed has at least two packages of one type');

        $html = $this->get($package->url())->assertOk()->assertSee('You Might Also Like')->getContent();
        $section = substr($html, strpos($html, 'id="pk-more"'));
        $section = substr($section, 0, strpos($section, '</section>'));

        preg_match_all('#href="[^"]*/packages/([^"/]+)"[^>]*class="gg-card-img"#', $section, $m);
        $slugs = array_unique($m[1]);
        $this->assertGreaterThanOrEqual(1, count($slugs));
        $this->assertLessThanOrEqual(3, count($slugs));
        $this->assertNotContains($package->slug, $slugs, 'the package being viewed is not suggested');
        foreach ($slugs as $slug) {
            $this->assertSame($package->tour_type_id, Package::where('slug', $slug)->value('tour_type_id'), "{$slug} is not the same tour type");
        }
        $this->assertLessThan(strpos($html, 'id="pk-more"'), strpos($html, 'id="pk-enq"'), 'the section follows Enquire Now');
    }

    public function test_the_section_is_left_out_when_there_is_nothing_to_suggest(): void
    {
        $package = Package::published()->first();
        Package::where('id', '!=', $package->id)->where('tour_type_id', $package->tour_type_id)->update(['is_published' => false]);

        $this->get($package->url())->assertOk()->assertDontSee('You Might Also Like');
    }
}
