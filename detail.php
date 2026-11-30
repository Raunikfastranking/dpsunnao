<?php
$page = "detail";
include "includes/apis.php";
$blogData22 = $blogData;
$slug = $_GET['slug'] ?? null;
$selectedBlog = null;

// Find blog by slug
if (!empty($slug) && !empty($blogData22['data'])) {
    foreach ($blogData22['data'] as $blog) {
        if ($blog['slug'] === $slug) {
            $selectedBlog = $blog;
            break;
        }
    }
}


?>

<html lang="en">

<head>
    <base href="https://dpsunnao.com">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_title']) : 'Blog Detail' ?></title>
    <meta name="description" content="<?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_description']) : 'Blog Detail' ?>">
    <meta name="keywords" content="">
    <?php include "includes/head.php" ?>

    <style>
        /* Render CMS rich-text (Google Docs / TinyMCE editor) as-is with proper styling */
        .blog-content {
            color: #334155;
            font-size: 17px;
            line-height: 1.8;
            word-break: break-word;
        }

        .blog-content p {
            margin-top: 0.85rem;
            margin-bottom: 0.85rem;
            line-height: 1.8;
        }

        /* Headings inside content */
        .blog-content h1,
        .blog-content h2,
        .blog-content h3,
        .blog-content h4,
        .blog-content h5,
        .blog-content h6 {
            color: #1e293b;
            font-weight: 700;
            line-height: 1.4;
            margin-top: 1.75rem;
            margin-bottom: 0.75rem;
        }
        .blog-content h1 { font-size: 26px; }
        .blog-content h2 { font-size: 22px; }
        .blog-content h3 { font-size: 20px; }
        .blog-content h4 { font-size: 18px; }

        /* Lists: Google Docs exports <li style="white-space: pre;"><p style="margin-top: 12pt;">Text</p></li>
           which causes the bullet symbol • to render on line 1 and the text on line 2.
           These rules fix the separation and keep bullet and text together on the same line. */
        .blog-content ul {
            list-style-type: disc !important;
            margin-top: 1rem !important;
            margin-bottom: 1rem !important;
            padding-left: 2.25rem !important;
        }

        .blog-content ol {
            list-style-type: decimal !important;
            margin-top: 1rem !important;
            margin-bottom: 1rem !important;
            padding-left: 2.25rem !important;
        }

        .blog-content li {
            list-style: inherit !important;
            white-space: normal !important;
            margin-top: 0.35rem !important;
            margin-bottom: 0.35rem !important;
            line-height: 1.7 !important;
        }

        .blog-content li > p,
        .blog-content li p {
            display: inline !important;
            margin: 0 !important;
            padding: 0 !important;
            line-height: inherit !important;
        }

        .blog-content li span {
            white-space: normal !important;
        }

        /* Tables: clean border, proper cell padding, reset paragraph margins inside cells, responsive scroll */
        .blog-content table {
            width: 100% !important;
            max-width: 100% !important;
            border-collapse: collapse !important;
            margin: 1.5rem 0 !important;
            font-size: 15px !important;
            border: 1px solid #cbd5e1 !important;
            display: table !important;
        }

        .blog-content table col {
            width: auto !important;
        }

        .blog-content table tr {
            border-bottom: 1px solid #cbd5e1 !important;
        }

        .blog-content table td,
        .blog-content table th {
            padding: 10px 14px !important;
            border: 1px solid #cbd5e1 !important;
            text-align: left !important;
            vertical-align: top !important;
        }

        /* Reset margin on <p> tags inside table cells (which usually have margin-top: 10pt) */
        .blog-content table td p,
        .blog-content table th p {
            margin: 0 !important;
            padding: 0 !important;
            line-height: 1.5 !important;
        }

        /* Header row: light background with bold text */
        .blog-content table tr:first-child td,
        .blog-content table tr:first-child th {
            background-color: #f8fafc !important;
            font-weight: 700 !important;
        }

        .blog-content table tr:nth-child(even):not(:first-child) {
            background-color: #fcfcfc;
        }

        /* Links */
        .blog-content a {
            color: #003618;
            font-weight: 600;
            text-decoration: underline;
        }
        .blog-content a:hover {
            color: #00220f;
        }

        /* Images inside blog content */
        .blog-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1rem 0;
        }

        /* Blockquotes */
        .blog-content blockquote {
            border-left: 4px solid #003618;
            padding-left: 1rem;
            margin: 1rem 0;
            color: #475569;
            font-style: italic;
        }
    </style>
