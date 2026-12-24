<?php
// F4 + F5 · one set of page metadata and one linked JSON-LD graph.
// Each page sets $page = ['path','title','desc','h1','kind'] before including header.php.
// kind: home | core | service | article
$esc = static function ($text) {
    return htmlspecialchars(trim((string) $text), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

if (!empty($page['title']) && !empty($page['path'])):
$base = 'https://appledentalspecialities.in';
$url = $base . $page['path'];
$isArticle = ($page['kind'] ?? '') === 'article';
?>
  <title><?= $esc($page['title']) ?></title>
  <meta name="description" content="<?= $esc($page['desc'] ?? '') ?>">
  <link rel="canonical" href="<?= $esc($url) ?>">
  <meta property="og:type" content="<?= $isArticle ? 'article' : 'website' ?>">
  <meta property="og:site_name" content="Apple Dental Specialities">
  <meta property="og:title" content="<?= $esc($page['title']) ?>">
  <meta property="og:description" content="<?= $esc($page['desc'] ?? '') ?>">
  <meta property="og:url" content="<?= $esc($url) ?>">
  <meta name="twitter:card" content="summary">
<?php
$clinicId = $base . '/#clinic';
$pageId = $url . '#page';
$home = ($page['kind'] ?? '') === 'home';
$g = [];
if ($home) {
    $g[] = [
        '@type' => 'Dentist', '@id' => $clinicId,
        'name' => 'Apple Dental Specialities', 'url' => $base . '/',
        'logo' => $base . '/images1/apple-dental-vzm-logo.png',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'D.No. 22-1-10, 1st Floor, A.G. Complex, '
                . 'Phool Baugh Road, near Ambatisatram Junction',
            'addressLocality' => 'Vizianagaram',
            'addressRegion' => 'Andhra Pradesh',
            'postalCode' => '535002', 'addressCountry' => 'IN'
        ]
    ];
    // Clinic phone, hours and location (content file, 24 Dec 2026).
    $g[0]['telephone'] = '+918922273430';
    $g[0]['image'] = 'https://appledentalspecialities.in/images1/apple-dental-vzm-logo.png';
    $g[0]['geo'] = [
        '@type' => 'GeoCoordinates',
        'latitude' => 18.1150644,
        'longitude' => 83.4140839
    ];
    $g[0]['openingHoursSpecification'] = [
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday','Wednesday','Thursday','Friday','Saturday','Sunday'],
            'opens' => '09:00',
            'closes' => '21:00'
        ],
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => 'Tuesday',
            'opens' => '09:00',
            'closes' => '14:00'
        ]
    ];
    // F15: telephone and openingHours are added only after the clinic owner
    // confirms them (F9). Fill these in config once confirmed.
    $clinic = $clinic ?? ['phoneE164' => '', 'hoursConfirmed' => false];
    if (!empty($clinic['phoneE164'])) {
        $g[0]['telephone'] = $clinic['phoneE164'];
    }
    if (!empty($clinic['hoursConfirmed'])) {
        $g[0]['openingHours'] = [
            'Mo 09:00-20:00', 'Tu 09:00-14:00', 'We 09:00-20:00',
            'Th 09:00-20:00', 'Fr 09:00-20:00',
            'Sa 09:00-20:00', 'Su 09:00-20:00'
        ];
    }
}
$g[] = [
    '@type' => 'WebPage', '@id' => $pageId, 'url' => $url,
    'name' => $page['title'], 'description' => $page['desc'] ?? '',
    'publisher' => ['@id' => $clinicId]
];
if (($page['kind'] ?? '') === 'service') {
    $g[] = ['@type' => 'Service', '@id' => $url . '#service',
        'name' => $page['h1'], 'url' => $url, 'provider' => ['@id' => $clinicId],
        'mainEntityOfPage' => ['@id' => $pageId]];
}
if ($isArticle) {
    $g[] = ['@type' => 'BlogPosting', '@id' => $url . '#post',
        'headline' => $page['h1'], 'description' => $page['desc'] ?? '',
        'publisher' => ['@id' => $clinicId], 'mainEntityOfPage' => ['@id' => $pageId]];
    $k = count($g) - 1; // BlogPosting is last
    foreach (['datePublished', 'dateModified', 'image'] as $field) {
        if (!empty($page[$field])) $g[$k][$field] = $page[$field];
    }
    if (!empty($page['authorName'])) {
        $g[$k]['author'] = ['@type' => 'Person', 'name' => $page['authorName']];
    }
}
// Common questions: only the pages in the content file (faq_schema), using the same
// questions and answers visitors see. Page data stores each item as [question, answer].
if (!empty($page['faq']) && !empty($page['faq_schema'])) {
    $items = [];
    foreach ($page['faq'] as $row) {
        $items[] = [
            '@type' => 'Question',
            'name' => $row[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $row[1]]
        ];
    }
    $g[] = ['@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $items];
}
$data = ['@context' => 'https://schema.org', '@graph' => $g];
?>
  <script type="application/ld+json"><?= json_encode($data,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT |
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
  ) ?></script>
<?php else:
// Pages outside the 63-URL manifest: title + self-canonical only.
$canonicalPath = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$canonicalPath = preg_replace('/\.php$/', '', $canonicalPath);
?>
  <title><?= $esc($meta_title ?? 'Apple Dental Specialities') ?></title>
<?php if (!empty($meta_description)): ?>
  <meta name="description" content="<?= $esc($meta_description) ?>">
<?php endif; ?>
  <link rel="canonical" href="<?= $esc('https://appledentalspecialities.in' . $canonicalPath) ?>">
<?php endif; ?>
