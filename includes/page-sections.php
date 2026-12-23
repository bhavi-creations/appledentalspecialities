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

function render_cta($page) {
    if (($page['cta'] ?? '') === 'contact') {
        echo '<div class="seo-cta-wrap"><div class="container"><a class="seo-cta-btn" href="Contact"><i class="fa-solid fa-phone" aria-hidden="true"></i> Contact reception</a></div></div>';
    } else {
        echo '<div class="seo-cta-wrap"><div class="container"><a class="seo-cta-btn" href="appointment"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i> Request an appointment</a></div></div>';
    }
}
