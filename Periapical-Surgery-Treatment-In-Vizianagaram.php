<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S05');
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
    <li>Infection that remains after a root canal</li>
    <li>A root canal that cannot be repeated through the top of the tooth</li>
    <li>A problem near the root tip that needs a closer look</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<ul>
    <li>Pain or tenderness in a tooth that already had a root canal</li>
    <li>Swelling or a pimple on the gum</li>
    <li>Pain when biting</li>
    <li>No pain, but an area of infection on an X-ray</li>
</ul>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Check:</strong> the dentist reviews the tooth, its crown, the gums and X-rays or a scan.</li>
    <li><strong>Numbing:</strong> a local anaesthetic numbs the area.</li>
    <li><strong>Opening:</strong> a small cut is made in the gum.</li>
    <li><strong>Removal:</strong> infected tissue and the root tip are removed.</li>
    <li><strong>Sealing:</strong> the end of the root may be sealed, and the gum is stitched.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Take medicines as prescribed.</li>
    <li>Eat soft food and keep the area clean as advised.</li>
    <li>Do not smoke or pull your lip to look at the stitches.</li>
    <li>Attend reviews. The bone around the root heals over several months.</li>
</ul>
<p>Call the clinic if swelling increases, bleeding does not stop or you have a fever.</p>
HTML),
], 'images1/services/services_img/s13.png', 'Periapical Surgery in Vizianagaram'); ?>

<?php render_below_boxes(null, [
    seo_section('Repeat root canal or surgery?', seo_table('root-end-comparison', ['Question', 'Repeat root canal', 'Root end surgery'], [
        ['How is the root reached?', 'Through the tooth', 'Through the gum'],
        ['When is it considered?', 'The canals can be reached and cleaned again', 'The canals cannot be reached, or infection remains'],
        ['Are there stitches?', 'No', 'Usually yes'],
    ]), 'root-end-comparison'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book a review of your treated tooth', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
