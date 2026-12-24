<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S09');
include 'header.php';
?>

<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>

<?php render_top_answer($page); ?>

<?php render_boxes([
    seo_box('Reasons', <<<'HTML'
<p>Clear aligners may be considered for:</p>
<ul>
    <li>Crowded or crooked teeth</li>
    <li>Gaps between teeth</li>
    <li>Some bite problems</li>
    <li>People who prefer a less visible option</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<p>Book an assessment if you notice:</p>
<ul>
    <li>Teeth that overlap or have gaps</li>
    <li>Food often getting stuck in the same places</li>
    <li>Upper and lower teeth that do not meet well</li>
    <li>Teeth that have started to move</li>
</ul>
<p>Teeth that move in adulthood may be linked to gum disease. The dentist should check your gums before planning aligners.</p>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Assessment:</strong> the dentist checks your teeth, gums, bite and X-rays.</li>
    <li><strong>Records:</strong> photos and a scan or mould record the position of your teeth.</li>
    <li><strong>Plan:</strong> you see the planned movements, expected time and limits.</li>
    <li><strong>Trays:</strong> you change to a new set after one to two weeks, or as your dentist advises.</li>
    <li><strong>Reviews:</strong> the dentist checks that the teeth are moving as planned.</li>
    <li><strong>Retainer:</strong> you wear a retainer to help hold the new position.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Wear your retainer as advised. Teeth can move back without it.</li>
    <li>Clean the retainer and store it in its case.</li>
    <li>Tell the clinic if the retainer breaks, is lost or feels tight.</li>
    <li>Continue regular dental checks.</li>
</ul>
HTML),
], 'images1/services/services_img/s2.png', 'Clear Aligners in Vizianagaram'); ?>

<?php render_below_boxes(null, [
    seo_section('How many hours a day should I wear aligners?', '<p>Most aligner plans need 20 to 22 hours of wear each day. Remove the trays for meals, drinks other than plain water, brushing and flossing. Wearing them for fewer hours can slow treatment and cause the next tray to fit poorly.</p>'),
    seo_section('Clear aligners or braces?', seo_table('aligners-braces', ['Question', 'Clear aligners', 'Fixed braces'], [
        ['Can you remove them?', 'Yes', 'No'],
        ['How visible are they?', 'Less visible', 'More visible, especially metal braces'],
        ['Do they need daily discipline?', 'Yes, for 20 to 22 hours of wear', 'Yes, for cleaning and food choices'],
        ['What cases do they suit?', 'Selected cases', 'A wider range of cases'],
    ]), 'aligners-braces'),
    seo_section('What affects the cost?', '<p>The cost depends on how much movement you need, the number of trays, the aligner brand and the reviews and retainers included. Ask for a written estimate.</p>'),
    seo_section('Visit Apple Dental Specialities', '<p>The clinic is near Ambatisatram Junction on Phool Baugh Road in Vizianagaram. Bring any earlier dental X-rays or orthodontic records.</p>'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book an aligner assessment', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
