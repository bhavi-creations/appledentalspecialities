<?php
// Approved by Bhavi Creations (24 Dec 2026). Check on the test site before it goes live. Covers examination and referral only.
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S16');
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
    <li>A mouth ulcer that does not heal</li>
    <li>A lump in the mouth, lip, jaw or neck</li>
    <li>Swelling from a dental infection</li>
    <li>An injury to the face or jaw</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<ul>
    <li>An ulcer that lasts more than three weeks</li>
    <li>A red or white patch in the mouth</li>
    <li>Difficulty swallowing, or a change in your voice</li>
    <li>A lump that does not go away</li>
    <li>Difficulty opening your mouth</li>
</ul>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Examination:</strong> the dentist checks your mouth, jaw and neck.</li>
    <li><strong>Tests:</strong> an X-ray, scan or tissue test may be advised.</li>
    <li><strong>Dental care:</strong> a dental cause is treated if one is found.</li>
    <li><strong>Referral:</strong> you are referred to a specialist or hospital if you need further tests or surgery.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Keep every specialist appointment.</li>
    <li>Bring your reports to follow-up visits.</li>
    <li>Stop tobacco and limit alcohol.</li>
    <li>Return earlier if the sore or lump changes.</li>
</ul>
HTML),
], 'images1/services/services_img/s3.png', 'Head & Neck Surgery in Vizianagaram'); ?>

<?php render_below_boxes('<strong>Go to a hospital immediately</strong> if swelling makes it hard to breathe or swallow, or after a serious face injury.', []); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book an examination', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
