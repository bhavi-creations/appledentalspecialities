<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S07');
include 'header.php';
?>

<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>

<section class="container mt-5">
    <div class="seo-lead">
        <div class="seo-lead-card">
            <span class="seo-lead-icon" aria-hidden="true"><i class="fa-solid fa-circle-info"></i></span>
            <div class="seo-lead-body">
                <h2 id="crown-bridge-difference" class="seo-lead-title"><?= seo_e($page['subheading']) ?></h2>
                <p><?= seo_e($page['body']) ?></p>
                <?= seo_table('crown-bridge-difference', ['Question', 'Crown', 'Bridge'], [
                    ['Is the tooth still there?', 'Yes, but it is weak or damaged', 'No, there is a gap'],
                    ['What does it do?', 'Covers and protects the tooth', 'Replaces the missing tooth'],
                    ['Are nearby teeth prepared?', 'No', 'Usually yes'],
                ]) ?>
            </div>
        </div>
    </div>
</section>

<?php render_boxes([
    seo_box('Reasons', <<<'HTML'
<ul>
    <li>A large cavity or an old, large filling</li>
    <li>A cracked or worn tooth</li>
    <li>Protection after a root canal</li>
    <li>One or more missing teeth</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<ul>
    <li>Pain when you bite</li>
    <li>A broken or worn tooth</li>
    <li>A gap that affects chewing or speech</li>
    <li>An old crown that is loose or broken</li>
</ul>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Check:</strong> the dentist examines the tooth, gums and bite, and takes an X-ray if needed.</li>
    <li><strong>Preparation:</strong> the tooth is shaped to make space for the crown.</li>
    <li><strong>Record:</strong> a scan or mould is taken for the dental lab.</li>
    <li><strong>Temporary cover:</strong> protects the tooth while the crown or bridge is made.</li>
    <li><strong>Fitting:</strong> the dentist checks the fit, bite and colour, then fixes it.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Avoid hard and sticky food until the final crown is fixed.</li>
    <li>Brush along the gum line.</li>
    <li>Clean under a bridge with the brush or floss the dentist recommends.</li>
    <li>Return if the bite feels high or the crown feels loose.</li>
</ul>
HTML),
], 'images1/services/services_img/crown3.png', 'Dental Crowns & Bridges in Vizianagaram'); ?>

<?php render_below_boxes(null, [
    seo_section('What affects the cost?', '<p>The cost depends on the material, the number of teeth and whether you need a filling or root canal first. Common materials include metal, metal with ceramic, and full ceramic such as zirconia. Ask which ones suit your tooth.</p>'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book a crown or bridge consultation', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
