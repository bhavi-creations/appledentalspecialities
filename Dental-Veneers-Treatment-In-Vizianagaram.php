<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S08');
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
    <li>Stains that whitening cannot remove</li>
    <li>Small chips</li>
    <li>Small gaps</li>
    <li>Teeth that look uneven or short</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<ul>
    <li>Visible chips or worn edges</li>
    <li>Uneven colour</li>
    <li>Spaces between front teeth</li>
</ul>
<p>Treat tooth decay, gum disease and pain before planning veneers.</p>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Check:</strong> the dentist examines your teeth, gums and bite.</li>
    <li><strong>Plan:</strong> you discuss the colour, shape and other options.</li>
    <li><strong>Preparation:</strong> a thin layer of enamel is usually removed. Enamel does not grow back.</li>
    <li><strong>Record:</strong> a scan or mould is taken for porcelain veneers.</li>
    <li><strong>Fitting:</strong> the dentist checks the look and fit, then fixes the veneer.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Do not bite nails, pens or hard food.</li>
    <li>Brush and clean between your teeth every day.</li>
    <li>Tell the dentist if you grind your teeth. You may need a night guard.</li>
    <li>Keep regular checks.</li>
</ul>
HTML),
], 'images1/services/services_img/s9.png', 'Dental Veneers in Vizianagaram'); ?>

<?php render_below_boxes(null, [
    seo_section('Porcelain or composite?', seo_table('veneer-materials', ['Question', 'Porcelain', 'Composite'], [
        ['How many visits?', 'More than one', 'Often one'],
        ['Does it stain?', 'Less easily', 'More easily'],
        ['How long does it last on average?', 'About 10 to 15 years', 'About 5 to 7 years'],
    ]), 'veneer-materials'),
    seo_section('What affects the cost?', '<p>The cost depends on the material, the number of teeth and any treatment needed first.</p>'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book a veneer consultation', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
