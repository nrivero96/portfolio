<?php
/*
 * Clips, grouped by theme. Edit here.
 *  - outlet: a key of $OUTLETS
 *  - date:   'YYYY-MM-DD', 'YYYY' or ''
 *  - highlight: true → shown in the home page Highlights (no badge)
 *  - note: optional ['before', 'link', 'after', 'url'] → award line at the bottom of the card
 *  - followup: optional ['label' => ..., 'url' => ...]
 */

$OUTLETS = [
    'trib'   => 'The Florida Trib',
    'wapo'   => 'The Washington Post',
    'natgeo' => 'National Geographic',
    'herald' => 'Miami Herald',
    'quartz' => 'Quartz',
    'newtimes' => 'Miami New Times',
];

$THEMES = [
    'accountability' => ['title' => 'Accountability'],
    'climate'        => ['title' => 'Climate change'],
    'features'       => ['title' => 'Features'],
    'technology'     => ['title' => 'Technology'],
];

$CLIPS = [
    // ── Accountability ────────────────────────────────────────────────
    ['theme' => 'accountability', 'outlet' => 'trib', 'date' => '2026-09-14', 'highlight' => true,
     'title' => 'Florida sets new course for controversial herbicide program behind closed doors',
     'dek'   => 'The Lake Okeechobee Coordinating Council has been shaping the state’s strategy for spraying herbicides on invasive plants in meetings held without public notice or minutes.',
     'url'   => 'https://floridatrib.org/2026/09/14/florida-sets-new-course-for-controversial-herbicide-program-behind-closed-doors/',
     'followup' => ['label' => 'Follow-up: Stung by outcry over secrecy, state may let public have say', 'url' => 'https://floridatrib.org/2026/11/30/stung-by-outcry-over-secrecy-state-may-let-public-have-say-on-lake-o-herbicides/']],
    ['theme' => 'accountability', 'outlet' => 'wapo', 'date' => '2026-03-01', 'highlight' => true,
     'title' => 'Why an Army Corps project could wipe out one of Florida’s last thriving coral reefs',
     'dek'   => 'Plans to widen the shipping channel into Port Everglades could imperil one of the last healthy coral reefs in Florida.',
     'url'   => 'https://www.washingtonpost.com/climate-environment/2026/03/01/florida-coral-reef-port-everglades-army-corps/'],
    ['theme' => 'accountability', 'outlet' => 'herald', 'date' => '2023-09-29',
     'title' => 'Miami-Dade’s worker heat protection bill was a milestone. Lobbyists are watering it down',
     'dek'   => 'Industry lobbyists pushed to weaken a first-of-its-kind bill guaranteeing water, shade and rest breaks to people who work outside in the heat.',
     'url'   => 'https://www.miamiherald.com/news/local/environment/climate-change/article279745304.html'],
    ['theme' => 'accountability', 'outlet' => 'trib', 'date' => '2026-06-23',
     'title' => 'Florida’s most polluted river cleaned up. A company could dump wastewater into it again',
     'dek'   => 'At the request of a company owned by one of America’s wealthiest families, regulators are paving the way for wastewater to flow back into the Fenholloway River.',
     'url'   => 'https://floridatrib.org/2026/06/23/floridas-most-polluted-river-cleaned-up-a-company-could-dump-wastewater-into-it-again/'],

    // ── Climate change ────────────────────────────────────────────────
    ['theme' => 'climate', 'outlet' => 'wapo', 'date' => '2025-08-28',
     'title' => 'The world’s biggest bug farm is turning food waste into protein',
     'dek'   => 'Inside a French factory where billions of fly larvae become protein for fish, livestock and pets.',
     'url'   => 'https://www.washingtonpost.com/climate-solutions/interactive/2025/bug-farm-insect-protein-innovafeed/'],
    ['theme' => 'climate', 'outlet' => 'wapo', 'date' => '2025-12-03',
     'title' => 'Private companies have raised millions to block the sun. What could go wrong?',
     'dek'   => 'Startups are racing to develop the technology to cool the planet by dimming sunlight, with few rules to govern them.',
     'url'   => 'https://www.washingtonpost.com/climate-solutions/2025/12/03/stardust-make-sunsets-geoengineering-startups/'],
    ['theme' => 'climate', 'outlet' => 'wapo', 'date' => '2024-09-01',
     'title' => 'How Japan could finally tap into its giant geothermal energy reserve',
     'dek'   => 'A hot spring town in Fukushima built a geothermal power plant, showing how Japan could tap its underground heat without spoiling its beloved onsen.',
     'url'   => 'https://www.washingtonpost.com/climate-solutions/2024/09/01/japan-geothermal-energy-onsen/'],
    ['theme' => 'climate', 'outlet' => 'quartz', 'date' => '2020-12-19',
     'title' => 'America’s green energy hopes hinge on propping up aging nuclear plants',
     'dek'   => 'Florida’s Turkey Point will be the first U.S. nuclear power plant to run past its 80th birthday.',
     'url'   => 'https://qz.com/1947873/us-green-energy-efforts-hinge-on-aging-nuclear-plants'],

    // ── Technology ────────────────────────────────────────────────────
    ['theme' => 'technology', 'outlet' => 'newtimes', 'date' => '2016-09-27',
     'title' => 'Rony Abovitz’s Magic Leap may reshape your reality',
     'dek'   => 'Inside the secretive, multibillion-dollar South Florida startup building a headset to blend the digital and physical worlds.',
     'url'   => 'https://www.miaminewtimes.com/news/rony-abovitzs-magic-leap-may-reshape-your-reality-8803589/',
     'note'  => ['before' => 'This story won the 2017 ', 'link' => 'Hearst Award for Feature Writing',
                 'after' => '.', 'url' => 'https://www.hearstawards.org/hearst-feature-writing-winners-named-7/']],
    ['theme' => 'technology', 'outlet' => 'quartz', 'date' => '2020-07-20',
     'title' => 'The poetic process powering machine translation in Namibia',
     'dek'   => 'Volunteers are writing sentence by sentence in Namibia’s languages to build the data that could one day power AI translation tools.',
     'url'   => 'https://qz.com/africa/1881656/the-poetic-process-powering-machine-translation-in-namibia'],
    ['theme' => 'technology', 'outlet' => 'quartz', 'date' => '2022-07-21',
     'title' => 'Millions of Indians are connecting to an internet they can’t use',
     'dek'   => 'Cheap phones and data are bringing hundreds of millions of Indians online, but most of the web isn’t built for the languages they speak.',
     'url'   => 'https://qz.com/1901456/millions-of-indians-are-connecting-to-an-internet-they-cant-use'],
    ['theme' => 'technology', 'outlet' => 'wapo', 'date' => '2024-09-24',
     'title' => 'Why millions of Americans let power companies control their thermostats',
     'dek'   => 'Hive minds of household appliances called virtual power plants can help keep strained grids running.',
     'url'   => 'https://www.washingtonpost.com/climate-solutions/interactive/2024/virtual-power-plants-clean-energy-electricity-demand/'],

    // ── Features ──────────────────────────────────────────────────────
    ['theme' => 'features', 'outlet' => 'natgeo', 'date' => '2026-10-23', 'highlight' => true,
     'title' => 'Searching the seabed for Florida’s Ice Age societies',
     'dek'   => 'The first Floridians survived hundreds of feet of sea level rise that swallowed millions of acres of their homelands. Archaeologists are searching for traces of their history.',
     'url'   => 'https://www.nationalgeographic.com/environment/article/mapping-texas-florida-coasts-ancient-american-archaeology'],
    ['theme' => 'features', 'outlet' => 'herald', 'date' => '2023-04-21',
     'title' => 'Going out ‘green.’ Demand grows for Florida funerals that preserve nature, cut pollution',
     'dek'   => 'Florida is a hot spot for green burials, a funeral practice that skips embalming and metal caskets and uses graves to help protect wild land from development.',
     'url'   => 'https://www.miamiherald.com/news/local/environment/climate-change/article273962875.html'],
    ['theme' => 'features', 'outlet' => 'newtimes', 'date' => '2016-08-10',
     'title' => 'The Coast Guard won’t let Reza Baluchi run to Bermuda in a floating bubble',
     'dek'   => 'A South Florida extreme athlete keeps trying to cross the ocean inside a giant inflatable bubble. The Coast Guard keeps stopping him.',
     'url'   => 'https://www.miaminewtimes.com/news/coast-guard-still-wont-let-reza-baluchi-run-to-bermuda-in-a-floating-bubble-8668026/'],
    ['theme' => 'features', 'outlet' => 'wapo', 'date' => '2024-10-17', 'highlight' => true,
     'title' => 'For these North Carolina residents, disaster aid may never come',
     'dek'   => 'Undocumented immigrants in western North Carolina’s growing Latino community faced distinct hurdles getting help after Hurricane Helene destroyed their homes.',
     'url'   => 'https://www.washingtonpost.com/climate-environment/2024/10/17/hurricane-helene-latinos-north-carolina/',
     'note'  => ['before' => 'I was part of a team of reporters nominated for the 2025 ', 'link' => 'Pulitzer Prize for National Reporting',
                 'after' => ' for our coverage of Hurricane Helene.', 'url' => 'https://www.pulitzer.org/node/staff-washington-post-25']],
];

function clip_date(string $d): string {
    if ($d === '') return '';
    if (preg_match('/^\d{4}$/', $d)) return $d;
    if (preg_match('/^\d{4}-\d{2}$/', $d)) return date('M Y', strtotime($d . '-01'));
    $t = strtotime($d);
    return $t ? date('M j, Y', $t) : '';
}
