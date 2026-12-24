<?php
require_once 'blog_link_fix.php'; 
// 1. Database Connection
include './db.connection/db_connection.php';

// Identifier capture
$blog_input = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($blog_input)) {
    http_response_code(404);
    echo "<h1 style='color:gold; text-align:center; margin-top:50px;'>Invalid Blog Request</h1>"; echo "<p style='text-align:center;'>Article unavailable. <a href='blogs'>Browse articles</a></p>";
    exit;
}

// 2. Fetch Blog Data
$stmt = $conn->prepare("
    SELECT 
        id, title, slug, main_content, full_content, 
        title_image, main_image, video, 
        telugu_title, telugu_main_content, telugu_full_content,
        section1_image, service, hashtags, keypoints, created_at
    FROM blogs 
    WHERE id = ? OR slug = ?
");

$stmt->bind_param("ss", $blog_input, $blog_input);
$stmt->execute();
$result = $stmt->get_result();
$blog = $result->fetch_assoc();

if (!$blog) {
    http_response_code(404);
    echo "<h1 style='color:gold; text-align:center; margin-top:50px;'>Blog Not Found!</h1>"; echo "<p style='text-align:center;'>Article unavailable. <a href='blogs'>Browse articles</a></p>";
    exit;
}

// Data mapping with Fallback Logic
$blog_id = $blog['id'];
$title = $blog['title'];
$main_content = $blog['main_content'];
$full_content = $blog['full_content'];
$main_image = $blog['main_image'];
$video = $blog['video'];
$telugu_title = !empty($blog['telugu_title']) ? $blog['telugu_title'] : $title;
$telugu_main_content = !empty($blog['telugu_main_content']) ? $blog['telugu_main_content'] : $main_content;
$telugu_full_content = !empty($blog['telugu_full_content']) ? $blog['telugu_full_content'] : $full_content;
// Articles 73, 79 and 81: keep the article title as the only H1. H1s inside the body become H2s; words unchanged.
if (in_array((int) $blog_id, [73, 79, 81], true)) {
    foreach (['main_content', 'full_content', 'telugu_main_content', 'telugu_full_content'] as $part) {
        $$part = preg_replace('~<(/?)h1(?=[\s>])~i', '<$1h2', (string) $$part);
    }
}
$service = $blog['service'];

$stmt->close();

// F3/F4/F5: one head built from the B card for this record, else from the published record.
require_once __DIR__ . "/includes/page-sections.php";
require_once __DIR__ . "/includes/articles-meta.php";
$card = seo_article_for_record($blog["slug"], $blog["id"]);
$plain_title = trim(html_entity_decode(strip_tags((string) $title), ENT_QUOTES, "UTF-8"));
if ($card) {
    [$meta_title, $meta_desc] = $ARTICLE_META[$card["id"]];
    $article_h1 = $card["h1"];
} else {
    $meta_title = $plain_title . " | Apple Dental";
    $meta_desc = mb_substr(trim(preg_replace("/\s+/", " ", html_entity_decode(strip_tags((string) $main_content), ENT_QUOTES, "UTF-8"))), 0, 155);
    $article_h1 = $plain_title;
}
$published_ts = !empty($blog["created_at"]) ? strtotime($blog["created_at"]) : false;
$page = [
    "path"  => "/" . seo_article_href($blog["slug"], $blog["id"]),
    "kind"  => "article",
    "title" => $meta_title,
    "desc"  => $meta_desc,
    "h1"    => $article_h1,
];
if ($published_ts) $page["datePublished"] = date("c", $published_ts);
if (!empty($main_image)) $page["image"] = "https://appledentalspecialities.in/admin/uploads/photos/" . rawurlencode($main_image);
// F8: cover alt from the reviewed image map; empty only where no description is approved.
$coverUrl = !empty($main_image) ? "./admin/uploads/photos/" . rawurlencode($main_image) : "";
$coverAlt = $COVER_ALT[$main_image] ?? "";
$esc = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");

// 3. Fetch Likes/Dislikes
$likes_count = 0;
$dislikes_count = 0;
$count_stmt = $conn->prepare("SELECT reaction, COUNT(*) as total FROM blog_reactions WHERE blog_id = ? GROUP BY reaction");
$count_stmt->bind_param("i", $blog_id);
$count_stmt->execute();
$res = $count_stmt->get_result();
while ($row = $res->fetch_assoc()) {
    if ($row['reaction'] == 'like') $likes_count = $row['total'];
    if ($row['reaction'] == 'dislike') $dislikes_count = $row['total'];
}
$count_stmt->close();

$extra_head = <<<'HTML'
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        body {
            background-color: white ;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .fullblogs_section {
            background-color: white;
            padding-bottom: 50px;
        }

        /* LIVE SERVER FIX: Force Default Gold */
        .content-wrapper {
            color: #051aff !important;
        }

        /* Database nundi vacche default tags ki Gold apply avthundi */
        .content-wrapper p,
        .content-wrapper span,
        .content-wrapper div,
        .content-wrapper li,
        .content-wrapper h1,
        .content-wrapper h2,
        .content-wrapper h3,
        .content-wrapper h4,
        .content-wrapper h5,
        .content-wrapper h6 {
            color: inherit;
        }

        /* Admin panel text editor automatic ga black color (#000000) add chesthe, 
           manamu ikkada Gold tho override chestunnam. 
           But meeru vera colors (Red, Blue etc.) isthe avi work avthayi. */
        .content-wrapper [style*="color: #000000"],
        .content-wrapper [style*="color: rgb(0, 0, 0)"],
        .content-wrapper [style*="color: black"] {
            color: #000000 !important;
        }

        .blog-title {
            color: black;
            font-weight: 800;
        }

        .badge_service_name {
            background-color: gold;
            color: black;
            font-weight: bold;
            border-radius: 5px;
        }

        .lang-btn.active {
            background: gold !important;
            color: black !important;
            border: 2px solid gold !important;
        }

        /* Swiper & Cards */
        .custom-card {
            background: #111;
            border: 1px solid #333;
            transition: 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .custom-card:hover {
            border-color: gold;
        }

        .custom-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        .blog-card-text {
            color: gold;
            text-decoration: none;
            font-size: 14px;
            margin-top: 10px;
        }

        .swiper-slide {
            height: auto !important;
            padding-bottom: 20px;
        }

        .blogs_color {
            color: black !important;
        }

        .fullblogs_section_1 {
            background-color: white !important;
        }
        .header-item .header-text { color: #212529; }
    </style>
HTML;
?>

    <?php include 'header.php'; ?>

    <main class="fullblogs_section">
        <div class="container py-5">
            <div class="d-flex justify-content-center mb-4">
                <button type="button" id="english-btn" class="lang-btn active btn btn-outline-warning" aria-controls="title-en main-en full-en" aria-pressed="true">English</button>
                <button type="button" id="telugu-btn" class="lang-btn ms-3 btn btn-outline-warning" aria-controls="title-te main-te full-te" aria-pressed="false" lang="te">తెలుగు</button>
            </div>

            <?php if (!empty($service)): ?>
                <div class="text-center mb-4">
                    <span class="badge_service_name px-4 py-2"><?= htmlspecialchars($service) ?></span>
                </div>
            <?php endif; ?>

            <div class="text-center mb-5">
                <?php if (!empty($video)): ?>
                    <video controls class="w-100 shadow" style="max-width:800px; border-radius:15px;">
                        <source src="./admin/uploads/videos/<?= $video ?>" type="video/mp4">
                    </video>
                <?php elseif (!empty($coverUrl)): ?>
                    <img class="shadow article-cover" src="<?= $esc($coverUrl) ?>" alt="<?= $esc($coverAlt) ?>" decoding="async" style="max-height:500px; width:auto; border-radius: 15px;">
                <?php endif; ?>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h1 class="blog-title text-center mb-4">
                        <span id="title-en" lang="en"><?= $esc($article_h1) ?></span>
                        <span id="title-te" lang="te" style="display:none;"><?= $telugu_title ?></span>
                    </h1>
                    <?php if ($published_ts): ?>
                        <p class="text-center text-muted mb-4">Published <time datetime="<?= $esc(date('Y-m-d', $published_ts)) ?>"><?= $esc(date('j F Y', $published_ts)) ?></time></p>
                    <?php endif; ?>

                    <div class="content-wrapper">
                        <div class="main-content fs-5 mb-4">
                            <div id="main-en"><?= $main_content ?></div>
                            <div id="main-te" lang="te" style="display:none;"><?= $telugu_main_content ?></div>
                        </div>

                        <div class="full-content">
                            <div id="full-en"><?= $full_content ?></div>
                            <div id="full-te" lang="te" style="display:none;"><?= $telugu_full_content ?></div>
                        </div>
                    </div>
<?php if ((int) $blog_id === 63): // Article 63 links to the Braces page. ?>
                    <nav class="seo-related mt-4" aria-label="Related treatment">
<?php render_related_list(['S35'], ['related_text' => ['S35' => 'Braces']]); ?>
                    </nav>
<?php endif; ?>

                    <div class="d-flex justify-content-center mt-5">
                        <button id="like-btn" class="btn btn-outline-success me-3">👍 Like (<span id="like-count"><?= $likes_count ?></span>)</button>
                        <button id="dislike-btn" class="btn btn-outline-danger">👎 Dislike (<span id="dislike-count"><?= $dislikes_count ?></span>)</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="fullblogs_section_1">
        <div class="container">
            <h2 class="d-flex justify-content-center py-5 blogs_color">Latest articles</h2>
            <div class="swiper blog-swiper">
                <div class="swiper-wrapper">
                    <?php
                    $latest_sql = "SELECT id, title, main_image, slug FROM blogs ORDER BY created_at DESC LIMIT 10";
                    $latest_res = $conn->query($latest_sql);
                    if ($latest_res->num_rows > 0) {
                        while ($row = $latest_res->fetch_assoc()) {
                            $sidebar_img = !empty($row['main_image']) ? "./admin/uploads/photos/{$row['main_image']}" : "default.png";
                            $sidebar_title = strlen($row['title']) > 50 ? substr(strip_tags($row['title']), 0, 50) . '...' : strip_tags($row['title']);
                            $blog_url = $esc(seo_article_href($row['slug'], $row['id']));
                            $sidebar_img = $esc($sidebar_img);
                            $sidebar_title = $esc($sidebar_title);
                            echo "
                            <div class='swiper-slide'>
                                <div class='custom-card p-3 text-center'>
                                    <a href='{$blog_url}' class='blog-card-text d-block'>
                                        <img src='{$sidebar_img}' alt=''>
                                        {$sidebar_title}
                                    </a>
                                </div>
                            </div>";
                        }
                    }
                    ?>
                </div>
                <div class="swiper-pagination mt-4"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Language Toggle Logic
        const enBtn = document.getElementById("english-btn");
        const teBtn = document.getElementById("telugu-btn");

        function switchLang(lang) {
            const isEn = (lang === 'en');
            document.getElementById("title-en").style.display = isEn ? "inline" : "none";
            document.getElementById("main-en").style.display = isEn ? "block" : "none";
            document.getElementById("full-en").style.display = isEn ? "block" : "none";

            document.getElementById("title-te").style.display = isEn ? "none" : "inline";
            document.getElementById("main-te").style.display = isEn ? "none" : "block";
            document.getElementById("full-te").style.display = isEn ? "none" : "block";

            enBtn.classList.toggle('active', isEn);
            teBtn.classList.toggle('active', !isEn);
            enBtn.setAttribute('aria-pressed', String(isEn));
            teBtn.setAttribute('aria-pressed', String(!isEn));
        }

        enBtn.onclick = () => switchLang('en');
        teBtn.onclick = () => switchLang('te');

        // Voting system Logic
        const blogId = <?= json_encode($blog_id) ?>;
        const likeBtn = document.getElementById("like-btn");
        const dislikeBtn = document.getElementById("dislike-btn");

        if (localStorage.getItem("voted_" + blogId)) {
            likeBtn.disabled = dislikeBtn.disabled = true;
        }

        async function castVote(type) {
            const res = await fetch("update_vote.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: `blog_id=${blogId}&vote_type=${type}`
            });
            const data = await res.json();
            if (data.success) {
                document.getElementById("like-count").innerText = data.new_likes;
                document.getElementById("dislike-count").innerText = data.new_dislikes;
                localStorage.setItem("voted_" + blogId, true);
                likeBtn.disabled = dislikeBtn.disabled = true;
            }
        }

        likeBtn.onclick = () => castVote('like');
        dislikeBtn.onclick = () => castVote('dislike');

        // Swiper Init
        new Swiper(".blog-swiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 3000
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            breakpoints: {
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                }
            }
        });
    </script>

    <?php include 'footer.php'; ?>
<?php $conn->close(); ?>