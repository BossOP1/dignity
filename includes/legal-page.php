<?php
/**
 * Shared layout for the legal pages (privacy, HIPAA, terms, acceptable use).
 * A page sets $legalSlug and requires this file. The policy wording lives in
 * includes/legal/<slug>.html, copied from the current site: edit it there.
 */
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$legalPages = [
    'privacy-policies' => [
        'title'   => 'Privacy policy',
        'summary' => 'How we collect, use and protect your information, including our text messaging program.',
        'meta'    => 'Read the Dignity Brain Health privacy policy: what information we collect, how we use and protect it, SMS messaging terms, and your rights and choices.',
    ],
    'hipaa-policy' => [
        'title'   => 'HIPAA notice of privacy practices',
        'nav'     => 'HIPAA policy',
        'summary' => 'How your medical information may be used and shared, and how you can get access to it.',
        'meta'    => 'Dignity Brain Health HIPAA notice of privacy practices: how medical information about you may be used and disclosed, and how you can access it.',
    ],
    'terms-of-service' => [
        'title'   => 'Terms of service',
        'summary' => 'The terms that apply when you use our website, scheduling forms and text messages.',
        'meta'    => 'Terms of service for the Dignity Brain Health website, including SMS messaging terms, intellectual property, disclaimers and governing law.',
    ],
    'acceptable-use-policy' => [
        'title'   => 'Acceptable use policy',
        'summary' => 'The rules for using our website, communications and patient portal.',
        'meta'    => 'The Dignity Brain Health acceptable use policy for our website, communications, SMS program and patient portal.',
    ],
];

$lp        = $legalPages[$legalSlug] ?? null;
$bodyFile  = __DIR__ . '/legal/' . $legalSlug . '.html';
if (!$lp || !is_file($bodyFile)) {
    throw new RuntimeException("Unknown legal page: {$legalSlug}");
}
$body      = (string) file_get_contents($bodyFile);
$effective = 'July 29, 2026';
$path      = '/' . $legalSlug . '/';

// "On this page" links, built from the section headings.
preg_match_all('/<h2 id="([^"]+)">(.*?)<\/h2>/', $body, $m, PREG_SET_ORDER);
$toc = array_map(fn($h) => [$h[1], html_entity_decode(strip_tags($h[2]), ENT_QUOTES, 'UTF-8')], $m);

$page = [
    'title'       => $lp['title'] . ' | ' . SITE_NAME,
    'description' => $lp['meta'],
    'path'        => $path,
    'schema'      => [
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type'       => 'WebPage',
                '@id'         => SITE_URL . $path . '#webpage',
                'url'         => SITE_URL . $path,
                'name'        => $lp['title'],
                'description' => $lp['meta'],
                'inLanguage'  => 'en-US',
                'isPartOf'    => ['@id' => SITE_URL . '/#website'],
                'publisher'   => ['@type' => 'MedicalClinic', 'name' => SITE_NAME, 'url' => SITE_URL . '/'],
            ],
            [
                '@type'           => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $lp['title'], 'item' => SITE_URL . $path],
                ],
            ],
        ],
    ],
];

require __DIR__ . '/header.php';
?>
<main id="main">
    <!-- Page header -->
    <section class="border-b border-mist bg-brand-50/60" aria-labelledby="legal-title">
        <div class="container-page py-10 lg:py-14">
            <nav aria-label="Breadcrumb" class="text-sm text-ink/65">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="/" class="hover:text-brand-800">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-brand-900"><?= e($lp['nav'] ?? $lp['title']) ?></li>
                </ol>
            </nav>
            <h1 id="legal-title" class="mt-5 max-w-3xl font-display text-3xl font-semibold tracking-tight text-brand-950 sm:text-4xl lg:text-5xl"><?= e($lp['title']) ?></h1>
            <p class="mt-4 max-w-2xl text-lg text-ink/75"><?= e($lp['summary']) ?></p>
            <p class="mt-6 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-medium text-brand-900 ring-1 ring-mist">
                <?= icon('calendar', 'h-4 w-4 text-brand-600') ?>Effective <?= e($effective) ?>
            </p>
        </div>
    </section>

    <div class="container-page grid grid-cols-1 gap-10 py-10 lg:grid-cols-12 lg:gap-14 lg:py-16 [&>*]:min-w-0">
        <!-- Sidebar -->
        <aside class="lg:col-span-4 xl:col-span-3">
            <div class="space-y-6 lg:sticky lg:top-36">
                <nav aria-label="Legal policies">
                    <p class="text-sm font-semibold text-brand-950">Policies</p>
                    <ul class="mt-3 flex flex-wrap gap-2 lg:block lg:space-y-1">
                        <?php foreach ($legalPages as $slug => $item): $active = $slug === $legalSlug; ?>
                        <li><a href="/<?= e($slug) ?>/"<?= $active ? ' aria-current="page"' : '' ?> class="block whitespace-nowrap rounded-full px-4 py-2 text-sm transition lg:rounded-xl <?= $active ? 'bg-brand-600 font-semibold text-white lg:bg-brand-50 lg:text-brand-800' : 'bg-brand-50 text-ink/75 hover:text-brand-800 lg:bg-transparent lg:hover:bg-brand-50' ?>"><?= e($item['nav'] ?? $item['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>

                <?php if (count($toc) > 2): ?>
                <nav aria-label="On this page" class="hidden border-t border-mist pt-6 lg:block">
                    <p class="text-sm font-semibold text-brand-950">On this page</p>
                    <ul class="mt-3 space-y-2 border-l border-mist text-sm">
                        <?php foreach ($toc as [$id, $label]): ?>
                        <li><a href="#<?= e($id) ?>" class="-ml-px block border-l border-transparent pl-4 text-ink/65 transition hover:border-brand-600 hover:text-brand-800"><?= e($label) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
                <?php endif; ?>

                <div class="hidden rounded-2xl bg-brand-950 p-6 text-white lg:block">
                    <p class="font-semibold">Questions about your privacy?</p>
                    <p class="mt-2 text-sm text-white/70">We are happy to explain how we protect your information.</p>
                    <a href="mailto:<?= e($site['privacy_email']) ?>" class="mt-4 flex items-center gap-2 text-sm font-semibold text-brand-200 hover:text-white"><?= icon('mail', 'h-4 w-4 shrink-0') ?>Email our privacy officer</a>
                    <a href="tel:<?= e($site['phone_e164']) ?>" class="mt-2 flex items-center gap-2 text-sm font-semibold text-brand-200 hover:text-white"><?= icon('phone', 'h-4 w-4 shrink-0') ?><?= e($site['phone']) ?></a>
                </div>
            </div>
        </aside>

        <!-- Policy text -->
        <article class="legal-prose lg:col-span-8 xl:col-span-9 xl:max-w-3xl">
            <?= $body ?>
        </article>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
