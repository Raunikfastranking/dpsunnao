<?php
// ============================================
// DEFINE ALL UNDEFINED VARIABLES TO PREVENT WARNINGS
// ============================================

// Initialize all variables that might be undefined across different pages
$contact_data = null;
$teacher_details_data = null;
$school_guidelines_data = null;
$general_information_data = null;
$dpss_human_data = null;
$cbse_data = null;
$superhouse_data = null;
$debriefing_data = null;
$safety_security_data = null;

// Also include any other variables that might be undefined
$fee_____data = null;
$process_____data = null;
$terms_and_conditions = null;
$seniorwing_data = null;
$laboratories_data = null;
$otherfacilitie_data = null;
$abouttheclan_data = null;
$animation_datas = null;
$schoolclub_data = null;
$mentalhealth_data = null;
$careerguidance_data = null;
$seniorjunior_data = null;
$admissionoverview_data = null;
$leadershipteam_data = null;
$safehealthy_data = null;
$disastermanagement_data = null;
// Add error reporting for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$page = "dyanmic-page";

// Include apis.php to get global gallery data (if not already included)
if (!defined('APIS_INCLUDED')) {
    include "includes/apis.php";
    define('APIS_INCLUDED', true);
}

require_once "layouts/layout-function.php";
require_once __DIR__ . '/includes/gallery-year-widget.php';

$pageSlug = $_GET['page'] ?? 'home';
$pageSlug = preg_replace('/\.php$/i', '', $pageSlug);
$pageSlug = trim($pageSlug, '/');

require_once __DIR__ . '/proxy/config.php';

function dps_fetch_cms_slug(string $cand) {
    $url = "https://dps.allenhouseschools.com/api/pages/" . urlencode($cand);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 8,
        CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_HTTPHEADER     => api_auth_headers(),
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 && !empty($response)) {
        $json = json_decode($response, true);
        if (!empty($json['data'])) {
            return $json;
        }
    }
    return null;
}

function dps_cms_index_path(): string {
    $dir = __DIR__ . '/includes/cache';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    return $dir . '/cms_pages_index.json';
}

/** Slim index of all CMS page slugs (slug+branch only — full list is ~90MB). */
function dps_load_cms_index(bool $force = false): ?array {
    @ini_set('memory_limit', '512M');
    $file = dps_cms_index_path();
    $ttl  = defined('DPS_CMS_INDEX_TTL') ? DPS_CMS_INDEX_TTL : 180;
    if (!$force && is_file($file) && (time() - (int)@filemtime($file)) < $ttl) {
        $idx = json_decode((string)@file_get_contents($file), true);
        if (is_array($idx)) {
            return $idx;
        }
    }
    $ch = curl_init("https://dps.allenhouseschools.com/api/pages");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_HTTPHEADER     => api_auth_headers(),
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 && $response) {
        $j = json_decode($response, true);
        if (!empty($j['data']) && is_array($j['data'])) {
            $idx = [];
            foreach ($j['data'] as $p) {
                $s = (string)($p['slug'] ?? '');
                if ($s !== '') {
                    $idx[] = ['s' => $s, 'b' => (int)($p['branch_id'] ?? 0)];
                }
            }
            if ($idx) {
                @file_put_contents($file, json_encode($idx));
                return $idx;
            }
        }
    }
    if (is_file($file)) {
        $idx = json_decode((string)@file_get_contents($file), true);
        return is_array($idx) ? $idx : null;
    }
    return null;
}

/** Resolve a requested URL slug to a real CMS slug. Prefers this branch's
 *  pages, then any branch (pages API is not branch-scoped). */
function dps_resolve_cms_slug(string $slug): ?string {
    $want = strtolower(trim($slug, "/- "));
    if ($want === '') {
        return null;
    }
    $idx = dps_load_cms_index(false);
    $match = dps_match_cms_slug($idx, $want);
    if (!$match) {
        // Index miss — page may have been created in CMS just now. Force one
        // fresh index fetch, throttled to once per 60s to keep 404s cheap.
        $lock = dps_cms_index_path() . '.lock';
        if (!is_file($lock) || (time() - (int)@filemtime($lock)) > 60) {
            @touch($lock);
            $match = dps_match_cms_slug(dps_load_cms_index(true), $want);
        }
    }
    return $match;
}

