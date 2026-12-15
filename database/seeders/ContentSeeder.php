<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Starter general FAQs, the first questions of gogreecetours.com/frequently-asked-questions. `php artisan source:import`
 * replaces them with the full list (22 questions). Testimonials, team and travel guides come only from source:import.
 * Safe to run again.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Faq::whereNull('package_id')->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id')->exists()) {
            return;
        }

        $faqs = [
            ['Who is GoGreeceTours for?', 'We cater to travelers who want a well-planned, stress-free way to experience Greece, perfectly suited for couples, friends, and small groups looking for comfort and cultural discovery.'],
            ['What types of tours do you offer in Greece?', 'We offer self-drive, chauffeur-driven, and premium coach tours, along with fully custom itineraries across the mainland and islands.'],
            ['Why should I book with GoGreeceTours?', 'We combine expert planning, deep local insight, and seamless logistics to deliver authentic Mediterranean experiences without the hassle.'],
            ['How do I book a tour?', 'You can request a quote online, and a dedicated travel advisor will guide you through the seamless booking process.'],
            ['Can I customize my Greek itinerary?', 'Absolutely. Many of our tours can be tailored to suit your specific pace, interests, and travel style.'],
        ];
        foreach ($faqs as $i => [$q, $a]) {
            Faq::create(['question' => $q, 'answer' => '<p>'.e($a).'</p>', 'sort' => $i + 1]);
        }
    }
}
