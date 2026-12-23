<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S02');
include 'header.php';

?>

<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>


<!-- <section class="mt-5">
    <div class="container">
        <h1>Root Canal Treatment</h1>
        <p>A root canal is a procedure to save a damaged or infected tooth by removing the infected pulp. It helps relieve pain, prevents further infection, and restores normal tooth function. The treated tooth is then sealed and often covered with a crown for protection.</p>
    </div>
</section> -->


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
                        <img src="images1/services/services_img/rootcanal1.png" class="card-img-top" alt="Image 1">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">Step 1:</h5>
                        <p class="card-text"> The dentist removes the infected pulp and cleans the root canals thoroughly.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="overflow-hidden">
                        <img src="images1/services/services_img/rootcanal2.png" class="card-img-top" alt="Image 2">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">Step 2:</h5>
                        <p class="card-text"> The cleaned canals are filled with a biocompatible material to prevent reinfection.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="overflow-hidden">
                        <img src="images1/services/services_img/rootcanal.png" class="card-img-top" alt="Image 3">
                    </div>
                    <div class="card-body text-center">
                        <h5>Step 3:</h5>
                        <p class="card-text"> A dental crown is placed over the tooth to restore its strength and appearance.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    

</section> -->

<section class="my-5 service_bg_page" aria-labelledby="patient-questions">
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



                    <!-- <div class="card-body">
                        <h5 class="card-title"> <strong>Reasons</strong> </h5>
                        <p class="card-text text-left">
                            1) Deep tooth decay reaching the pulp, causing infection <br>
                            2) Cracked or damaged tooth allowing bacteria to enter</p>
                    </div> -->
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


                    <!-- <div class="card-body">
                        <h5 class="card-title"> <strong>Symptoms</strong></h5>
                        <p class="card-text">1) Persistent pain or sensitivity to hot and cold <br>
                            2) Swelling or abscess near the affected tooth</p>
                    </div> -->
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
                    <img src="images1/services/services_img/rootcanal.jpg" class="card-img-top" alt="Root Canal Treatment in Vizianagaram">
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



                    <!-- <div class="card-body">
                        <h5 class="card-title"> <strong>Treatment</strong></h5>
                        <p class="card-text">
                            1) Removal of infected pulp and cleaning of root canals <br>
                            2) Sealing the tooth and placing a crown for protection</p>
                    </div> -->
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

                    <!-- <div class="card-body">
                        <h5 class="card-title"> <strong>After Treatment</strong> </h5>
                        <p class="card-text">
                            1) Avoid hard foods and maintain proper oral hygiene <br>
                            2) Follow up with the dentist for monitoring and crown placement</p>
                    </div> -->



                </div>
            </div>
        </div>
    </div>
</section>

<?php render_related($page); render_cta($page); ?>


<?php include 'footer.php'; ?>