function dps_match_cms_slug(?array $idx, string $want): ?string {
    if (!is_array($idx)) {
        return null;
    }
    $own = defined('DPS_UNNAO_BRANCH_ID') ? (int)DPS_UNNAO_BRANCH_ID : 8;
    $match = ['e4' => null, 'p4' => null, 'c4' => null, 'e' => null, 'p' => null, 'c' => null];
    foreach ($idx as $p) {
        $s = strtolower(trim((string)$p['s'], '- '));
        if ($s === '') {
            continue;
        }
        $bOwn = ($p['b'] === $own);
        if ($s === $want) {
            if ($bOwn) {
                return $p['s'];
            }
            $match['e'] = $match['e'] ?: $p['s'];
        } elseif (strpos($s, $want . '-') === 0) {
            $match[$bOwn ? 'p4' : 'p'] = $match[$bOwn ? 'p4' : 'p'] ?: $p['s'];
        } elseif (strpos($s, $want) !== false) {
            $match[$bOwn ? 'c4' : 'c'] = $match[$bOwn ? 'c4' : 'c'] ?: $p['s'];
        }
    }
    return $match['e'] ?: $match['p4'] ?: $match['p'] ?: $match['c4'] ?: $match['c'];
}

function fetchCmsPageData($slug) {
    $candidates = [
        $slug,
        basename($slug),
        $slug . '-page-unnao',
        $slug . '-unnao',
        $slug . '-dpsu',
        $slug . '-page',
        str_replace('/', '-', $slug),
        $slug . '-',
        rtrim($slug, '-')
    ];
    $candidates = array_unique(array_filter($candidates));

    foreach ($candidates as $cand) {
        $json = dps_fetch_cms_slug($cand);
        if ($json) {
            return $json;
        }
    }

    $resolved = dps_resolve_cms_slug($slug);
    if ($resolved && !in_array($resolved, $candidates, true)) {
        return dps_fetch_cms_slug($resolved);
    }
    return null;
}

$pageData2 = fetchCmsPageData($pageSlug);

if (!$pageData2 || empty($pageData2['data'])) {
    header("HTTP/1.0 404 Not Found");
    include "404.php";
    exit;
}

