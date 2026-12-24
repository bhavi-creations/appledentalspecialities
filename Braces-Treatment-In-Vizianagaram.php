<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S35');
include 'header.php';
?>

<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>

<?php render_top_answer($page); ?>

<?php
// No braces photo exists on the website yet (only a small menu icon). Per the content file,
// the centre picture waits for Bhavi Creations to supply one; set $braces_img when it arrives.
$braces_img = null;
render_boxes([
    seo_box('When should I ask about braces?', <<<'HTML'
<ul>
    <li>Teeth are crooked, crowded or widely spaced</li>
    <li>Upper front teeth stick out</li>
    <li>Upper and lower teeth do not meet well</li>
    <li>Biting or cleaning is difficult because of tooth position</li>
</ul>
HTML),
    seo_box('Treatment steps', <<<'HTML'
<ol>
    <li><strong>Assessment:</strong> the dentist checks your teeth, gums, bite and X-rays.</li>
    <li><strong>Plan:</strong> you discuss the type of braces, time, cost and whether any teeth need to be removed.</li>
    <li><strong>Fitting:</strong> brackets are fixed to the teeth and connected with a wire.</li>
    <li><strong>Adjustments:</strong> regular visits keep the teeth moving safely.</li>
    <li><strong>Retainer:</strong> you wear one after the braces are removed.</li>
</ol>
HTML),
    seo_box('How long do braces take?', <<<'HTML'
<p>Many patients wear braces for about 18 to 24 months. Simple cases can take less time and complex cases can take longer. Missed visits and broken brackets can also delay treatment.</p>
HTML),
    seo_box('Caring for braces', <<<'HTML'
<ul>
    <li>Brush after meals and clean around each bracket.</li>
    <li>Avoid hard and sticky food.</li>
    <li>Do not open packets or bottles with your teeth.</li>
    <li>Call the clinic if a wire pokes you or a bracket comes loose.</li>
</ul>
HTML),
], $braces_img, 'Dental Braces in Vizianagaram'); ?>

<?php render_below_boxes(null, [
    seo_section('Types of braces', seo_table('braces-types', ['Type', 'What to know'], [
        ['Metal braces', 'Strong and suitable for many cases, but easy to see'],
        ['Ceramic braces', 'Closer to tooth colour, but may break more easily than metal'],
        ['Clear aligners', 'Removable trays that suit selected cases'],
    ]) . '<p class="mt-3">Ask the dentist which types are available and suitable for your case.</p>', 'braces-types'),
    seo_section('Can adults have braces?', '<p>Yes. Adults can have braces if their teeth, gums and bone are healthy enough. Gum disease and decay should be treated first.</p>'),
    seo_section('What affects the cost?', '<p>The cost depends on the type of braces, the bite problem, the treatment time and the retainer. Ask whether X-rays, reviews and repairs are included.</p>'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book a braces assessment', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
