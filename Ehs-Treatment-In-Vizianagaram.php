<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S17');
include 'header.php';
?>
<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>

<section class="my-5 ">
    <div class="container ">
        <div class="row">
            <div class="col-md-6 col-12 mb-2">
                <img src="images1/services/services_img/ehs.png" alt="EHS Dental Treatment in Vizianagaram" class="img-fluid" style="border-radius: 5px;">
            </div>
            <div class="col-md-6 col-12 mt-2">
                <div class="seo-lead">
                    <div class="seo-lead-card">
                        <span class="seo-lead-icon" aria-hidden="true"><i class="fa-solid fa-circle-info"></i></span>
                        <div class="seo-lead-body">
                            <h2 class="seo-lead-title"><?= seo_e($page['subheading']) ?></h2>
                            <p><?= seo_e($page['body']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php render_below_boxes(null, [
    seo_section('What is EHS?', '<p>The Employees Health Scheme is an Andhra Pradesh government scheme. It provides cashless treatment for listed procedures at approved hospitals. Dr. NTR Vaidya Seva Trust runs the scheme.</p>'),
    seo_section('Who can use it?', <<<'HTML'
<p>The scheme is mainly for:</p>
<ul>
    <li>Regular state government employees</li>
    <li>Eligible employees of local bodies</li>
    <li>Service pensioners and family pensioners</li>
    <li>Eligible family members listed under the scheme</li>
</ul>
<p>People already covered by some other schemes, such as CGHS or ESIS, may not be eligible.</p>
HTML),
    seo_section('Which dental treatments are covered?', <<<'HTML'
<p>Coverage depends on the current EHS rules and the treatment the dentist recommends. After your examination, the EHS desk can tell you whether that treatment needs approval.</p>
<p>A treatment offered at the clinic is not always covered by EHS. Ask for the covered amount, any amount you must pay and the approval status in writing.</p>
HTML),
    seo_section('What should I bring?', <<<'HTML'
<ul>
    <li>Your EHS health card or EHS ID</li>
    <li>A government photo ID</li>
    <li>Employee or pensioner details, if requested</li>
    <li>Earlier dental X-rays, prescriptions and records</li>
    <li>A list of medicines you take</li>
</ul>
<p>Bring these to the clinic. The EHS desk will tell you if your case needs any other document. Do not send ID numbers or documents through the website form.</p>
HTML),
    seo_section('How it works', <<<'HTML'
<ol>
    <li><strong>Contact the clinic</strong> and say that you want to use EHS.</li>
    <li><strong>Visit the EHS desk</strong> with your health card and records.</li>
    <li><strong>Meet the dentist</strong> for an examination and treatment advice.</li>
    <li><strong>Wait for approval</strong> if your treatment needs it.</li>
    <li><strong>Start treatment</strong> after the EHS desk confirms approval.</li>
    <li><strong>Keep your records</strong> and attend follow-up visits.</li>
</ol>
HTML),
    seo_section('Visit Apple Dental Specialities', '<p>The clinic is on the first floor of A.G. Complex, Phool Baugh Road, near Ambatisatram Junction in Vizianagaram.</p>'),
]); ?>

<?php render_page_faq($page); ?>
<?php render_buttons([
    ['Call the clinic', 'tel:+918922273430', 'fa-phone'],
    ['Book an appointment', seo_href('S30'), 'fa-calendar-check'],
]); ?>
<?php render_related($page); ?>

<?php include 'footer.php'; ?>
