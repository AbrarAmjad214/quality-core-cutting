<?php

/*
|--------------------------------------------------------------------------
| FAQ page: /our-faqs/
|--------------------------------------------------------------------------
| Longer, multi-part questions that need more than a one-line answer. The
| short questions stay on the service and city pages (do not copy them here).
|
| 'a'     = paragraphs; a nested array is shown as a bullet list
| 'links' = service slugs shown under the answer
*/

return [

    'choosing' => [
        'title' => 'Choosing the right cutting method',
        'items' => [
            [
                'q' => 'I need a new opening in a concrete wall. Should I use core cutting, wall sawing or wire sawing?',
                'a' => [
                    'It depends on the shape of the opening and how thick the concrete is.',
                    [
                        'Round hole for a pipe, cable or duct: core cutting. A hollow diamond bit cuts a clean circle, up to 600 mm in diameter.',
                        'Door, window or other straight-sided opening: wall saw cutting. The saw runs on a track fixed to the wall, so the cuts are straight and accurate.',
                        'Section too thick or too heavily reinforced for a blade: wire saw cutting. A diamond wire is looped around the concrete and pulled through it.',
                    ],
                    'Some jobs use two methods. For a door opening, for example, we can core the corners first so that they finish cleanly, then saw the straight sides.',
                ],
                'links' => ['core-cutting', 'wall-saw-cutting', 'wire-saw-cutting'],
            ],
            [
                'q' => 'What is the difference between core cutting and diamond drilling, and which one do I need for my holes?',
                'a' => [
                    'Both use a diamond-tipped bit. The difference is mainly the size of the hole and the equipment.',
                    'Diamond drilling usually means smaller holes: anchors, bolts, cables and small pipes. Most of these take only a few minutes each, so it suits jobs with many holes. Core cutting usually means larger openings for drainage, AC ducts and other services, often cut with a drill fixed to a rig.',
                    'You do not need to decide before you call. Tell us the pipe or duct size and the wall or slab thickness, and we will suggest the method.',
                ],
                'links' => ['core-cutting', 'diamond-drilling'],
            ],
            [
                'q' => 'I need to cut a floor slab for a trench, drain or expansion joint. How is it done, and can you take the concrete away too?',
                'a' => [
                    'Straight cuts in floors are made with a diamond floor saw. Smaller areas are cut with a walk-behind saw, and roads and large slabs with a ride-on saw. The same method works on asphalt and pavements.',
                    'For an expansion joint, the saw cut itself is the job. For a trench or drain, we cut both sides and then lift out the concrete between them. Tell us if you want the cut sections removed, so that it is included in your quote.',
                    'We scan the slab first, because floors often hide pipes and cables as well as steel.',
                ],
                'links' => ['floor-saw-cutting', 'concrete-cutting'],
            ],
        ],
    ],

    'safety' => [
        'title' => 'Safety, scanning and approvals',
        'items' => [
            [
                'q' => 'My slab may have post-tension cables or hidden pipes. How do you find them, and what if one is exactly where I need the hole?',
                'a' => [
                    'We scan the concrete with ground-penetrating radar (GPR). It shows the position of rebar, post-tension cables, conduits and pipes without damaging the slab. We then mark the safe drilling or cutting zones on the surface.',
                    'If something sits in the way, we stop and show you before any drilling starts. Often the hole can be moved a little to clear it. If it cannot move, your structural engineer needs to decide what happens next. A post-tension cable should never be cut without their approval.',
                    'Scanning is worth it for small holes as well. Even an anchor hole can hit a cable or a pipe.',
                ],
                'links' => ['concrete-scanning'],
            ],
            [
                'q' => 'Will a new door or opening weaken my building, and do I need approval before you cut?',
                'a' => [
                    'It can, if the wall or slab carries load. That is why a structural engineer should check any opening in a load-bearing wall, slab, beam or column before work starts. They decide whether the opening is safe, and whether it needs temporary support or permanent strengthening.',
                    'Approvals depend on the building and the type of work. You may need permission from the building management, the developer or the municipality. Your engineer or consultant can tell you which ones apply.',
                    'Our part is to scan the concrete, agree the size and position of the opening with you, and cut it to the approved drawing. We can provide a method statement and risk assessment for your approval file.',
                ],
                'links' => ['wall-saw-cutting', 'concrete-scanning'],
            ],
            [
                'q' => 'I want to remove part of a structure but keep the rest. Is that possible without damaging what stays?',
                'a' => [
                    'Yes. This is called selective or partial demolition. The part to be removed is separated with saw cuts first, so that breaking and vibration do not travel into the part that stays.',
                    'The order of work matters most. We start with a structural assessment and a GPR scan, then plan which section comes out first and what needs support. The concrete is removed in pieces of a manageable size.',
                    'The same approach is used for old machine bases and foundations, where wire sawing produces far less vibration than breaking.',
                ],
                'links' => ['controlled-demolition', 'wire-saw-cutting'],
            ],
        ],
    ],

    'on-site' => [
        'title' => 'Work in occupied buildings, timing and clean-up',
        'items' => [
            [
                'q' => 'Can you cut concrete in an occupied apartment, office or hotel? What about noise, dust and water?',
                'a' => [
                    'Yes, we work in occupied buildings. Here is what to expect:',
                    [
                        'Noise: diamond cutting is much quieter than hammering or breaking, but it is not silent. We can plan the work around the hours your building allows.',
                        'Dust: we cut wet, so most of the dust is caught by the water.',
                        'Water: wet cutting makes a grey slurry. We collect it as we work, so it does not spread across the floor.',
                    ],
                    'Before we arrive, please move furniture and valuables away from the area and tell your building management. Many buildings ask for a work permit.',
                ],
                'links' => ['core-cutting', 'wall-saw-cutting'],
            ],
            [
                'q' => 'How long does a job take from scanning to finished opening, and what can slow it down?',
                'a' => [
                    'The size of the job decides the time. As a guide:',
                    [
                        'GPR scanning: 30 minutes to a few hours, depending on the area.',
                        'Small diamond-drilled holes: a few minutes each.',
                        'Wire sawing: a few hours for a small section, up to several days for a large structural element.',
                        'Chemical anchors: the resin needs about 20 minutes to a few hours to cure before the anchor can take load.',
                    ],
                    'Thick concrete, a lot of steel, difficult access and limited working hours all add time. So does waiting for permits, so it helps to apply for them early. We will give you a time estimate for your own job with the quote.',
                ],
                'links' => ['concrete-scanning', 'wire-saw-cutting', 'chemical-anchoring'],
            ],
            [
                'q' => 'After cutting, who removes the concrete and cleans up, and can you finish the opening as well?',
                'a' => [
                    'We do. Cut pieces are removed in manageable sizes, the slurry is cleared and the area is left clean for the next trade.',
                    'We also do civil work, such as blockwork, plastering, screed and surface finishing. If you need fixings in the new opening, we can install chemical anchors and rebar dowels.',
                    'Please mention any finishing work when you ask for a price. It is quoted together with the cutting, so you know the full cost before we start.',
                ],
                'links' => ['civil-work', 'chemical-anchoring'],
            ],
        ],
    ],

    'price' => [
        'title' => 'Prices and booking',
        'items' => [
            [
                'q' => 'What decides the price of core cutting or concrete cutting, and what should I send you for an accurate quote?',
                'a' => [
                    'There is no single price per hole or per metre, because two similar jobs can need very different work. These points matter most:',
                    [
                        'The size and depth of each hole, or the length and depth of each cut',
                        'How many holes or cuts you need in one visit',
                        'How thick the concrete is and how much steel is in it',
                        'Access: floor level, working height, and power and water on site',
                        'Whether you want the concrete removed and the surface finished',
                    ],
                    'Send us the location, these details, and a few photos or a drawing. If you do not know the thickness or the steel, tell us that too. The quote is free, and there are no hidden costs.',
                ],
                'links' => ['core-cutting', 'concrete-cutting'],
            ],
            [
                'q' => 'I have an urgent job. Are you really available 24/7, and do you cover my emirate?',
                'a' => [
                    'Yes. We take emergency calls 24 hours a day, 7 days a week. We are based in Abu Dhabi and also work in Dubai, Sharjah, Al Ain, Ajman, Ras Al Khaimah, Fujairah and Umm Al Quwain.',
                    'For urgent work, please call instead of using the form. Tell us where you are, what has happened and what needs cutting. We will tell you when a team can reach you, as this depends on your location and the jobs already under way.',
                    'If water, gas or electricity is involved, have it switched off before anyone starts cutting.',
                ],
                'links' => [],
            ],
            [
                'q' => 'I am a contractor. Can you work from our drawings and site rules, and provide the safety paperwork?',
                'a' => [
                    'Yes. We mark out from your MEP or structural drawings and check the positions against the GPR scan. If a drawing and the scan do not agree, we raise it with your site team before cutting.',
                    'We follow your permit-to-work system, safety inductions, working hours and noise limits. We can provide a method statement and risk assessment for your consultant, and a scan report for your records.',
                    'To plan the visit, send us the drawings, the number and size of openings, and the dates you need. If the work is in phases, tell us the order.',
                ],
                'links' => ['concrete-scanning', 'core-cutting'],
            ],
        ],
    ],
];
