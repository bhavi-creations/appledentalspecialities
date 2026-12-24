<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S12');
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
    <li>Stained or dull teeth</li>
    <li>Chipped or uneven teeth</li>
    <li>Gaps between teeth</li>
    <li>Missing teeth</li>
    <li>Uneven gums</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<p>You may want advice if you:</p>
<ul>
    <li>Hide your teeth when you smile</li>
    <li>Notice a new or growing gap</li>
    <li>Have several small problems and do not know where to start</li>
</ul>
<p>A new gap in an adult can be a sign of gum disease. Have it checked before any cosmetic work.</p>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Listen:</strong> you tell the dentist what you want to change.</li>
    <li><strong>Check:</strong> the dentist examines your teeth, gums and bite.</li>
    <li><strong>Plan:</strong> you see the steps, time, limits and estimate.</li>
    <li><strong>Treat problems first:</strong> decay and gum disease are treated before cosmetic work.</li>
    <li><strong>Cosmetic treatment:</strong> each step is done in the agreed order.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Follow the care advice for each treatment.</li>
    <li>Wear a retainer if your teeth were moved.</li>
    <li>Avoid tobacco.</li>
    <li>Keep regular checks and cleaning visits.</li>
</ul>
HTML),
], 'images1/services/services_img/s5.png', 'Smile Makeover in Vizianagaram'); ?>

<?php render_below_boxes(null, [
    seo_section('Which treatment fits which concern?', seo_table('smile-concerns', ['Concern', 'Options to discuss'], [
        ['Yellow teeth', 'Cleaning, then whitening'],
        ['Small chip', 'Tooth-coloured repair or a veneer'],
        ['Crooked teeth or gaps', 'Braces or clear aligners'],
        ['Badly damaged tooth', 'Crown'],
        ['Missing tooth', 'Implant or bridge'],
    ]), 'smile-concerns'),
    seo_section('What affects the cost?', '<p>The cost depends on the treatments chosen, the materials and the number of teeth. Ask for an estimate for each step, so that you can decide what to do first.</p>'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book a smile consultation', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
