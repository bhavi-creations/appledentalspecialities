<?php
// Approved by Bhavi Creations (24 Dec 2026). Check on the test site before it goes live.
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S14');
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
    <li>Personal style</li>
    <li>A special occasion</li>
</ul>
HTML),
    seo_box('Symptoms to check first', <<<'HTML'
<p>Tooth jewellery is not suitable while you have tooth decay, gum disease, weak enamel or sensitive teeth.</p>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Check:</strong> the dentist examines the tooth and gum.</li>
    <li><strong>Discussion:</strong> you hear the risks and how the gem will be removed.</li>
    <li><strong>Fixing:</strong> the gem is attached with dental material if the dentist finds it suitable.</li>
    <li><strong>Review:</strong> the dentist checks the tooth and gum later.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Brush carefully around the gem.</li>
    <li>Avoid hard and sticky food.</li>
    <li>Do not pull at a loose gem. Ask a dentist to remove it.</li>
    <li>Have the tooth checked regularly.</li>
</ul>
HTML),
], 'images1/services/services_img/s6.png', 'Tooth Jewellery in Vizianagaram'); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Ask a dentist', seo_href('S18'), 'fa-phone']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
