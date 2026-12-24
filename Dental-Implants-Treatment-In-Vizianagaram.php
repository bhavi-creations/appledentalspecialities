<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S03');
include 'header.php';
?>

<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>

<?php render_top_answer($page); ?>

<?php render_boxes([
    seo_box('Reasons', <<<'HTML'
<p>An implant may be considered if:</p>
<ul>
    <li>You have lost one or more teeth because of decay, gum disease or injury</li>
    <li>A denture feels loose or uncomfortable</li>
    <li>You want to replace a tooth without cutting the teeth beside the gap</li>
</ul>
HTML),
    seo_box('Symptoms', <<<'HTML'
<p>A missing tooth may cause:</p>
<ul>
    <li>Difficulty chewing on one side</li>
    <li>Changes in speech</li>
    <li>Nearby teeth moving into the gap</li>
    <li>Loss of jawbone where the tooth used to be</li>
</ul>
HTML),
    seo_box('Treatment', <<<'HTML'
<ol>
    <li><strong>Planning:</strong> the dentist checks your gums, bite and medical history. X-rays or a 3D scan show the bone.</li>
    <li><strong>Preparation:</strong> a damaged tooth may need to be removed. Some patients need extra bone, called a bone graft.</li>
    <li><strong>Placement:</strong> the dentist numbs the area and places the implant in the jaw.</li>
    <li><strong>Healing:</strong> the bone joins firmly with the implant.</li>
    <li><strong>Final tooth:</strong> the dentist fits a connector and then the crown, bridge or denture.</li>
</ol>
HTML),
    seo_box('After treatment', <<<'HTML'
<ul>
    <li>Follow the food and cleaning instructions from the dentist.</li>
    <li>Do not smoke while the area is healing.</li>
    <li>Brush and clean around the implant every day.</li>
    <li>Keep your review visits, even if there is no pain.</li>
</ul>
<p>Call the clinic if you have increasing pain, swelling, bleeding, fever or an implant that feels loose.</p>
HTML),
], 'images1/services/services_img/s10.png', 'Dental Implants in Vizianagaram'); ?>

<?php render_below_boxes(null, [
    seo_section('Who can have an implant?', '<p>You may be suitable if your gums are healthy, your jaw has finished growing and there is enough bone. Tell the dentist about diabetes, smoking, pregnancy, past radiation treatment and every medicine you take. These can affect planning and healing.</p>'),
    seo_section('How long does implant treatment take?', '<p>Implant treatment often takes several months because the bone needs time to heal. It can take longer if you need a tooth removed or a bone graft. Your dentist will give you a timeline after checking your scan and general health.</p>'),
    seo_section('Implant, bridge or denture?', seo_table('implant-comparison', ['Question', 'Implant', 'Bridge', 'Removable denture'], [
        ['Is surgery needed?', 'Yes', 'Usually no', 'Usually no'],
        ['Are nearby teeth cut?', 'Usually no', 'Usually yes', 'Usually no'],
        ['Can you remove it?', 'A single implant tooth stays fixed', 'No', 'Yes'],
        ['How long does it take?', 'Often several months', 'Usually less time than an implant', 'Varies'],
    ]) . '<p class="mt-3">The best choice depends on the gap, your nearby teeth, bone, health and budget.</p>', 'implant-comparison'),
    seo_section('What affects the cost?', '<p>The cost depends on the number of implants, the implant system, the type of crown and whether you need a bone graft. Ask for a written estimate that lists each part.</p>'),
    seo_section('Visit Apple Dental Specialities', '<p>The clinic is near Ambatisatram Junction on Phool Baugh Road in Vizianagaram. Dr. Kalyan Chakravarty, BDS, founded the clinic in 2010 and has training in dental implants. Bring earlier X-rays and a list of your medicines to the first visit.</p>'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([['Book an implant consultation', seo_href('S30'), 'fa-calendar-check']]); ?>
<?php render_related($page); ?>
<?php include 'footer.php'; ?>
