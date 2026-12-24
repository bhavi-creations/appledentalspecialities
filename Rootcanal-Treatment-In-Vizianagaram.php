<?php
require_once __DIR__ . '/includes/page-sections.php';
$page = seo_page('S02');
$extra_head = <<<'HTML'
<style>
    .root-canal-steps {
        display: grid;
        gap: 1.5rem;
    }
    .root-canal-steps p { font-size: inherit; margin-bottom: 1rem; }
    .root-canal-steps .card-body > :last-child { margin-bottom: 0; }
    @media (min-width: 768px) {
        .root-canal-steps { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .root-canal-image { grid-column: 2; grid-row: 1 / 3; }
    }
</style>
HTML;
include 'header.php';

?>

<section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h1 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;"><?= seo_e($page['h1']) ?></h1>
</section>

<section class="container mt-5">
    <div class="seo-lead">
        <div class="seo-lead-card">
            <span class="seo-lead-icon" aria-hidden="true"><i class="fa-solid fa-circle-info"></i></span>
            <div class="seo-lead-body">
                <h2 class="seo-lead-title"><?= seo_e($page['subheading']) ?></h2>
                <p><?= seo_e($page['body']) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="my-5 service_bg_page">
    <div class="container my-4 dental-steps root-canal-steps">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title h5 text-start">Reasons</h2>
                <p>The soft tissue inside a tooth can become infected or damaged because of:</p>
                <ul>
                    <li>Deep tooth decay</li>
                    <li>A cracked or broken tooth</li>
                    <li>A leaking or damaged filling</li>
                    <li>An injury to the tooth</li>
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 class="card-title h5 text-start">Symptoms</h2>
                <p>You may notice one or more of these signs:</p>
                <ul>
                    <li>Tooth pain that continues or wakes you at night</li>
                    <li>Pain when you bite or chew</li>
                    <li>Sensitivity to hot or cold that does not settle quickly</li>
                    <li>Swelling or a pimple on the gum near the tooth</li>
                    <li>A tooth that has become darker</li>
                </ul>
                <p>These signs can have other causes. A dentist needs to examine the tooth, and an X-ray may be needed, before recommending a root canal.</p>
            </div>
        </div>

        <div class="card root-canal-image">
            <img loading="lazy" src="images1/services/services_img/rootcanal.jpg" class="card-img-top" alt="Root Canal Treatment in Vizianagaram">
        </div>

        <div class="card">
            <div class="card-body">
                <h2 class="card-title h5 text-start">Treatment</h2>
                <ol>
                    <li><strong>Examination:</strong> the dentist checks the tooth and takes an X-ray if needed.</li>
                    <li><strong>Numbing:</strong> a local anaesthetic numbs the area.</li>
                    <li><strong>Cleaning:</strong> the dentist opens the tooth, removes the damaged tissue and cleans the canals.</li>
                    <li><strong>Filling:</strong> the canals are filled and sealed.</li>
                    <li><strong>Protection:</strong> a filling or crown restores the tooth.</li>
                </ol>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 class="card-title h5 text-start">After treatment</h2>
                <ul>
                    <li>Do not chew on the tooth until it has its final filling or crown.</li>
                    <li>Wait until the numbness has gone before eating hot food.</li>
                    <li>Brush twice a day and clean between your teeth.</li>
                    <li>Attend the visit for the final filling or crown.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<div class="container seo-lead-body">
    <aside class="seo-lead-card">
        <p><strong>Get urgent medical help</strong> if swelling affects your breathing, swallowing, speaking or eye.</p>
    </aside>

    <section class="mt-5">
        <h2 class="seo-related-title">How many visits are needed?</h2>
        <p>Many root canals need two or more visits. Some teeth can be treated in one visit. The number depends on the infection, the shape of the roots and the final filling or crown. Your dentist will explain the plan after the examination.</p>
    </section>

    <section class="mt-5">
        <h2 class="seo-related-title">Is root canal treatment painful?</h2>
        <p>The tooth is numbed before treatment, so you should not feel pain during the procedure. Tell the dentist if you feel anything. The area may be sore for a few days afterwards. Call the clinic if pain or swelling gets worse.</p>
    </section>

    <section class="mt-5">
        <h2 id="root-canal-comparison" class="seo-related-title">Root canal or tooth extraction?</h2>
        <div class="table-responsive">
            <table class="table table-bordered mb-0" aria-labelledby="root-canal-comparison">
                <thead>
                    <tr>
                        <th scope="col">Question</th>
                        <th scope="col">Root canal</th>
                        <th scope="col">Extraction</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">What happens to the tooth?</th>
                        <td>It is kept</td>
                        <td>It is removed</td>
                    </tr>
                    <tr>
                        <th scope="row">When is it considered?</th>
                        <td>The tooth can still be repaired</td>
                        <td>The tooth cannot be repaired</td>
                    </tr>
                    <tr>
                        <th scope="row">What may follow?</th>
                        <td>A filling or crown</td>
                        <td>An implant, bridge or denture</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-5">
        <h2 class="seo-related-title">What affects the cost?</h2>
        <p>The cost depends on which tooth is treated, how many canals it has, whether it was treated before and whether it needs a crown. Ask for a written estimate after your examination.</p>
    </section>

    <section class="mt-5">
        <h2 class="seo-related-title">Root canal treatment under EHS</h2>
        <p>Apple Dental Specialities receives patients using the Employees Health Scheme. Bring your health card and ask the EHS desk to confirm eligibility and approval before treatment. Read more about <strong><a href="<?= seo_e(seo_href('S17')) ?>">EHS dental treatment</a></strong>.</p>
    </section>

    <section class="mt-5">
        <h2 class="seo-related-title">Visit Apple Dental Specialities</h2>
        <p>The clinic is on the first floor of A.G. Complex, Phool Baugh Road, near Ambatisatram Junction in Vizianagaram. Dr. Kalyan Chakravarty, BDS, founded the clinic in 2010 and has training in rotary endodontics, a method that uses powered instruments to clean root canals.</p>
    </section>
</div>

<?php render_page_faq($page); ?>

<div class="seo-cta-wrap pt-4">
    <div class="container">
        <a class="seo-cta-btn" href="<?= seo_e(seo_href('S30')) ?>"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i> Book an appointment</a>
    </div>
</div>

<?php render_related($page); ?>
<?php include 'footer.php'; ?>
