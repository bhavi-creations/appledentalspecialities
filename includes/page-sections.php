<?php
// F6 shared body pieces: patient questions, related reading and one CTA.
require_once __DIR__ . '/pages.php';

function seo_e($t) {
    return htmlspecialchars((string) $t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// First sentence of a card intro, used as a short summary on directory cards.
function seo_first_sentence($t) {
    return preg_split("/(?<=\\.)\\s/", (string) $t, 2)[0];
}

function render_page_lead($page) {
    ?>
<div class="seo-lead">
  <p class="seo-intro"><?= seo_e($page['intro']) ?></p>
  <div class="seo-lead-card">
    <span class="seo-lead-icon" aria-hidden="true"><i class="fa-solid fa-circle-info"></i></span>
    <div class="seo-lead-body">
      <h2 class="seo-lead-title"><?= seo_e($page['subheading']) ?></h2>
      <p><?= seo_e($page['body']) ?></p>
    </div>
  </div>
</div>
<?php
}

function render_page_faq($page, $headingId = 'patient-questions') {
    if (empty($page['faq'])) return;
    ?>
<section class="seo-faq-section" aria-labelledby="<?= seo_e($headingId) ?>">
  <div class="container">
    <h2 id="<?= seo_e($headingId) ?>" class="seo-faq-title">Common questions</h2>
    <div class="seo-faq-grid">
<?php foreach ($page['faq'] as $item): ?>
      <div class="seo-faq-card">
        <span class="seo-faq-icon" aria-hidden="true"><i class="fa-solid fa-question"></i></span>
        <div>
          <h3 class="seo-faq-q"><?= seo_e($item[0]) ?></h3>
          <p class="seo-faq-a"><?= seo_e($item[1]) ?></p>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php
}

// Kind of a linked card, used only for its small label and icon.
function seo_link_kind($id) {
    global $PAGES;
    if ($id[0] === 'B') return ['Article', 'fa-book-open'];
    if (($PAGES[$id]['kind'] ?? '') === 'service') return ['Treatment', 'fa-tooth'];
    return ['Page', 'fa-circle-info'];
}

function render_related_list($ids, $page) {
    ?>
    <ul class="seo-related-grid list-unstyled">
<?php foreach ($ids as $id): [$kind, $icon] = seo_link_kind($id); ?>
      <li>
        <a class="seo-related-card" href="<?= seo_e(seo_href($id)) ?>">
          <span class="seo-related-icon" aria-hidden="true"><i class="fa-solid <?= seo_e($icon) ?>"></i></span>
          <span class="seo-related-text">
            <span class="seo-related-kind"><?= seo_e($kind) ?></span>
            <span class="seo-related-label"><?= seo_e(seo_link_label($id, $page)) ?></span>
          </span>
          <span class="seo-related-arrow" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
        </a>
      </li>
<?php endforeach; ?>
    </ul>
<?php
}

function render_related($page) {
    $groups = $page['related_groups'] ?? [];
    $plain = $page['related'] ?? [];
    // Deduplicate: ids shown in a group are not repeated in the plain list.
    $inGroups = [];
    foreach ($groups as $ids) $inGroups = array_merge($inGroups, $ids);
    $plain = array_values(array_unique(array_diff($plain, $inGroups)));
    if (!$plain && !$groups) return;
    ?>
<section class="seo-related-section">
  <nav class="container seo-related" aria-labelledby="related-reading">
    <h2 id="related-reading" class="seo-related-title">Related reading</h2>
<?php if ($plain) render_related_list($plain, $page); ?>
<?php foreach ($groups as $title => $ids): ?>
    <h3 class="seo-related-group"><?= seo_e($title) ?></h3>
<?php render_related_list($ids, $page); ?>
<?php endforeach; ?>
  </nav>
</section>
<?php
}

// ---- Treatment page layout (same layout as the approved Root canal page) ----

// Top of page: the first question and its answer, directly below the hero.
function render_top_answer($page) {
    ?>
<section class="container mt-5">
    <div class="seo-lead">
        <div class="seo-lead-card">
            <span class="seo-lead-icon" aria-hidden="true"><i class="fa-solid fa-circle-info"></i></span>
            <div class="seo-lead-body">
                <h2 class="seo-lead-title"><?= seo_e($page['subheading']) ?></h2>
                <p><?= seo_e($page['body']) ?></p>
            </div>
        </div>
    </div>
</section>
<?php
}

// One box: H2 heading at the top, then trusted HTML written in the page file.
function seo_box($title, $html) {
    return '<h2 class="card-title h5 text-start">' . seo_e($title) . "</h2>\n" . $html;
}

// Four boxes around the centre picture: 1 top left, 2 top right, 3 bottom left, 4 bottom right.
// Without a picture the boxes sit in a 2 x 2 grid.
function render_boxes(array $boxes, $img = null, $alt = '') {
    $cls = $img ? 'treatment-boxes' : 'treatment-boxes treatment-boxes--no-image';
    ?>
<section class="my-5 service_bg_page">
    <div class="container my-4 dental-steps <?= $cls ?>">
<?php foreach ($boxes as $i => $box): ?>
<?php if ($i === 2 && $img): ?>
        <div class="card treatment-boxes-image">
            <img src="<?= seo_e($img) ?>" class="card-img-top" alt="<?= seo_e($alt) ?>" loading="lazy">
        </div>
<?php endif; ?>
        <div class="card">
            <div class="card-body">
<?= $box ?>
            </div>
        </div>
<?php endforeach; ?>
    </div>
</section>
<?php
}

// Real HTML table; first cell of each row is a row header. Wide tables scroll inside their own area.
function seo_table($id, array $head, array $rows) {
    $h = '<div class="table-responsive"><table class="table table-bordered mb-0" aria-labelledby="' . seo_e($id) . '"><thead><tr>';
    foreach ($head as $c) $h .= '<th scope="col">' . seo_e($c) . '</th>';
    $h .= '</tr></thead><tbody>';
    foreach ($rows as $r) {
        $h .= '<tr><th scope="row">' . seo_e($r[0]) . '</th>';
        for ($i = 1; $i < count($r); $i++) $h .= '<td>' . seo_e($r[$i]) . '</td>';
        $h .= '</tr>';
    }
    return $h . '</tbody></table></div>';
}

// Below-the-boxes section: H2 heading and trusted HTML.
function seo_section($title, $html, $id = '') {
    $idAttr = $id !== '' ? ' id="' . seo_e($id) . '"' : '';
    return '<section class="mt-5"><h2' . $idAttr . ' class="seo-related-title">' . seo_e($title) . "</h2>\n" . $html . "</section>\n";
}

// Safety note (optional) and the sections below the boxes, at full content width.
function render_below_boxes($safety, array $sections) {
    if ($safety === null && !$sections) return;
    echo '<div class="container seo-lead-body">' . "\n";
    if ($safety !== null) {
        echo '<aside class="seo-lead-card"><p>' . $safety . "</p></aside>\n";
    }
    foreach ($sections as $s) echo $s;
    echo "</div>\n";
}

// Buttons below the common questions: list of [label, href, font-awesome icon].
function render_buttons(array $buttons) {
    echo '<div class="seo-cta-wrap pt-4"><div class="container d-flex flex-wrap gap-3">';
    foreach ($buttons as [$label, $href, $icon]) {
        echo '<a class="seo-cta-btn" href="' . seo_e($href) . '"><i class="fa-solid ' . seo_e($icon) . '" aria-hidden="true"></i> ' . seo_e($label) . '</a>';
    }
    echo "</div></div>\n";
}

function render_cta($page) {
    if (($page['cta'] ?? '') === 'contact') {
        echo '<div class="seo-cta-wrap"><div class="container"><a class="seo-cta-btn" href="Contact"><i class="fa-solid fa-phone" aria-hidden="true"></i> Contact reception</a></div></div>';
    } else {
        echo '<div class="seo-cta-wrap"><div class="container"><a class="seo-cta-btn" href="appointment"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i> Request an appointment</a></div></div>';
    }
}
