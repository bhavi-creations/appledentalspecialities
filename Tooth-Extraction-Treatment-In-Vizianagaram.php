<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S04');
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
    <li>Severe decay or a break that cannot be repaired</li>
    <li>Infection that other treatment cannot control</li>
    <li>Very loose teeth caused by gum disease</li>
    <li>A wisdom tooth that is stuck, infected or damaging the next tooth</li>
    <li>Space needed for braces in some cases</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<ul>
    <li>Constant tooth pain</li>
    <li>Swelling around a tooth</li>
    <li>Pain at the back of the mouth</li>
    <li>Difficulty opening your mouth or chewing</li>
</ul>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Check:</strong> the dentist examines the tooth, takes an X-ray if needed and asks about your health and medicines.</li>
    <li><strong>Numbing:</strong> a local anaesthetic numbs the area.</li>
    <li><strong>Removal:</strong> the dentist loosens and removes the tooth. You may feel pressure.</li>
    <li><strong>Surgical removal:</strong> a stuck tooth may need a small cut in the gum and stitches.</li>
    <li><strong>Pressure:</strong> you bite on a pad to help stop the bleeding.</li>
</ol>
<p>Tell the dentist if you take blood thinners. Do not stop them on your own.</p>
HTML),
    seo_box('After treatment', <<<'HTML'
<p>For the first 24 hours:</p>
<ul>
    <li>Do not rinse, spit or touch the area. This protects the blood clot.</li>
    <li>Do not smoke or drink alcohol. Avoid tobacco for as long as you can.</li>
    <li>Avoid hot food and drinks while your mouth is numb.</li>
    <li>Eat soft food and chew on the other side.</li>
</ul>
<p>After 24 hours, rinse gently with warm salt water and brush carefully near the area.</p>
HTML),
], 'images1/services/services_img/s8.png', 'Tooth Extraction in Vizianagaram'); ?>

<?php render_below_boxes('<strong>Go to a hospital immediately</strong> if swelling makes it hard to breathe or swallow.', [
    seo_section('When to call the clinic', '<p>Call if bleeding does not stop, if you have a fever or if pain or swelling gets worse. Pain that increases a few days after removal may be a dry socket. This happens when the blood clot is lost, and it needs treatment.</p>'),
    seo_section('Does every wisdom tooth need removal?', '<p>No. A healthy wisdom tooth that causes no problem can often be left and checked regularly. Removal is considered if there is repeated pain, infection, decay or damage to the next tooth.</p>'),
    seo_section('What affects the cost?', '<p>The cost depends on the tooth, its position, whether surgery is needed and any X-rays. Ask for an estimate after the examination.</p>'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book a tooth check', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
