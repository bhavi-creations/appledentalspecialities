<?php
/*
 * Task 1A (Apple_Dental_Final_Changes): replace links to appledentalvzm.in inside 10 blogs.
 *
 * Run on the TEST SITE server from the command line, in the website folder:
 *   php tools/fix-old-blog-links.php            -> dry run: shows what would change, writes nothing
 *   php tools/fix-old-blog-links.php apply      -> saves a backup JSON, then updates the database
 *   php tools/fix-old-blog-links.php selftest   -> checks the matching rules on sample HTML, no database
 *
 * Rules (from the content file):
 *  - Only <a> tags whose href contains appledentalvzm are touched. Visible text is never changed.
 *  - The link is found by its text and only the href is replaced. Every copy is changed.
 *  - A link with no text is removed. A link that holds only a comma or full stop keeps that
 *    character as normal text and loses the <a> tag.
 *  - A Telugu link whose text is not in the table gets the same new href as the English link
 *    that pointed to the same old address in that blog, if that is unambiguous.
 *  - Anything else is left alone and listed as UNMATCHED for a person to check.
 *  - Email addresses (info@appledentalvzm.in) are not links to the site and are never changed.
 */

/*
 * Browser use (no SSH), live or test site:
 *   https://appledentalspecialities.in/tools/fix-old-blog-links.php?key=KEY            -> dry run
 *   https://appledentalspecialities.in/tools/fix-old-blog-links.php?key=KEY&apply=1    -> backup + update
 * Delete the tools folder from the server when finished.
 */
const WEB_KEY = '5f3e232821b2711003539c61';
// Live and test site share one database (Apple_Dental_Blog_Changes), so either address may run it.
const WEB_HOSTS = ['appledentalspecialities.in', 'www.appledentalspecialities.in', 'bhavi.bhavicreations.com'];

if (PHP_SAPI !== 'cli') {
    $host = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    if (!in_array($host, WEB_HOSTS, true) || !hash_equals(WEB_KEY, (string) ($_GET['key'] ?? ''))) {
        http_response_code(403); exit("Forbidden.\n");
    }
    header('Content-Type: text/plain; charset=utf-8');
    // Map the browser options onto the command-line ones.
    $argv = ['fix-old-blog-links.php', isset($_GET['apply']) && $_GET['apply'] === '1' ? 'apply' : ''];
}

const FIELDS = ['main_content', 'full_content', 'telugu_main_content', 'telugu_full_content'];

const LINK_MAP = [
    62 => ['Apple Dental Specialities' => '/', 'best dental hospital in Vizianagaram.' => '/'],
    63 => ['Apple Dental Specialties in Vizianagaram' => '/',
           'orthodontic treatments in Vizianagaram' => '/Braces-Treatment-In-Vizianagaram',
           'Invisalign treatment in Vizianagaram' => '/Clear-Aligners-In-Vizianagaram'],
    70 => ['best dentists in Vizianagaram' => '/',
           'teeth whitening using laser treatment' => '/Teeth-Whitening-Treatment-In-Vizianagaram'],
    71 => ['root canal treatment' => '/Rootcanal-Treatment-In-Vizianagaram', 'best dentists in Vizianagaram' => '/'],
    73 => ['laser dental treatment in Vizianagaram' => '/Laser-Dentistry-Treatment-In-Vizianagaram',
           'teeth whitening using laser treatment' => '/Teeth-Whitening-Treatment-In-Vizianagaram'],
    79 => ['dentist for wisdom tooth pain.' => '/Tooth-Extraction-Treatment-In-Vizianagaram',
           'affordable wisdom tooth extraction in Vizianagaram' => '/Tooth-Extraction-Treatment-In-Vizianagaram',
           'best dental clinic in Vizianagaram' => '/',
           'ఆపిల్ డెంటల్ స్పెషాలిటీస్' => '/'],
    81 => ['best dentists in Vizianagaram' => '/About', 'ఆపిల్ డెంటల్ (Apple Dental)' => '/'],
    84 => ['Apple Dental Specialities' => '/',
           'dental implants in Vizianagaram' => '/Dental-Implants-Treatment-In-Vizianagaram',
           'Dr. Kalyan Chakravarty' => '/About'],
    86 => ['teeth whitening in Vizianagaram' => '/Teeth-Whitening-Treatment-In-Vizianagaram', 'Dr. Kalyan Chakravarty' => '/About'],
    87 => ['dental implants' => '/Dental-Implants-Treatment-In-Vizianagaram',
           'dental bridges,' => '/Dental-Crown-Bridge-Treatment-In-Vizianagaram'],
];

