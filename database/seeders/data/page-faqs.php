<?php

/*
 * Starter FAQs for each destination and travel style page, keyed by slug. Seeded by PageFaqSeeder (only for pages that
 * have no FAQs of their own yet). Written for this build (the source site has none): general travel facts only; anything
 * about what WE offer or include is marked [CONFIRM: ...] and listed in docs/reference/CONTENT_TO_CONFIRM.md. Edit in Admin > FAQs.
 */

return [
    'destinations' => [
        'athens' => [
            ['How many days do we need in Athens?', 'Two full days cover the Acropolis, the Acropolis Museum and the Plaka. A third day lets you add Cape Sounion or another day trip.'],
            ['Is Athens easy to explore on foot?', 'The historic center is compact, but pavements are uneven and the Acropolis is steep. Comfortable shoes help, and summer afternoons can be very hot.'],
            ['When is the best time to visit Athens?', 'Spring and autumn are milder than the hot summer months. [CONFIRM: best months and any seasonal tour changes]'],
        ],
        'peloponnese' => [
            ['How many days do we need in the Peloponnese?', 'A week lets you see Nafplio, Mycenae, Epidaurus and Ancient Olympia without rushing. Add more days for Monemvasia and the Mani.'],
            ['Is the Peloponnese good for a self-drive trip?', 'Yes. Distances are short and the roads link the main sights, which is why it is popular for self-drive and chauffeur-driven trips. [CONFIRM: route notes and car hire arrangements]'],
            ['Can we combine it with Athens?', 'Yes. Athens is the usual start and end point, about two hours from Nafplio by road.'],
        ],
        'delphi-meteora' => [
            ['How long do we need for Delphi and Meteora?', 'Delphi and Meteora are usually combined over two to three days, with an overnight in Arachova or near Meteora. [CONFIRM: itinerary options]'],
            ['Is there a dress code at Meteora?', 'The monasteries are active religious sites, so shoulders and knees should be covered. Opening days differ between monasteries.'],
            ['Can we visit from Athens?', 'Yes. Both are reached by road from Athens, and many itineraries start there.'],
        ],
        'epirus' => [
            ['When is the best time to visit Epirus and Zagori?', 'Spring and autumn are good for walking in the gorge and between the villages. Summer is warm in the valleys and cooler in the mountains.'],
            ['Do we need to hike in the Vikos Gorge?', 'No. There are viewpoints you can reach by road, and walks of different lengths. [CONFIRM: activities included in each tour]'],
            ['How do we get to Epirus?', 'Ioannina is the main town and is reached by road from Athens. [CONFIRM: transfers and car hire arrangements]'],
        ],
        'cyclades' => [
            ['How do we travel between the Cyclades?', 'Islands are linked by ferries and hydrofoils, and times depend on the season. [CONFIRM: ferry tickets and transfers included in each tour]'],
            ['When is the best time to visit the Cyclades?', 'Late spring and early autumn are warm with fewer crowds. Summer can be windy as well as hot.'],
            ['Can we combine islands with the mainland?', 'Yes. Several of our itineraries pair a mainland route with islands such as Paros or Santorini.'],
        ],
        'crete' => [
            ['How many days do we need in Crete?', 'Crete is large, so a week is a minimum for the west or the east. Ten days allow a loop with time at the beach. [CONFIRM: itinerary options]'],
            ['Is Crete good for a road trip?', 'Yes. A rental car or a private driver lets you reach villages, gorges and beaches that buses do not. [CONFIRM: car hire arrangements]'],
            ['How do we get to Crete?', 'By air to Heraklion or Chania, or by ferry from Athens. [CONFIRM: transfers included in each tour]'],
        ],
        'ionian-islands' => [
            ['Which Ionian islands do you visit?', 'Our itineraries include Corfu and Zakynthos, usually added to a trip on the mainland. [CONFIRM: islands available on each tour]'],
            ['Can we see Navagio Beach?', 'Navagio Beach on Zakynthos is reached by boat. [CONFIRM: boat trips included in each tour]'],
            ['When is the best time to visit?', 'Late spring to early autumn is the beach season. Spring is greenest.'],
        ],
    ],
    'travel-styles' => [
        'slow' => [
            ['What does a slow trip look like?', 'Fewer places, with at least two nights in each, and shorter travel days. [CONFIRM: minimum stays and itinerary options]'],
            ['Is it more expensive to stay longer in each place?', 'The price depends on the hotels and the number of nights. Ask for a free quote for the plan you like.'],
        ],
        'scenic' => [
            ['Which routes are the most scenic?', 'Coastal roads in the Peloponnese and Crete, the mountain roads of Epirus and the island ferries of the Cyclades. [CONFIRM: routes featured on each tour]'],
            ['Is a scenic trip suited to self drive?', 'Yes, if you enjoy driving. A chauffeur lets everyone enjoy the views. [CONFIRM: options]'],
        ],
        'luxury' => [
            ['What is included in a luxury trip?', 'A private driver and carefully chosen hotels. [CONFIRM: hotel category, vehicle and services included]'],
            ['Can the pace be adjusted?', 'Yes. Private journeys are shaped around your group.'],
        ],
        'food-wine' => [
            ['Do the tours include food and wine experiences?', 'Many itineraries include tavernas and tastings, and we can add more on request. [CONFIRM: which meals and tastings are included on each tour]'],
            ['Are special diets possible?', 'Tell us your needs when you request a quote. [CONFIRM: dietary arrangements]'],
        ],
        'cultural-heritage' => [
            ['Are guides included at the ancient sites?', 'Many packages include expert-guided excursions of ancient sites, with optional guides available on others.'],
            ['Which sites do you visit?', 'The Acropolis, Delphi, Meteora, Mycenae and Ancient Olympia feature on many itineraries. [CONFIRM: sites on each tour]'],
        ],
        'adventure' => [
            ['Do I need to be very fit?', 'Most activities are walks of different lengths. Tell us your level and we will suggest suitable options. [CONFIRM: activity levels and included activities]'],
            ['What should I pack?', 'Sturdy walking shoes, sun protection and layers for the mountains.'],
        ],
    ],
];