</head>

<body>

    <?php include "includes/header.php"; ?>

    <div class="main relative sm:top-[20px] sm:mb-[120px] mx-0 sm:mx-2">
        <section class="mt-10 mb-10">
            <div class="xl:w-[1280px] lg:w-[1080px] sm:mx-auto mx-4 px-2">

                <?php if ($selectedBlog): ?>

                    

                    <!-- CATEGORIES -->
                    <div class="text-[#172B4D] text-[15px] tracking-[2px] mb-2">
                        CATEGORY:
                        <?php
                        $total = count($selectedBlog['categories']);
                        foreach ($selectedBlog['categories'] as $i => $cat): ?>
                            <strong><?= htmlspecialchars($cat['name']) ?><?= $i < $total - 1 ? ',' : '' ?></strong>
                        <?php endforeach; ?>
                    </div>

                    <!-- DATE -->
                    <?php
                    $date = $selectedBlog['date'] !== "0002-02-02"
                        ? $selectedBlog['date']
                        : $selectedBlog['created_at'];
                    ?>
                    <div class="text-[#172B4D] text-[15px] mb-1">
                        Published on <strong><?= date("d F Y", strtotime($date)) ?></strong>
                    </div>

                    <!-- TAGS -->
                    <div class="text-[#172B4D] text-[15px] mb-4">
                        Tags:
                        <?php
                        $total = count($selectedBlog['tag']);
                        foreach ($selectedBlog['tag'] as $i => $tag): ?>
                            <strong><?= htmlspecialchars($tag['name']) ?><?= $i < $total - 1 ? ',' : '' ?></strong>
                        <?php endforeach; ?>
                    </div>

                    <!-- MAIN TITLE -->
                    <h1 class="text-[#2B3C6B] text-[40px] font-bold leading-tight mb-4">
                        <?= htmlspecialchars($selectedBlog['main_title']) ?>
                    </h1>

                    <!-- MAIN DESCRIPTION -->
                    <div class="blog-content text-[#334155] text-[18px] sm:text-[20px] mb-10 leading-relaxed">
                        <?= $selectedBlog['main_description'] ?>
                    </div>

                    <!-- BLOG SECTIONS -->
                    <?php foreach ($selectedBlog['blogdetails'] as $detail): ?>
                        <div class="mb-12">

                            <img src="<?= $detail['image_url'] ?>"
                                alt="<?= cms_image_alt($detail, $detail['title'] ?? 'Blog Section Image') ?>"
                                class="w-full mb-4 rounded-[10px]" />

                            <h2 class="text-[#2B3C6B] text-[28px] sm:text-[32px] md:leading-10 mt-3 font-semibold">
                                <?= htmlspecialchars($detail['title']) ?>
                            </h2>

                            <div class="blog-content w-full sm:w-[90%] text-[#334155] text-[17px] sm:text-[18px] mt-4 leading-relaxed">
                                <?= $detail['description'] ?>
                            </div>

                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <p class="text-red-600 text-lg">No blog found for this slug.</p>
                <?php endif; ?>

            </div>
        </section>
    </div>

    <?php include "includes/footer.php"; ?>
    <?php include "includes/foot.php"; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".blog-content table").forEach(function(table) {
                if (!table.parentElement.classList.contains("table-responsive")) {
                    var wrapper = document.createElement("div");
                    wrapper.className = "table-responsive";
                    wrapper.style.overflowX = "auto";
                    wrapper.style.webkitOverflowScrolling = "touch";
                    wrapper.style.margin = "1.5rem 0";
                    table.parentNode.insertBefore(wrapper, table);
                    wrapper.appendChild(table);
                }
            });
        });
    </script>
</body>

</html>