function norm_text($html) {
    $t = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $t = str_replace("\u{00A0}", ' ', $t);
    return trim(preg_replace('/\s+/u', ' ', $t));
}

function old_href($attrs) {
    return preg_match('~\bhref\s*=\s*(["\']?)([^"\'\s>]*)\1~i', $attrs, $m) ? $m[2] : '';
}

function is_old_link($attrs) {
    return stripos(old_href($attrs), 'appledentalvzm') !== false;
}

function find_new_href(array $map, $text) {
    if (isset($map[$text])) return $map[$text];
    foreach ($map as $k => $v) if (mb_strtolower($k) === mb_strtolower($text)) return $v;
    // The table lists some texts with their trailing full stop or comma; accept either form.
    $bare = rtrim($text, '.,');
    foreach ($map as $k => $v) if (mb_strtolower(rtrim($k, '.,')) === mb_strtolower($bare)) return $v;
    return null;
}

/** Returns [new html, log lines, counts]. $byOld: old href => new href learned from text matches. */
function fix_html($html, array $map, array $byOld, $label) {
    $log = []; $n = ['changed' => 0, 'removed' => 0, 'unmatched' => 0];
    $out = preg_replace_callback('~<a\b([^>]*)>(.*?)</a>~is', function ($m) use ($map, $byOld, $label, &$log, &$n) {
        [$whole, $attrs, $inner] = $m;
        if (!is_old_link($attrs)) return $whole;
        $text = norm_text($inner);
        if ($text === '' || preg_match('/^[.,]+$/', $text)) {
            $n['removed']++; $log[] = "$label REMOVE <a> around \"$text\"";
            return $inner;
        }
        $new = find_new_href($map, $text);
        $how = 'text';
        if ($new === null && isset($byOld[strtolower(old_href($attrs))]) && $byOld[strtolower(old_href($attrs))] !== false) {
            $new = $byOld[strtolower(old_href($attrs))]; $how = 'same old address';
        }
        if ($new === null) {
            $n['unmatched']++; $log[] = "$label UNMATCHED \"$text\" -> " . old_href($attrs) . ' (left as is)';
            return $whole;
        }
        $n['changed']++; $log[] = "$label \"$text\" -> $new (by $how)";
        $attrs = preg_replace('~\bhref\s*=\s*(["\']?)[^"\'\s>]*\1~i', 'href="' . $new . '"', $attrs, 1);
        return '<a' . $attrs . '>' . $inner . '</a>';
    }, $html);
    return [$out, $log, $n];
}

/** Old href => new href, from links matched by text in any field of one blog (false if ambiguous). */
function learn_old_hrefs(array $fields, array $map) {
    $by = [];
    foreach ($fields as $html) {
        preg_match_all('~<a\b([^>]*)>(.*?)</a>~is', (string) $html, $all, PREG_SET_ORDER);
        foreach ($all as $m) {
            if (!is_old_link($m[1])) continue;
            $new = find_new_href($map, norm_text($m[2]));
            if ($new === null) continue;
            $old = strtolower(old_href($m[1]));
            $by[$old] = (isset($by[$old]) && $by[$old] !== $new) ? false : $new;
        }
    }
    return $by;
}

function process_blog($id, array $row) {
    $map = LINK_MAP[$id];
    $byOld = learn_old_hrefs(array_intersect_key($row, array_flip(FIELDS)), $map);
    $new = []; $log = []; $tot = ['changed' => 0, 'removed' => 0, 'unmatched' => 0];
    foreach (FIELDS as $f) {
        if ($row[$f] === null || $row[$f] === '') continue;
        [$html, $l, $n] = fix_html($row[$f], $map, $byOld, "  [$id $f]");
        if ($html !== $row[$f]) $new[$f] = $html;
        $log = array_merge($log, $l);
        foreach ($n as $k => $v) $tot[$k] += $v;
        $left = preg_match_all('~<a\b[^>]*appledentalvzm[^>]*>~i', $html);
        if ($left) $log[] = "  [$id $f] still has $left old link(s) - check by hand";
    }
    return [$new, $log, $tot];
}

