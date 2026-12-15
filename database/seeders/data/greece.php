<?php

/*
 * Catalogue skeleton for Go Greece Tours: the three tour types (as on gogreecetours.com), the destinations the copied packages
 * visit and the travel styles. The packages themselves come from `php artisan source:import` (packages.json), so there are no
 * SAMPLE packages here. Destination and style texts are general descriptions written for this build (the source site has no
 * such pages): [CONFIRM] anything that depends on what Go Greece Tours includes. Listed in docs/reference/CONTENT_TO_CONFIRM.md.
 * Photos are linked by stem (database/seed-images/{stem}.jpg).
 */

return [
    // slug => [name, icon, summary, description, "what to expect" (one per line), inclusions (one per line), photo stem]
    'tour_types' => [
        'self-drive' => [
            'Self Drive', 'car',
            'Explore Greece at your own pace with a rental car, a carefully crafted itinerary and 24/7 support.',
            'Explore Greece at your own pace with our self-drive tours. Discover scenic coastal roads, ancient ruins, and traditional villages. With a comfortable rental car, a carefully crafted itinerary, and 24/7 support, you’ll enjoy total flexibility and peace of mind.',
            "A comfortable rental car\nA carefully crafted itinerary\nPre-booked, comfortable accommodations\n24/7 support",
            "Rental Car\nFlexible Pace\n3-4 Star Hotels\nCurated Activities",
            'type-self-drive',
        ],
        'chauffeur-driven' => [
            'Chauffeur Driven', 'diamond',
            'Sit back and savor Greece with a professional, English-speaking local driver and a personalized itinerary.',
            'Sit back, relax, and enjoy Greece’s breathtaking coastlines and ancient wonders without the stress of navigating unfamiliar roads. Our chauffeur-driven tours feature a professional, English-speaking local driver who knows the most scenic routes, historic hidden gems, and authentic cultural highlights. With luxury air-conditioned vehicles, 24/7 support, and personalized itineraries, this is the ultimate way to explore the Mediterranean in comfort.',
            "A professional, English-speaking local driver\nLuxury air-conditioned vehicles\nA personalized itinerary\n24/7 support",
            "Private Chauffeur\nFlexible Pace\n3-4 Star Hotels\nCurated Activities",
            'type-chauffeur',
        ],
        'coach-tours' => [
            'Coach Tours', 'bus',
            'A guided Greek journey in total comfort: we handle the driving while you relax and take in the sights.',
            'Experience Greece with ease. Our coach tours offer the perfect blend of comfort, convenience, and cultural discovery. Sit back and relax in our modern coaches while expert guides share Greece’s ancient wonders and stunning Mediterranean scenery.',
            "Modern, air-conditioned coaches\nExpert guides\nPre-booked accommodations\n24/7 support",
            "Guided Coach Travel\nExpert Guides\n3-4 Star Hotels\nCurated Activities",
            'type-coach',
        ],
    ],

    // slug => [name, tagline, summary, description, highlight places ("Name: note", one per line), photo stem]
    'destinations' => [
        'athens' => ['Athens', 'The Acropolis and the birthplace of democracy',
            'Greece’s capital, with the Acropolis above a city of museums, markets and neighborhood tavernas.',
            'Athens is where most Greek journeys begin and end. The Acropolis and the Parthenon dominate the skyline, the Plaka and Monastiraki fill the streets below with shops and cafes, and the coast at Cape Sounion is a short drive away.',
            "Acropolis and the Parthenon: the symbol of ancient Greece\nThe Acropolis Museum: finds from the sacred rock\nPlaka: the old neighborhood below the Acropolis\nCape Sounion: the Temple of Poseidon above the sea\nAthens Riviera: beaches and harbors along the Saronic Gulf",
            'dest-athens'],
        'peloponnese' => ['Peloponnese', 'Ancient sites, seaside towns and mountain villages',
            'A peninsula of ancient sites, medieval towns, long beaches and mountain villages.',
            'The Peloponnese holds Mycenae, Epidaurus and Ancient Olympia, the harbor town of Nafplio, the castle town of Monemvasia and the wild peninsula of the Mani. Drives are short and scenic, which makes it a favorite region for self-drive and chauffeur-driven journeys.',
            "Nafplio: the Venetian harbor town\nMycenae: the citadel of Agamemnon\nEpidaurus: the ancient theatre\nAncient Olympia: the birthplace of the Olympic Games\nMonemvasia: the medieval castle town on a rock\nMani: stone tower villages and rugged coast",
            'dest-peloponnese'],
        'delphi-meteora' => ['Delphi & Meteora', 'Sacred sites and monasteries on the rocks',
            'Central Greece: the sanctuary of Apollo at Delphi and the monasteries of Meteora.',
            'Central Greece combines two UNESCO World Heritage experiences: Delphi, the ancient center of the world on the slopes of Mount Parnassus, and Meteora, where monasteries stand on towering rock pillars. Arachova and Thermopylae lie on the route between them.',
            "Delphi: the Sanctuary of Apollo and the museum\nArachova: the mountain village on Mount Parnassus\nMeteora: the monasteries on the rock pillars\nThermopylae: the monument to Leonidas",
            'dest-delphi-meteora'],
        'epirus' => ['Epirus & Zagori', 'Stone villages, gorges and mountain landscapes',
            'The mountains of northwest Greece: stone villages, arched bridges and the Vikos Gorge.',
            'Epirus is a region of Pindus mountain scenery, lakeside Ioannina and the Zagorochoria, a group of traditional stone villages linked by old arched bridges. The Vikos Gorge is one of the deepest in the world, with viewpoints and walking paths above the river.',
            "Ioannina: the lakeside city and castle\nMetsovo: the mountain town known for crafts\nZagorochoria: the traditional stone villages\nVikos Gorge: the viewpoints over the canyon\nPapigo: the alpine village below the Astraka peaks",
            'dest-epirus'],
        'cyclades' => ['Cyclades Islands', 'Whitewashed villages above the Aegean',
            'Santorini, Paros, Amorgos and Mykonos: the island group of white villages, blue domes and the Aegean.',
            'The Cyclades are the Greek islands of postcards: whitewashed villages, windmills, small harbors and clear water. Itineraries range from famous Santorini and Mykonos to quieter Paros, Antiparos and Amorgos, reached by ferry or hydrofoil.',
            "Santorini: the caldera, Fira and Oia\nParos: Naoussa, Lefkes and the beaches\nAmorgos: the monastery of Panagia Chozoviotissa\nMykonos: the windmills and Little Venice\nAntiparos: the cave and the southern coast",
            'dest-cyclades'],
        'crete' => ['Crete', 'Greece’s largest island',
            'The largest Greek island: Minoan history, mountain villages, gorges and long coastlines.',
            'Crete is large enough for a trip of its own, with the Minoan palace of Knossos, the old Venetian harbors of Chania and Rethymno, mountain villages and a long coast of beaches. It suits a road trip or a private driver.',
            "Knossos: the Minoan palace\nChania: the Venetian harbor and old town\nRethymno: the old town and fortress\nHeraklion: the archaeological museum\nElafonisi: the pink-sand beach",
            'dest-crete'],
        'ionian-islands' => ['Ionian Islands', 'Green islands on the Ionian Sea',
            'Corfu, Zakynthos and the western islands, greener than the Aegean and known for their beaches.',
            'The Ionian Islands lie off Greece’s west coast. Corfu has a UNESCO-listed old town, and Zakynthos is known for Navagio Beach. Several of our itineraries add an Ionian island to a trip on the mainland.',
            "Corfu: the old town and the Venetian fortresses\nZakynthos: Navagio Beach and the blue caves\nKefalonia: the bays and caves\nLefkada: the beaches of the southwest coast",
            'dest-ionian'],
    ],

    // slug => [name, tagline, summary, "what to expect", photo stem]
    'styles' => [
        'slow' => ['Slow', 'Unhurried journeys',
            'Fewer stops and longer stays: settle into an island village or a mountain town and leave time for the unplanned.',
            "Two or more nights in each place\nShort, easy travel days\nTime for walks, cafes and harbors\nQuiet islands and small towns", 'style-slow'],
        'scenic' => ['Scenic', 'Coasts, islands and mountain roads',
            'Coastal roads, island ferries and mountain passes, with time to stop at the viewpoints.',
            "Coastal and mountain drives\nIsland-hopping by ferry or hydrofoil\nPhoto stops along the route\nSunset viewpoints", 'style-scenic'],
        'luxury' => ['Luxury', 'Comfort with a private driver',
            'Private chauffeur journeys with carefully chosen stays and nothing left to chance.',
            "A private driver and vehicle\nHand-picked hotels\nA personalized pace\nAirport and port assistance", 'style-luxury'],
        'food-wine' => ['Food & Wine', 'Tavernas, vineyards and local flavors',
            'Village tavernas, island vineyards, local cheeses and tsipouro: Greece through what is on the table.',
            "Local tavernas and markets\nWine tasting on the islands\nRegional specialties in each place\nTraditional village stops", 'style-food-wine'],
        'cultural-heritage' => ['Cultural & Heritage', 'Ancient sites and living traditions',
            'Archaeological sites, museums, monasteries and old towns across the mainland and the islands.',
            "Archaeological sites and museums\nMonasteries and old towns\nUNESCO World Heritage sites\nLocal guides at key sites", 'style-cultural-heritage'],
        'adventure' => ['Adventure', 'Gorges, trails and the outdoors',
            'Walking trails, gorges, caves and boat trips for travelers who like to be active.',
            "Hikes and viewpoints\nGorges and mountain villages\nBoat trips and beaches\nOptional guided activities", 'style-adventure'],
    ],

    'hl' => [],
    'packages' => [],
];
