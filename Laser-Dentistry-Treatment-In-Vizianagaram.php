<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S10');
include 'header.php';
?>

<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>

<?php render_top_answer($page); ?>

<?php render_boxes([
    seo_box('Reasons', <<<'HTML'
<p>A laser may be considered for:</p>
<ul>
    <li>Some gum treatments</li>
    <li>Gum reshaping</li>
    <li>Small soft tissue procedures in the mouth</li>
    <li>Some whitening treatments</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<p>Book an examination if you have:</p>
<ul>
    <li>Bleeding or swollen gums</li>
    <li>Extra gum tissue around a tooth</li>
    <li>A growth or sore in the mouth that does not heal</li>
</ul>
<p>The dentist first finds the cause and then decides whether a laser is useful.</p>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Examination:</strong> the dentist finds the cause of the problem.</li>
    <li><strong>Choice:</strong> you discuss laser and normal treatment.</li>
    <li><strong>Eye protection:</strong> you and the dental team wear protective glasses.</li>
    <li><strong>Numbing:</strong> used if the procedure needs it.</li>
    <li><strong>Laser use:</strong> the light is directed at the selected area.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Follow the food and cleaning advice for your procedure.</li>
    <li>Avoid spicy or hard food if the area is sore.</li>
    <li>Do not use tobacco while the area heals.</li>
    <li>Return for your review.</li>
</ul>
HTML),
], 'images1/services/services_img/s4.png', 'Laser Dentistry in Vizianagaram'); ?>

<?php render_below_boxes(null, [
    seo_section('Laser or normal treatment?', seo_table('laser-comparison', ['Question', 'Laser', 'Normal instruments'], [
        ['Where is it useful?', 'Selected gum and soft tissue procedures', 'Most dental treatment'],
        ['Is there bleeding?', 'Often less in soft tissue procedures', 'Depends on the procedure'],
        ['Can it treat every case?', 'No', 'A wider range of cases'],
    ]), 'laser-comparison'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Ask if laser treatment suits you', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
