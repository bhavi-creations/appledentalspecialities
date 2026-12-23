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
                <?php render_page_lead($page); ?>
            </div>
        </div>
    </div>
</section>

<?php render_page_faq($page); ?>

<?php render_related($page); render_cta($page); ?>

<?php include 'footer.php'; ?>
