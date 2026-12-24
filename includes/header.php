<?php
/**
 * Shared <head> + sticky top banner + navigation.
 * Expects $page = ['title', 'description', 'path', 'og_image', 'schema' (array|null)].
 */
$canonical = SITE_URL . ($page['path'] ?? '/');
$ogImage   = SITE_URL . ($page['og_image'] ?? '/assets/images/og-tms-therapy-brookline.jpg');
$cssVer    = is_file(__DIR__ . '/../dist/styles.css') ? filemtime(__DIR__ . '/../dist/styles.css') : '1';

// Until the inner pages are built, links point to homepage sections ("/#...") or the Contact page.
// The original page URLs stay in config.php ($services[*]['url'], $conditions) for when those pages exist.
$nav = [
    ['Services', '/#services', [
        ['TMS Therapy', '/#service-tms'],
        ['Medication Management', '/#service-medication'],
        ['Therapy & Counseling', '/#service-therapy'],
    ]],
    ['Conditions', '/#conditions', []],
    // In-person office vs. states served by telehealth (kick-off call).
    ['Locations', '/#location', [
        ['Brookline, MA (In-Person TMS)', '/#location'],
        ['Massachusetts (Telehealth)', '/#service-medication'],
        ['Florida (Telehealth)', '/#service-medication'],
        ['New Hampshire (Telehealth)', '/#service-medication'],
        ['New Jersey (Telehealth)', '/#service-medication'],
        ['Texas (Telehealth Therapy)', '/#service-therapy'],
    ]],
    ['Insurance', '/#insurance', []],
    ['About', '/#team', [
        ['Our Leadership & Team', '/#team'],
        ['Patient Reviews', '/#reviews'],
    ]],
    ['FAQ', '/#faq', []],
    ['Contact', '/contact-us/', []],
];
?><!DOCTYPE html>
<html lang="en-US" class="no-js scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page['title']) ?></title>
    <meta name="description" content="<?= e($page['description']) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
    <meta name="theme-color" content="#260099">
    <meta name="geo.region" content="US-MA">
    <meta name="geo.placename" content="Brookline">

    <!-- Open Graph / social -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:title" content="<?= e($page['title']) ?>">
    <meta property="og:description" content="<?= e($page['description']) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="TMS therapy at Dignity Brain Health in Brookline, MA">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($page['title']) ?>">
    <meta name="twitter:description" content="<?= e($page['description']) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <!-- Icons -->
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="icon" href="/assets/images/icon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png">

    <!-- Performance: self-hosted variable font + critical hero image -->
    <link rel="preload" href="/assets/fonts/montserrat-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <?php foreach ($page['preload_images'] ?? [] as $pre): ?>
    <link rel="preload" as="image" href="<?= e($pre['src']) ?>"<?= isset($pre['srcset']) ? ' imagesrcset="' . e($pre['srcset']) . '" imagesizes="' . e($pre['sizes']) . '"' : '' ?><?= isset($pre['media']) ? ' media="' . e($pre['media']) . '"' : '' ?> fetchpriority="high">
    <?php endforeach; ?>
    <link rel="stylesheet" href="/dist/styles.css?v=<?= e((string) $cssVer) ?>">
    <script>document.documentElement.classList.replace('no-js','js');</script>
    <!-- Consent defaults: tracking stays off until the visitor agrees (Google Consent Mode v2). -->
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}(function(){var c=null;try{c=JSON.parse(localStorage.getItem('dbh-consent'));}catch(e){}var a=c&&c.analytics?'granted':'denied',m=c&&c.marketing?'granted':'denied';gtag('consent','default',{analytics_storage:a,ad_storage:m,ad_user_data:m,ad_personalization:m,functionality_storage:'granted',security_storage:'granted',wait_for_update:500});})();</script>

    <?php if (!empty($page['schema'])): ?>
    <script type="application/ld+json"><?= json_encode($page['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
    <?php endif; ?>
</head>
<body class="bg-white font-sans text-ink antialiased">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:shadow-lg">Skip to content</a>

<!-- Sticky banner: announcement bar + navigation follow the visitor while scrolling -->
<?php $transparent = !empty($page['transparent_header']); ?>
<header id="site-header" class="<?= $transparent ? 'header-transparent fixed inset-x-0' : 'sticky' ?> top-0 z-50 transition-shadow duration-300">
    <div class="top-bar bg-brand-900 text-white transition-colors duration-300">
        <div class="container-page flex items-center justify-center gap-4 py-2 text-[13px] sm:text-sm">
            <p class="flex min-w-0 items-center gap-2">
                <span class="relative flex h-2 w-2 shrink-0" aria-hidden="true">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-300 opacity-75 motion-reduce:animate-none"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-brand-300"></span>
                </span>
                <span class="truncate"><strong class="font-semibold">Accepting New Patients</strong><span class="hidden sm:inline"><span class="mx-2 text-white/40" aria-hidden="true">|</span>In-Person &amp; Online Care</span><span class="hidden md:inline"><span class="mx-2 text-white/40" aria-hidden="true">|</span>Most Major Insurance Plans Accepted</span></span>
            </p>
        </div>
    </div>

    <div class="nav-bar border-b border-mist bg-white/95 backdrop-blur transition-colors duration-300 supports-[backdrop-filter]:bg-white/85">
        <nav class="container-page flex h-16 items-center justify-between gap-4 lg:h-20" aria-label="Main">
            <a href="/" class="shrink-0" aria-label="Dignity Brain Health home">
                <img src="/assets/images/dignity-brain-health-logo.webp" alt="Dignity Brain Health" width="800" height="169" class="logo-color h-8 w-auto lg:h-10">
                <?php if ($transparent): ?>
                <img src="/assets/images/dignity-brain-health-logo-white.webp" alt="" width="800" height="169" class="logo-white hidden h-8 w-auto lg:h-10">
                <?php endif; ?>
            </a>

            <ul class="hidden items-center gap-0.5 xl:flex">
                <?php foreach ($nav as [$label, $href, $children]): ?>
                <li class="group relative">
                    <a href="<?= e($href) ?>" class="nav-link flex items-center gap-1 rounded-full px-2.5 py-2 2xl:px-3 text-[15px] font-medium text-ink/80 transition hover:bg-brand-50 hover:text-brand-800"<?= $children ? ' aria-haspopup="true"' : '' ?>>
                        <?= e($label) ?><?php if ($children): ?><?= icon('chevron', 'h-3.5 w-3.5 opacity-60') ?><?php endif; ?>
                    </a>
                    <?php if ($children): ?>
                    <ul class="invisible absolute left-0 top-full w-64 translate-y-1 rounded-2xl border border-mist bg-white p-2 opacity-0 shadow-soft transition group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                        <?php foreach ($children as [$cl, $ch]): ?>
                        <li><a href="<?= e($ch) ?>" class="block rounded-xl px-3 py-2 text-sm text-ink/80 hover:bg-brand-50 hover:text-brand-800"><?= e($cl) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>

            <div class="flex items-center gap-2">
                <a href="<?= ($page['path'] ?? '/') === '/' ? '#get-started' : '/#get-started' ?>" class="btn-cta px-5 py-2.5 text-sm lg:px-6 lg:py-3 lg:text-[15px]">Get Started</a>
                <button type="button" id="nav-toggle" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-ink hover:bg-brand-50 xl:hidden" aria-controls="mobile-nav" aria-expanded="false" aria-label="Open menu">
                    <span class="menu-open-icon"><?= icon('menu', 'h-6 w-6') ?></span>
                    <span class="menu-close-icon hidden"><?= icon('close', 'h-6 w-6') ?></span>
                </button>
            </div>
        </nav>

        <!-- Mobile navigation -->
        <div id="mobile-nav" class="hidden max-h-[calc(100vh-7rem)] overflow-y-auto border-t border-mist bg-white xl:hidden">
            <ul class="container-page space-y-1 py-4">
                <?php foreach ($nav as [$label, $href, $children]): ?>
                <li>
                    <?php if ($children): ?>
                    <details class="group">
                        <summary class="flex cursor-pointer list-none items-center justify-between rounded-xl px-3 py-3 font-medium hover:bg-brand-50">
                            <?= e($label) ?><?= icon('chevron', 'h-4 w-4 transition group-open:rotate-180') ?>
                        </summary>
                        <ul class="ml-3 border-l border-mist pl-3">
                            <?php foreach ($children as [$cl, $ch]): ?>
                            <li><a href="<?= e($ch) ?>" class="block rounded-lg px-3 py-2 text-sm text-ink/80 hover:bg-brand-50"><?= e($cl) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                    <?php else: ?>
                    <a href="<?= e($href) ?>" class="block rounded-xl px-3 py-3 font-medium hover:bg-brand-50"><?= e($label) ?></a>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</header>
