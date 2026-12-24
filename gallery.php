<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S33');
include 'header.php';
?>

    <!-- Hero Section -->
    <section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
        <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
    </section>



    <section class="NR-gallery-section" data-aos="fade-up">
        <div class="col-md-12 text-center d-flex flex-column align-items-center justify-content-center">
            <h4 class="text-primary section-subtitle">TRANSFORMING SMILES EVERY DAY</h4>
            <?php render_page_lead($page); ?>
        </div>
        <div class="container">
            <div class="row g-4">
                <!-- Gallery Item 1 -->
                <div class="col-md-4">
                    <div class="NR-gallery-item">
                        <img loading="lazy" src="images1/before-after1.jpg" alt="Teeth whitening with before and after views" class="img-fluid">
                        <div class="NR-overlay">
                            <div class="NR-overlay-text">Teeth Whitening</div>
                        </div>
                    </div>
                </div>
                <!-- Gallery Item 2 -->
                <div class="col-md-4">
                    <div class="NR-gallery-item">
                        <img loading="lazy" src="images1/before-after2.jpg" alt="Composite restoration with before and after views" class="img-fluid">
                        <div class="NR-overlay">
                            <div class="NR-overlay-text">Composite Restoration</div>
                        </div>
                    </div>
                </div>
                <!-- Gallery Item 3 -->
                <div class="col-md-4">
                    <div class="NR-gallery-item">
                        <img loading="lazy" src="images1/before-after3.jpg" alt="Front tooth gap closure with before and after views" class="img-fluid">
                        <div class="NR-overlay">
                            <div class="NR-overlay-text">Space Closure</div>
                        </div>
                    </div>
                </div>
                <!-- Gallery Item 4 -->
                <div class="col-md-4">
                    <div class="NR-gallery-item">
                        <img loading="lazy" src="images1/before-after4.jpg" alt="Crowns, bridges and veneers with before and after views" class="img-fluid">
                        <div class="NR-overlay">
                            <div class="NR-overlay-text">Crown, Bridges & veneers</div>
                        </div>
                    </div>
                </div>
                <!-- Gallery Item 5 -->
                <div class="col-md-4">
                    <div class="NR-gallery-item">
                        <img loading="lazy" src="images1/before-after5.jpg" alt="Zirconia crown with before and after views" class="img-fluid">
                        <div class="NR-overlay">
                            <div class="NR-overlay-text">Zirconia Crown</div>
                        </div>
                    </div>
                </div>
                <!-- Gallery Item 6 -->
            </div>
        </div>
    </section>

<?php render_page_faq($page); ?>
<?php render_related($page); ?>

<?php include 'footer.php'; ?>