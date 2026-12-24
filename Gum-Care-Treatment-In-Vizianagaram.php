<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S13');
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
    <li>Plaque and tartar on the teeth</li>
    <li>Irregular brushing, or not cleaning between the teeth</li>
    <li>Smoking or chewing tobacco</li>
    <li>Some health conditions, such as diabetes</li>
    <li>Pregnancy and some medicines</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<ul>
    <li>Bleeding when you brush or eat hard food</li>
    <li>Red, swollen or sore gums</li>
    <li>Bad breath that does not go away</li>
    <li>Gums that pull back from the teeth</li>
    <li>Loose teeth or new gaps</li>
</ul>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Examination:</strong> the dentist checks for plaque, bleeding and loose teeth, and measures the space between the gum and tooth.</li>
    <li><strong>Teeth cleaning:</strong> also called scaling. It removes plaque and hard tartar.</li>
    <li><strong>Deep cleaning:</strong> cleans below the gum line if the disease has gone deeper.</li>
    <li><strong>Review:</strong> the dentist checks healing and bleeding again.</li>
    <li><strong>Gum surgery:</strong> considered only if deep areas do not improve.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Gums may feel tender for a few days.</li>
    <li>Brush twice a day with a soft brush.</li>
    <li>Clean between your teeth every day.</li>
    <li>Avoid tobacco.</li>
    <li>Return for reviews, because gum disease can come back.</li>
</ul>
HTML),
], 'images1/services/services_img/s11.png', 'Gum Care & Treatment in Vizianagaram'); ?>

<?php render_below_boxes('See a dentist quickly if an adult tooth becomes loose or your gums are very sore and swollen.', [
    seo_section('Teeth cleaning or deep cleaning?', seo_table('cleaning-types', ['Question', 'Teeth cleaning', 'Deep cleaning'], [
        ['Where does it clean?', 'Above and along the gum line', 'Below the gum line'],
        ['When is it used?', 'Plaque, tartar and early gum disease', 'Gum disease with deeper spaces'],
        ['Is the area numbed?', 'Usually not needed', 'Often, for comfort'],
    ]), 'cleaning-types'),
    seo_section('What affects the cost?', '<p>The cost depends on whether you need a normal cleaning or deep cleaning, and how many areas need treatment. Ask for an estimate after your examination.</p>'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book a gum check', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
