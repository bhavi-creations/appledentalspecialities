<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S11');
include 'header.php';
?>

<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>

<?php render_top_answer($page); ?>

<?php render_boxes([
    seo_box('Reasons', <<<'HTML'
<ul>
    <li>Stains from tea, coffee or tobacco</li>
    <li>Teeth that have darkened with age</li>
    <li>Some medicines</li>
    <li>An injury to a tooth</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<ul>
    <li>Yellow or dull teeth</li>
    <li>Brown stains</li>
    <li>Uneven tooth colour</li>
    <li>One tooth that is darker than the others</li>
</ul>
<p>A single dark tooth needs an examination, because the cause may be inside the tooth.</p>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Check:</strong> the dentist looks for decay, gum disease and sensitivity.</li>
    <li><strong>Cleaning:</strong> removes surface stains and tartar if needed.</li>
    <li><strong>Protection:</strong> the gums are covered to keep the gel away.</li>
    <li><strong>Whitening:</strong> the gel is applied for the planned time.</li>
    <li><strong>Review:</strong> the dentist checks the colour and any sensitivity.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Teeth may be sensitive for a short time. Avoid very hot and very cold food if it hurts.</li>
    <li>Limit tea, coffee and other foods that stain for the first two days.</li>
    <li>Do not smoke or chew tobacco.</li>
    <li>Brush twice a day.</li>
</ul>
HTML),
], 'images1/services/services_img/s7.png', 'Teeth Whitening in Vizianagaram'); ?>

<?php render_below_boxes(null, [
    seo_section('Teeth cleaning or whitening?', seo_table('cleaning-whitening', ['Question', 'Cleaning', 'Whitening'], [
        ['What does it do?', 'Removes plaque, tartar and surface stains', 'Lightens the natural tooth colour'],
        ['Is it needed for gum health?', 'Often', 'No, it is cosmetic'],
        ['Which comes first?', 'Cleaning', 'Whitening, once teeth and gums are healthy'],
    ]), 'cleaning-whitening'),
    seo_section('How long does whitening last?', '<p>Whitening is not permanent. With care it may last for up to about three years. Tea, coffee and tobacco can bring stains back sooner.</p>'),
    seo_section('Who should avoid it?', '<p>Whitening is not recommended for people under 18, or during pregnancy and breastfeeding. Tooth decay and gum disease need treatment first.</p>'),
    seo_section('What affects the cost?', '<p>The cost depends on the whitening method, the number of visits and whether you need cleaning or other treatment first.</p>'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book a whitening check', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
