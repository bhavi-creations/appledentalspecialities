<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S15');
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
    <li>To find decay early</li>
    <li>To learn the right way to brush</li>
    <li>To check how the teeth and jaws are growing</li>
    <li>To help the child feel comfortable at a dental clinic</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<ul>
    <li>White, brown or black spots on a tooth</li>
    <li>Tooth pain, or crying while eating</li>
    <li>Food often getting stuck</li>
    <li>Swelling or a pimple on the gum</li>
    <li>A tooth broken in a fall</li>
</ul>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Check-up:</strong> the dentist looks at the teeth, gums and bite.</li>
    <li><strong>Prevention:</strong> fluoride or a protective coating on the back teeth, if the child needs it.</li>
    <li><strong>Cavity care:</strong> a filling or other treatment to save the tooth.</li>
    <li><strong>Follow-up:</strong> the dentist suggests when to return.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>If the mouth is numb, make sure your child does not bite the lip or cheek.</li>
    <li>Offer soft food until the numbness goes.</li>
    <li>Continue brushing twice a day.</li>
    <li>Limit sweets and sugary drinks, especially at bedtime.</li>
</ul>
HTML),
], 'images1/services/services_img/s1.png', 'Child Dental Care in Vizianagaram'); ?>

<?php render_below_boxes('See a dentist the same day for facial swelling or an injured tooth. Go to a hospital if the child has trouble breathing or swallowing.', [
    seo_section('How much toothpaste should a child use?', seo_table('toothpaste-amount', ['Age', 'Fluoride toothpaste'], [
        ['First tooth to 3 years', 'A smear, the size of a grain of rice'],
        ['3 to 6 years', 'The size of a pea'],
    ]) . '<p class="mt-3">An adult should put the paste on the brush and help with brushing.</p>', 'toothpaste-amount'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book a child’s dental check', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