$heading = $pageData2['data']['sections'][0]['content_heading'] ?? '';
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageData2['data']['title'] ?? 'Page') ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageData2['data']['meta_description'] ?? '') ?>">
    <meta name="keywords" content="<?= htmlspecialchars($pageData2['data']['meta_keywords'] ?? '') ?>">
    <?php include "includes/head.php" ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

    <style>
        .pdf-preview-card {
            height: 200px;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            border-radius: 8px 8px 0 0;
        }
        .pdf-preview-card:hover {
            background: #e9ecef;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include "includes/header.php"; ?>

    <main class="flex flex-col min-h-screen">
        <!-- Breadcrumb -->
        <div class="brud-image bg-top flex items-center text-center h-[300px]">
            <div>
                <h2 class="text-[32px] sm:hidden block font-[700] text-white text-left pl-4 mb-5 sm:mb-8 hr-line relative leading-9">
                  <?= htmlspecialchars($pageData2['data']['title'] ?? '') ?>
                </h2>
            </div>
            <div class="md:w-[100%]">
                <h2 class="sm:text-[32px] sm:block hidden font-[700] text-white text-left sm:mb-1 hr-line relative leading-9 ml-[7rem]">
                   <?= htmlspecialchars($pageData2['data']['title'] ?? '') ?>
                </h2>
            </div>
        </div>

        <?php
        // Render dynamic sections
        if (function_exists('renderDynamicSections')) {
            renderDynamicSections($pageData2, $api_url);
        }

        // ============================================================
        // GALLERY SUBTYPE HANDLING – YEAR GRID (API by year)
        // ============================================================
        
        // Expanded fallback mapping with more flexible matching
        $fallbackGalleryMap = [
            'newsletter' => 'newsletter',
            'news-letter' => 'newsletter',
            'annual-magazine' => 'annual_magazine',
            'photo-gallery' => 'photo_gallery',
            'display-gallery' => 'photo_gallery',
            'print-media' => 'print_media',
            'media-events' => 'media_gallery',
            'dps-in-news' => 'dps_news',
        ];

        $gallerySubtype = null;
        $showGallery = false;

        // FIRST: Check if this page is associated with a gallery via page_id in gallery data
        // This is the most reliable method since your galleries have page_id field
        if (!empty($photo_gallery_data['data'])) {
            foreach ($photo_gallery_data['data'] as $gallery) {
                // Check if gallery's page_id matches current page's ID
                if (!empty($gallery['page_id']) && isset($pageData2['data']['id']) && 
                    $gallery['page_id'] == $pageData2['data']['id']) {
                    $showGallery = true;
                    if (!empty($gallery['gallery_sub_type']['sub_type_name'])) {
                        $gallerySubtype = $gallery['gallery_sub_type']['sub_type_name'];
                    }
                    break;
                }
            }
        }

        // SECOND: Check if page has sections with gallery type
        if (!$showGallery && !empty($pageData2['data']['sections'])) {
            foreach ($pageData2['data']['sections'] as $section) {
                if (isset($section['section_type']) && $section['section_type'] === 'gallery') {
                    $showGallery = true;
                    if (!empty($section['gallery_subtype'])) {
                        $gallerySubtype = $section['gallery_subtype'];
                    }
                    break;
                }
            }
        }

        // THIRD: Check page data directly for gallery_subtype
        if (!$showGallery && !empty($pageData2['data']['gallery_subtype'])) {
            $gallerySubtype = $pageData2['data']['gallery_subtype'];
            $showGallery = true;
        }
        
        // FOURTH: Use fallback mapping based on page slug (with flexible matching)
        if (!$showGallery) {
            // Try exact match first
            if (array_key_exists($pageSlug, $fallbackGalleryMap)) {
                $gallerySubtype = $fallbackGalleryMap[$pageSlug];
                $showGallery = true;
            } else {
                // Try partial match (e.g., "annual-magazine-1-" contains "annual-magazine")
                foreach ($fallbackGalleryMap as $key => $subtype) {
                    if (strpos($pageSlug, $key) !== false) {
                        $gallerySubtype = $subtype;
                        $showGallery = true;
                        break;
                    }
                }
            }
        }

        if ($showGallery) {
            echo '<div class="container mx-auto px-4 py-8">';

            if (!empty($pageData2['data']['sections'][0]['content_heading'])) {
                echo '<h2 class="text-2xl font-bold mb-6">' . htmlspecialchars($pageData2['data']['sections'][0]['content_heading']) . '</h2>';
            }

            echo '<div class="tabs sm:mt-10">';
            $galleryToolbarPlaceholder = 'Search';
            include __DIR__ . '/includes/gallery-year-toolbar.php';

            echo '<section id="section1" class="tab-panel mt-5" role="tabpanel">';
            echo '<div id="pageTemplateGalleryGrids" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 2xl:grid-cols-3 gap-4"></div>';

            echo '<div id="pageTemplateGalleryPagination" class="flex justify-center items-center gap-2 mt-8">';
            echo '<button type="button" id="pageTemplateGalleryPrevBtn" class="px-3 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed">Previous</button>';
            echo '<div id="pageTemplateGalleryPageNumbers" class="flex gap-1"></div>';
            echo '<button type="button" id="pageTemplateGalleryNextBtn" class="px-3 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed">Next</button>';
            echo '</div>';

            echo '<p id="pageTemplateGalleryNoResults" class="hidden text-center text-gray-500 mt-4 text-sm sm:text-base">No matching galleries found.</p>';
            echo '</section>';
            echo '</div>';
            echo '</div>';
        } else {
            // Optional: Show message when no gallery should be displayed
            echo '<div class="container mx-auto px-4 py-8 text-gray-400 text-center">';
            echo 'No gallery content configured for this page.';
            echo '</div>';
        }
        ?>

        <!-- Footer -->
        <?php include "includes/footer.php"; ?>
    </main>

    <!-- Scripts -->
    <?php include "includes/foot.php"; ?>
    
    <script>
    (function() {
        function initWhenReady() {
            if (typeof Fancybox !== 'undefined') {
                const galleryLinks = document.querySelectorAll('[data-fancybox], .gallery-item');
                if (galleryLinks.length > 0) {
                    Fancybox.bind(galleryLinks, {});
                }
            }
            
            if (typeof Glide !== 'undefined') {
                document.querySelectorAll('.glide').forEach(function(element) {
                    if (element && element.querySelector('.glide__track')) {
                        try {
                            new Glide(element, {
                                type: 'slider',
                                perView: 3,
                                breakpoints: { 768: { perView: 1 } }
                            }).mount();
                        } catch (e) {
                            console.warn('Glide slider skipped:', e.message);
                        }
                    }
                });
            }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initWhenReady);
        } else {
            initWhenReady();
        }
    })();
    </script>
    <?php if (!empty($showGallery)): ?>
    <?php
    dps_gallery_year_init_script([
        'galleryType' => 'gallery',
        'subType' => $gallerySubtype,
        'gridSelector' => '#pageTemplateGalleryGrids',
        'yearSelectSelector' => '#galleryYearSelect',
        'searchSelector' => '#searchInput',
        'prevBtnId' => 'pageTemplateGalleryPrevBtn',
        'nextBtnId' => 'pageTemplateGalleryNextBtn',
        'pageNumbersId' => 'pageTemplateGalleryPageNumbers',
        'paginationId' => 'pageTemplateGalleryPagination',
        'noResultsSelector' => '#pageTemplateGalleryNoResults',
        'emptyMessage' => 'No galleries for this year.',
        'searchEmptyMessage' => 'No matching galleries found.',
        'pdfLabel' => 'PDF Document',
        'mediaCountLabel' => 'Total Media',
    ]);
    ?>
    <?php endif; ?>
</body>
</html>