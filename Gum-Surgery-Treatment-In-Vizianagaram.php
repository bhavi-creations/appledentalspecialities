<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S06');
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
    <li>Deep spaces between the gum and tooth that remain after cleaning</li>
    <li>Gums that have pulled back and exposed the root</li>
    <li>Bone loss around teeth</li>
    <li>Extra gum tissue that makes cleaning difficult</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<ul>
    <li>Bleeding or swelling that keeps coming back</li>
    <li>Teeth that look longer</li>
    <li>Loose teeth</li>
    <li>Bad breath that does not go away</li>
</ul>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Check:</strong> the dentist measures the spaces around the teeth and reviews X-rays.</li>
    <li><strong>Cleaning first:</strong> normal or deep cleaning is usually done before surgery is considered.</li>
    <li><strong>Numbing:</strong> a local anaesthetic numbs the area.</li>
    <li><strong>Surgery:</strong> the gum may be lifted for cleaning, reshaped or covered with a graft.</li>
    <li><strong>Stitches:</strong> the gum is placed back and stitched if needed.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Take medicines exactly as prescribed.</li>
    <li>Eat soft food and avoid chewing on that side.</li>
    <li>Clean the area only as the dentist advises.</li>
    <li>Do not smoke or chew tobacco.</li>
    <li>Attend every review.</li>
</ul>
<p>Call the clinic if bleeding does not stop, swelling increases or you have a fever.</p>
HTML),
], 'images1/services/services_img/s12.png', 'Gum Surgery in Vizianagaram'); ?>

<?php render_below_boxes(null, [
    seo_section('Types of gum surgery', seo_table('gum-surgery-types', ['Type', 'Purpose'], [
        ['Flap surgery', 'Lifts the gum to clean the roots and deep areas'],
        ['Gum graft', 'Covers an exposed root'],
        ['Gum reshaping', 'Removes or shapes extra gum'],
    ]), 'gum-surgery-types'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book a gum assessment', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
