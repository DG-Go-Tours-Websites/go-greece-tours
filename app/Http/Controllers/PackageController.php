<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Support\Seo;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $types = TourType::active()->get();
        $destinations = Destination::active()->get();

        $query = Package::published()->with(['tourType', 'destination', 'images']);
        $type = $types->firstWhere('slug', $request->query('type'));
        $dest = $destinations->firstWhere('slug', $request->query('destination'));
        $type && $query->where('tour_type_id', $type->id);
        $dest && $query->listedOn($dest);

        $filtered = $type || $dest;

        return view('packages.index', [
            'page' => Page::byKey('home'), 'testimonials' => Testimonial::forPage(), 'faqs' => Faq::home()->get(), 'posts' => \App\Models\Post::published()->take(6)->get(),
            'packages' => $query->get(), 'types' => $types, 'destinations' => $destinations,
            'type' => $type, 'dest' => $dest,
            'seo' => Seo::make('Greece Tour Packages: Self Drive, Chauffeur and Coach',
                'Browse Greece tour packages for Athens, the Peloponnese, Delphi and Meteora, Epirus, the Cyclades and Crete. Filter by tour type and destination, then request a free quote.',
                ['canonical' => route('packages.index'), 'noindex' => $filtered,
                    'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Packages', 'url' => route('packages.index')]]]),
        ]);
    }

    public function show(Package $package)
    {
        abort_unless($package->is_published, 404);
        $package->load(['tourType', 'destination', 'images', 'faqs']);

        $schema = [
            '@context' => 'https://schema.org', '@type' => 'TouristTrip',
            'name' => $package->title, 'description' => $package->summary,
            'touristType' => $package->tourType->name,
            'itinerary' => ['@type' => 'ItemList', 'itemListElement' => collect($package->itinerary ?? [])->values()->map(fn ($d, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $d['title'] ?? '', 'description' => $d['body'] ?? '',
            ])->all()],
        ];
        // No Offer in the structured data: the page shows no price (price box removed, owner 2026-12-08).

        return view('packages.show', [
            'package' => $package,
            'testimonials' => \App\Models\Testimonial::forPage(), 'posts' => \App\Models\Post::published()->take(6)->get(),
            // "You Might Also Like": other published packages of the same tour type (a Self Drive page shows Self Drive trips), same main destination first.
            'related' => Package::published()->where('id', '!=', $package->id)->where('tour_type_id', $package->tour_type_id)
                ->with(['tourType', 'destination', 'images'])->get()
                ->sortBy(fn ($p) => $p->destination_id === $package->destination_id ? 0 : 1)->values()->take(3),
            'seo' => Seo::make($package->seo_title ?: $package->title, $package->meta_description ?: $package->summary, [
                'image' => $package->og_image ?: $package->coverPath(), 'noindex' => $package->noindex, 'type' => 'article',
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Packages', 'url' => route('packages.index')], ['name' => $package->title, 'url' => $package->url()]],
                'schema' => [$schema, Seo::faqSchema($package->faqs)],
            ]),
        ]);
    }
}
