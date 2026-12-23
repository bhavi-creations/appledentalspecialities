<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S06');
include 'header.php';
?>


<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>


<section class="mt-5">
    <div class="container">
        <?php render_page_lead($page); ?>
    </div>
</section>

<!-- <section class="my-5 dental-steps">

<div class="container mt-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="overflow-hidden">
                    <img src="images1/services/services_img/gumsergery.png" class="card-img-top" alt="Image 1">
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title">Step 1:</h5>
                    <p class="card-text"> The dentist numbs the area and makes small incisions to access the gums.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="overflow-hidden">
                    <img src="images1/services/services_img/28.png" class="card-img-top" alt="Image 2">
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title">Step 2:</h5>
                    <p class="card-text"> Diseased tissue is removed, and the gums are reshaped or grafted if needed.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="overflow-hidden">
                    <img src="images1/services/services_img/29.png" class="card-img-top" alt="Image 3">
                </div>
                <div class="card-body text-center">
                    <h5 >Step 3:</h5>
                    <p class="card-text">The gums are sutured back in place, and proper aftercare ensures healing</p>
                </div>
            </div>
        </div>
    </div>
</div>


</section> -->


    <section class="my-5   service_bg_page" aria-labelledby="patient-questions">
        <div class="container my-4 dental-steps">
        <h2 id="patient-questions" class="text-center mb-4">Common questions</h2>
            <!-- Row 1: 1st and 3rd columns with cards, 2nd column is empty -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                        <h3 class="card-title h5"><?= seo_e($page['faq'][0][0]) ?></h3>
                        <p class="card-text"><?= seo_e($page['faq'][0][1]) ?></p>
                    </div>
                    </div>
                </div>
                <div class="col-md-4 empty-column">
                    <!-- Empty -->
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                        <h3 class="card-title h5"><?= seo_e($page['faq'][1][0]) ?></h3>
                        <p class="card-text"><?= seo_e($page['faq'][1][1]) ?></p>
                    </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: 1st and 3rd columns are empty, 2nd column contains an image -->
            <div class="row">
                <div class="col-md-4 empty-column">
                    <!-- Empty -->
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <!-- <img src="images1/services/1.png" class="card-img-top" alt="Image"> -->
                        <img src="images1/services/services_img/s12.png" class="card-img-top" alt="Gum Surgery in Vizianagaram">
                        <!-- <div class="card-body">
                        <img src="images1/services/1.png" alt="" class="img-fluid">
                    </div> -->
                    </div>
                </div>
                <div class="col-md-4 empty-column">
                    <!-- Empty -->
                </div>
            </div>

            <!-- Row 3: 1st and 3rd columns with cards, 2nd column is empty -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                        <h3 class="card-title h5"><?= seo_e($page['faq'][2][0]) ?></h3>
                        <p class="card-text"><?= seo_e($page['faq'][2][1]) ?></p>
                    </div>
                    </div>
                </div>
                <div class="col-md-4 empty-column">
                    <!-- Empty -->
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                        <h3 class="card-title h5"><?= seo_e($page['faq'][3][0]) ?></h3>
                        <p class="card-text"><?= seo_e($page['faq'][3][1]) ?></p>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php render_related($page); render_cta($page); ?>





<?php include 'footer.php'; ?>