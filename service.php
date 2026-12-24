<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S34');
include 'header.php';
?>

<!-- Hero Section -->
<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/services/services_img/treatments.png'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>

<style>
</style>

<!-- Services Section -->
<section class="services-section" id="services">
    <div class="dsdl1-section-heading">

        <h4 class="text-primary section-subtitle">COMPREHENSIVE SPECIALITIES NEAR YOU</h4>
        <?php render_page_lead($page); ?>


    </div>


    <div class="container">
        <div class="row">

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Rootcanal-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/1.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S02']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S02']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Dental-Implants-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/2.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S03']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S03']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Tooth-Extraction-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/3.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S04']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S04']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Periapical-Surgery-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/4.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S05']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S05']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Gum-Surgery-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/5.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S06']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S06']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Dental-Crown-Bridge-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/6.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S07']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S07']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Dental-Veneers-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/7.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S08']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S08']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Clear-Aligners-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/8.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S09']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S09']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Braces-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <?php /* No braces photo on the site yet: add an <img loading="lazy"> here when Bhavi Creations supplies one. */ ?>
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S35']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S35']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Laser-Dentistry-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/9.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S10']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S10']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Teeth-Whitening-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/10.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S11']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S11']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Smile-Makeover-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/11.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S12']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S12']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Gum-Care-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/12.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S13']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S13']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Teeth-Jewellery-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/13.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S14']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S14']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Child-Pediatric-Dental-Care-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/14.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S15']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S15']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Head-Neck-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/15.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S16']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S16']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="Ehs-Treatment-In-Vizianagaram" class="anchor_tag">
                    <div class="service-box" id="">
                        <img loading="lazy" src="images1/services/16.png" alt="Routine Checkups" class="img-fluid">
                        <div class="service-content">
                            <h3 class="service-title"><?= seo_e($PAGES['S17']['name']) ?></h3>
                            <p class="service-description"><?= seo_e(seo_first_sentence($PAGES['S17']['intro'])) ?><br>
                                <span class="highlight" aria-hidden="true">Know more </span><i class="highlight fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </p>

                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>


</section>

<?php render_page_faq($page); ?>
<?php render_related($page); ?>

<?php include 'footer.php'; ?>