// ---------------- self test (no database) ----------------
if (($argv[1] ?? '') === 'selftest') {
    $row = [
        'main_content' => '<p>Read about <a href="https://www.appledentalvzm.in/rootcanal_treatment_in_vizianagaram" target="_blank">root canal treatment</a> and <a href="https://appledentalvzm.in/">best dentists in Vizianagaram</a><a href="https://appledentalvzm.in/x">,</a> mail info@appledentalvzm.in <a href="https://appledentalvzm.in/y"> </a><a href="/About">keep</a></p>',
        'full_content' => '<a href="https://www.appledentalvzm.in/rootcanal_treatment_in_vizianagaram">root canal treatment</a> again',
        'telugu_main_content' => '<a href="https://www.appledentalvzm.in/rootcanal_treatment_in_vizianagaram">రూట్ కెనాల్ చికిత్స</a> <a href="https://appledentalvzm.in/other">తెలియని లింక్</a>',
        'telugu_full_content' => '',
    ];
    [$new, $log] = process_blog(71, $row);
    echo implode("\n", $log), "\n\n";
    foreach ($new as $f => $h) echo "$f:\n$h\n\n";
    $ok = strpos($new['main_content'], '<a href="/Rootcanal-Treatment-In-Vizianagaram" target="_blank">root canal treatment</a>') !== false
        && strpos($new['main_content'], '<a href="/">best dentists in Vizianagaram</a>,') !== false
        && strpos($new['main_content'], 'info@appledentalvzm.in') !== false
        && strpos($new['main_content'], '<a href="/About">keep</a>') !== false
        && strpos($new['telugu_main_content'], '<a href="/Rootcanal-Treatment-In-Vizianagaram">రూట్ కెనాల్ చికిత్స</a>') !== false
        && strpos($new['telugu_main_content'], 'https://appledentalvzm.in/other') !== false;
    exit($ok ? "SELFTEST PASSED\n" : "SELFTEST FAILED\n");
}

// ---------------- database run ----------------
$apply = ($argv[1] ?? '') === 'apply';
chdir(__DIR__ . '/..');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
ini_set('display_errors', '0');
try {
    ob_start(); include 'db.connection/db_connection.php'; ob_end_clean();
} catch (Throwable $e) {
    ob_end_clean();
    exit("Could not connect to the database. Nothing was changed.\n");
}
$conn->set_charset('utf8mb4');

$ids = implode(',', array_keys(LINK_MAP));
$res = $conn->query('SELECT id, ' . implode(', ', FIELDS) . " FROM blogs WHERE id IN ($ids)");
$rows = [];
while ($r = $res->fetch_assoc()) $rows[(int) $r['id']] = $r;

$updates = []; $backup = [];
echo $apply ? "APPLY MODE\n" : "DRY RUN (nothing is written). Run with 'apply' to save.\n";
foreach (array_keys(LINK_MAP) as $id) {
    if (!isset($rows[$id])) { echo "Blog $id: NOT FOUND - skipped\n"; continue; }
    [$new, $log, $t] = process_blog($id, $rows[$id]);
    echo "Blog $id: {$t['changed']} changed, {$t['removed']} empty/punctuation links removed, {$t['unmatched']} unmatched\n";
    if ($log) echo implode("\n", $log), "\n";
    if ($new) { $updates[$id] = $new; $backup[$id] = $rows[$id]; }
}

if (!$apply || !$updates) exit("\nDone. " . count($updates) . " blog(s) would change.\n");

$dir = __DIR__ . '/backups';
if (!is_dir($dir)) mkdir($dir, 0700, true);
$file = $dir . '/blogs-before-link-fix-' . date('Ymd-His') . '.json';
file_put_contents($file, json_encode($backup, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo "\nBackup saved: $file\n";

$conn->begin_transaction();
foreach ($updates as $id => $fields) {
    $set = implode(', ', array_map(fn($f) => "$f = ?", array_keys($fields)));
    $stmt = $conn->prepare("UPDATE blogs SET $set WHERE id = ?");
    $vals = array_values($fields); $vals[] = $id;
    $stmt->bind_param(str_repeat('s', count($fields)) . 'i', ...$vals);
    $stmt->execute();
}
$conn->commit();
echo "Updated " . count($updates) . " blog(s).\n";
