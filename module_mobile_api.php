<?php
/**
 * MODULE MOBILE API - Mock Server
 * Endpoint: module_mobile_api.php/events.json
 * 
 * Query params:
 *   - beginning_date (YYYY-MM-DD)
 *   - ending_date    (YYYY-MM-DD)
 *   - page           (integer, default 1)
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

// ─── ROUTING ──────────────────────────────────
// Tangkap path setelah nama file ini
// Support: module_mobile_api.php/events.json
$request = '';

if (isset($_SERVER['PATH_INFO'])) {
    $request = trim($_SERVER['PATH_INFO'], '/');
} elseif (isset($_SERVER['REQUEST_URI'])) {
    $uri = $_SERVER['REQUEST_URI'];
    $script = $_SERVER['SCRIPT_NAME'];
    $path = substr($uri, strlen($script));
    $request = trim(strtok($path, '?'), '/');
}

if ($request !== 'events.json') {
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint not found. Use: module_mobile_api.php/events.json']);
    exit;
}

// ─── DATA EVENTS ──────────────────────────────
// 40 dummy events perusahaan
$allEvents = [
    ['id' => 1,  'title' => 'Annual Company Gathering 2025',         'date' => '2025-01-15', 'image' => 'https://picsum.photos/seed/ev1/600/338'],
    ['id' => 2,  'title' => 'Q1 Strategy Planning Meeting',          'date' => '2025-01-22', 'image' => 'https://picsum.photos/seed/ev2/600/338'],
    ['id' => 3,  'title' => 'New Employee Orientation - Batch 1',    'date' => '2025-02-03', 'image' => 'https://picsum.photos/seed/ev3/600/338'],
    ['id' => 4,  'title' => 'Digital Transformation Workshop',       'date' => '2025-02-10', 'image' => 'https://picsum.photos/seed/ev4/600/338'],
    ['id' => 5,  'title' => 'Valentine Team Building Day',           'date' => '2025-02-14', 'image' => 'https://picsum.photos/seed/ev5/600/338'],
    ['id' => 6,  'title' => 'Leadership Development Program',        'date' => '2025-02-20', 'image' => 'https://picsum.photos/seed/ev6/600/338'],
    ['id' => 7,  'title' => 'Product Launch: Mobile App v2.0',       'date' => '2025-03-05', 'image' => 'https://picsum.photos/seed/ev7/600/338'],
    ['id' => 8,  'title' => 'Women in Tech Seminar',                 'date' => '2025-03-08', 'image' => 'https://picsum.photos/seed/ev8/600/338'],
    ['id' => 9,  'title' => 'Internal Hackathon 2025',               'date' => '2025-03-15', 'image' => 'https://picsum.photos/seed/ev9/600/338'],
    ['id' => 10, 'title' => 'Q1 Town Hall Meeting',                  'date' => '2025-03-28', 'image' => 'https://picsum.photos/seed/ev10/600/338'],
    ['id' => 11, 'title' => 'Data Privacy Awareness Training',       'date' => '2025-04-02', 'image' => 'https://picsum.photos/seed/ev11/600/338'],
    ['id' => 12, 'title' => 'Earth Day: Go Green Initiative',        'date' => '2025-04-22', 'image' => 'https://picsum.photos/seed/ev12/600/338'],
    ['id' => 13, 'title' => 'UX Design Sprint Workshop',             'date' => '2025-04-28', 'image' => 'https://picsum.photos/seed/ev13/600/338'],
    ['id' => 14, 'title' => 'Agile & Scrum Certification Training',  'date' => '2025-05-06', 'image' => 'https://picsum.photos/seed/ev14/600/338'],
    ['id' => 15, 'title' => 'Mid-Year Performance Review Briefing',  'date' => '2025-05-15', 'image' => 'https://picsum.photos/seed/ev15/600/338'],
    ['id' => 16, 'title' => 'Cybersecurity Awareness Month Kick-off','date' => '2025-05-20', 'image' => 'https://picsum.photos/seed/ev16/600/338'],
    ['id' => 17, 'title' => 'Company Sports Day 2025',               'date' => '2025-06-01', 'image' => 'https://picsum.photos/seed/ev17/600/338'],
    ['id' => 18, 'title' => 'Cloud Migration Project Kickoff',       'date' => '2025-06-10', 'image' => 'https://picsum.photos/seed/ev18/600/338'],
    ['id' => 19, 'title' => 'Eid Al-Fitr Company Celebration',       'date' => '2025-06-18', 'image' => 'https://picsum.photos/seed/ev19/600/338'],
    ['id' => 20, 'title' => 'Q2 Town Hall & Business Update',        'date' => '2025-06-27', 'image' => 'https://picsum.photos/seed/ev20/600/338'],
    ['id' => 21, 'title' => 'AI & Machine Learning Workshop',        'date' => '2025-07-03', 'image' => 'https://picsum.photos/seed/ev21/600/338'],
    ['id' => 22, 'title' => 'Mid-Year Company Outing',               'date' => '2025-07-12', 'image' => 'https://picsum.photos/seed/ev22/600/338'],
    ['id' => 23, 'title' => 'New Employee Orientation - Batch 2',    'date' => '2025-07-21', 'image' => 'https://picsum.photos/seed/ev23/600/338'],
    ['id' => 24, 'title' => 'Diversity & Inclusion Forum',           'date' => '2025-07-30', 'image' => 'https://picsum.photos/seed/ev24/600/338'],
    ['id' => 25, 'title' => 'Back to School: Scholarship Awarding',  'date' => '2025-08-06', 'image' => 'https://picsum.photos/seed/ev25/600/338'],
    ['id' => 26, 'title' => 'National Day Celebration',              'date' => '2025-08-17', 'image' => 'https://picsum.photos/seed/ev26/600/338'],
    ['id' => 27, 'title' => 'Product Roadmap Review H2 2025',        'date' => '2025-08-25', 'image' => 'https://picsum.photos/seed/ev27/600/338'],
    ['id' => 28, 'title' => 'Customer Success Summit',               'date' => '2025-09-04', 'image' => 'https://picsum.photos/seed/ev28/600/338'],
    ['id' => 29, 'title' => 'Tech Talk: Future of Web Development',  'date' => '2025-09-12', 'image' => 'https://picsum.photos/seed/ev29/600/338'],
    ['id' => 30, 'title' => 'Q3 Business Performance Review',        'date' => '2025-09-26', 'image' => 'https://picsum.photos/seed/ev30/600/338'],
    ['id' => 31, 'title' => 'Company Anniversary Gala Dinner',       'date' => '2025-10-01', 'image' => 'https://picsum.photos/seed/ev31/600/338'],
    ['id' => 32, 'title' => 'Mental Health Awareness Week',          'date' => '2025-10-10', 'image' => 'https://picsum.photos/seed/ev32/600/338'],
    ['id' => 33, 'title' => 'Sales & Marketing Summit 2025',         'date' => '2025-10-17', 'image' => 'https://picsum.photos/seed/ev33/600/338'],
    ['id' => 34, 'title' => 'DevOps & Infrastructure Workshop',      'date' => '2025-10-29', 'image' => 'https://picsum.photos/seed/ev34/600/338'],
    ['id' => 35, 'title' => 'Year-End Planning Session',             'date' => '2025-11-06', 'image' => 'https://picsum.photos/seed/ev35/600/338'],
    ['id' => 36, 'title' => 'CSR Day: Community Volunteering',       'date' => '2025-11-15', 'image' => 'https://picsum.photos/seed/ev36/600/338'],
    ['id' => 37, 'title' => 'New Employee Orientation - Batch 3',    'date' => '2025-11-24', 'image' => 'https://picsum.photos/seed/ev37/600/338'],
    ['id' => 38, 'title' => 'Q4 Town Hall & Year-End Review',        'date' => '2025-12-05', 'image' => 'https://picsum.photos/seed/ev38/600/338'],
    ['id' => 39, 'title' => 'Christmas & Holiday Party 2025',        'date' => '2025-12-20', 'image' => 'https://picsum.photos/seed/ev39/600/338'],
    ['id' => 40, 'title' => 'Year-End Awards Night',                 'date' => '2025-12-28', 'image' => 'https://picsum.photos/seed/ev40/600/338'],
];

// ─── FILTER TANGGAL ───────────────────────────
$beginningDate = isset($_GET['beginning_date']) ? $_GET['beginning_date'] : '';
$endingDate    = isset($_GET['ending_date'])    ? $_GET['ending_date']    : '';

$filtered = array_filter($allEvents, function($event) use ($beginningDate, $endingDate) {
    $date = $event['date'];
    if ($beginningDate && $date < $beginningDate) return false;
    if ($endingDate    && $date > $endingDate)    return false;
    return true;
});

// Urutkan descending (terbaru dulu)
usort($filtered, function($a, $b) {
    return strcmp($b['date'], $a['date']);
});

$filtered = array_values($filtered);

// ─── PAGINASI ─────────────────────────────────
$perPage     = 10;
$totalItems  = count($filtered);
$totalPages  = (int) ceil($totalItems / $perPage);
$currentPage = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset      = ($currentPage - 1) * $perPage;
$pageData    = array_slice($filtered, $offset, $perPage);

// ─── BUILD URL HELPER ─────────────────────────
function buildPageUrl($page, $beginningDate, $endingDate) {
    $base = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
          . '://' . $_SERVER['HTTP_HOST']
          . $_SERVER['SCRIPT_NAME']
          . '/events.json';

    $params = ['page' => $page];
    if ($beginningDate) $params['beginning_date'] = $beginningDate;
    if ($endingDate)    $params['ending_date']    = $endingDate;

    return $base . '?' . http_build_query($params);
}

// ─── PAGES (next / prev) ──────────────────────
$nextUrl = ($currentPage < $totalPages)
    ? buildPageUrl($currentPage + 1, $beginningDate, $endingDate)
    : null;

$prevUrl = ($currentPage > 1)
    ? buildPageUrl($currentPage - 1, $beginningDate, $endingDate)
    : null;

// ─── RESPONSE ─────────────────────────────────
$response = [
    'pages' => [
        'next' => $nextUrl,
        'prev' => $prevUrl,
    ],
    'meta' => [
        'current_page' => $currentPage,
        'total_pages'  => $totalPages,
        'total_items'  => $totalItems,
        'per_page'     => $perPage,
    ],
    'data' => $pageData,
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
